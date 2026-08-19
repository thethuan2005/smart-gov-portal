<?php
ob_start();
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function respond($success, $data = []) {
    ob_end_clean();
    echo json_encode(array_merge(['success' => $success], $data), JSON_UNESCAPED_UNICODE);
    exit;
}

// =========================================================================
// HÀM GỌI GEMINI API (BƯỚC 3 & 4: Tổng hợp câu trả lời dựa trên CSDL)
// =========================================================================
function generateAIResponse($userQuery, $contextData) {
    $apiKey = "YOUR_GEMINI_API_KEY"; // Thay thế API Key của bạn vào đây
    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

    $systemInstruction = "Bạn là Trợ lý AI hành chính công của UBND Xã Mỹ Hương.\n"
                       . "QUY TẮC BẮT BUỘC:\n"
                       . "1. CHỈ sử dụng thông tin trong dữ liệu CSDL được cung cấp dưới đây để trả lời câu hỏi của người dân.\n"
                       . "2. Trả lời bằng tiếng Việt, văn phong lịch sự, tự nhiên, thân thiện và dễ hiểu.\n"
                       . "3. Không tự bịa ra thông tin ngoài CSDL. Nếu dữ liệu không đề cập, hãy thông báo lịch sự rằng hệ thống chưa có dữ liệu chi tiết cho nội dung này.\n\n"
                       . "DỮ LIỆU CSDL CÓ SẴN:\n" . $contextData;

    $payload = [
        "contents" => [
            [
                "role" => "user",
                "parts" => [
                    ["text" => "Câu hỏi của người dân: " . $userQuery]
                ]
            ]
        ],
        "systemInstruction" => [
            "parts" => [
                ["text" => $systemInstruction]
            ]
        ],
        "generationConfig" => [
            "temperature" => 0.2 // Độ sáng tạo thấp để bám sát CSDL
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $response = curl_exec($ch);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if ($curlErr) {
        return null;
    }

    $result = json_decode($response, true);
    return $result['candidates'][0]['content']['parts'][0]['text'] ?? null;
}

// 1. Kiểm tra đăng nhập
$isLoggedIn = isset($_SESSION['user']) || isset($_SESSION['user_id']) || isset($_SESSION['account']) || isset($_SESSION['username']);
if (!$isLoggedIn) {
    respond(false, ['require_login' => true, 'message' => 'Vui lòng đăng nhập để sử dụng Trợ lý AI.']);
}

// 2. Lấy dữ liệu tin nhắn
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);
$userMessage = trim($data['message'] ?? '');

if (empty($userMessage)) {
    respond(false, ['message' => 'Nội dung câu hỏi không được để trống.']);
}

// =========================================================================
// BƯỚC 1: KIỂM TRA TỪ NGỮ THÔ TỤC / VI PHẠM TIÊU CHUẨN CỘNG ĐỒNG
// =========================================================================
$badWords = [
    'dm', 'dcm', 'clmm', 'vl', 'vcl', 'đồ ngu', 'chửi', 'đó', 'má nó', 
    'đm', 'đĩ', 'lừa đảo', 'chó', 'lồn', 'cặc', 'đồ điên', 'mẹ kiếp'
];

$msgLower = mb_strtolower($userMessage, 'UTF-8');
foreach ($badWords as $badWord) {
    if (mb_strpos($msgLower, $badWord) !== false) {
        respond(false, [
            'message' => 'Cảnh báo: Câu hỏi chứa từ ngữ không phù hợp với tiêu chuẩn cộng đồng. Vui lòng sử dụng ngôn từ lịch sự.'
        ]);
    }
}

// Trả lời phản hồi nhanh với câu hỏi cố định
if (preg_match('/(giờ làm việc|thời gian|mấy giờ|mở cửa)/ui', $userMessage)) {
    respond(true, ['reply' => "🕐 **Giờ làm việc UBND Xã Mỹ Hương:**\n- Sáng: 07:30 - 11:30 (Thứ 2 đến Thứ 6)\n- Chiều: 13:30 - 17:00 (Thứ 2 đến Thứ 6)\n- Thứ 7, Chủ Nhật & Ngày Lễ: Nghỉ"]);
}

if (preg_match('/(liên hệ|cán bộ|điện thoại|sđt|địa chỉ|ở đâu)/ui', $userMessage)) {
    respond(true, ['reply' => "📞 **Bộ phận Một cửa - UBND Xã Mỹ Hương:**\n- Địa chỉ: Xã Mỹ Hương, Huyện Mỹ Tú, Tỉnh Sóc Trăng\n- Email: ubndmyhuong@soctrang.gov.vn"]);
}

// =========================================================================
// BƯỚC 2: KẾT NỐI CSDL & TRUY VẤN DỮ LIỆU TƯƠNG ỨNG
// =========================================================================
$dbPath = __DIR__ . '/../config/database.php';
if (!file_exists($dbPath)) {
    respond(false, ['message' => 'Không tìm thấy file config/database.php']);
}

require_once $dbPath;

try {
    $db = new Database();
    $conn = $db->connect();

    if (!$conn) {
        respond(false, ['message' => 'Không thể kết nối cơ sở dữ liệu.']);
    }

    // Làm sạch câu hỏi & Trích xuất từ khóa cốt lõi
    $cleanMsg = preg_replace('/[^\p{L}\p{N}\s]/u', '', $msgLower);
    $stopWords = ['thủ', 'tục', 'làm', 'cần', 'những', 'gì', 'như', 'thế', 'nào', 'cho', 'tôi', 'hỏi', 'biết', 'với', 'là', 'được', 'không', 'ở', 'đâu', 'giấy', 'tờ', 'hướng', 'dẫn'];
    
    $words = array_filter(explode(' ', $cleanMsg));
    $keywords = array_values(array_filter($words, function($w) use ($stopWords) {
        return !in_array($w, $stopWords) && mb_strlen($w, 'UTF-8') > 1;
    }));

    $keywordPhrase = !empty($keywords) ? implode(' ', $keywords) : $cleanMsg;
    $term = '%' . $keywordPhrase . '%';

    $dbContent = ""; // Chuỗi tích lũy dữ liệu từ CSDL

    // A. Quét Bảng PROCEDURES
    try {
        $stmtProc = $conn->prepare("
            SELECT title, description, content, processing_time, fee 
            FROM procedures 
            WHERE (status = 1 OR status IS NULL)
            AND (title LIKE ? OR description LIKE ? OR content LIKE ?)
            ORDER BY id DESC LIMIT 1
        ");
        $stmtProc->execute([$term, $term, $term]);
        $proc = $stmtProc->fetch(PDO::FETCH_ASSOC);

        if ($proc) {
            $dbContent .= "THỦ TỤC: " . $proc['title'] . "\n";
            if (!empty($proc['description'])) $dbContent .= "Mô tả: " . strip_tags($proc['description']) . "\n";
            if (!empty($proc['content'])) $dbContent .= "Chi tiết: " . strip_tags($proc['content']) . "\n";
            if (!empty($proc['processing_time'])) $dbContent .= "Thời gian giải quyết: " . $proc['processing_time'] . "\n";
            if (!empty($proc['fee'])) $dbContent .= "Lệ phí: " . $proc['fee'] . "\n";
        }
    } catch (Exception $e) {}

    // B. Quét Bảng NEWS (Nếu chưa có dữ liệu)
    if (empty($dbContent)) {
        try {
            $stmtNews = $conn->prepare("
                SELECT title, summary, content 
                FROM news 
                WHERE (status = 1 OR status IS NULL)
                AND (title LIKE ? OR summary LIKE ? OR content LIKE ?)
                ORDER BY id DESC LIMIT 1
            ");
            $stmtNews->execute([$term, $term, $term]);
            $news = $stmtNews->fetch(PDO::FETCH_ASSOC);

            if ($news) {
                $dbContent .= "BÀI VIẾT/HƯỚNG DẪN: " . $news['title'] . "\n";
                if (!empty($news['summary'])) $dbContent .= "Tóm tắt: " . $news['summary'] . "\n";
                if (!empty($news['content'])) $dbContent .= "Nội dung: " . strip_tags($news['content']) . "\n";
            }
        } catch (Exception $e) {}
    }

    // C. Quét Bảng FAQS (Nếu chưa có dữ liệu)
    if (empty($dbContent)) {
        try {
            $stmtFaq = $conn->prepare("
                SELECT question, answer 
                FROM faqs 
                WHERE (status = 1 OR status IS NULL)
                AND (question LIKE ? OR answer LIKE ?)
                ORDER BY id DESC LIMIT 1
            ");
            $stmtFaq->execute([$term, $term]);
            $faq = $stmtFaq->fetch(PDO::FETCH_ASSOC);

            if ($faq) {
                $dbContent .= "CÂU HỎI THƯỜNG GẶP: " . $faq['question'] . "\n";
                $dbContent .= "Trả lời: " . strip_tags($faq['answer']) . "\n";
            }
        } catch (Exception $e) {}
    }

    // D. Tra cứu mở rộng (Matching từng từ) nếu chưa thấy
    if (empty($dbContent) && !empty($keywords)) {
        $whereClause = [];
        $params = [];
        foreach ($keywords as $idx => $kw) {
            $pName = ":kw_" . $idx;
            $whereClause[] = "(title LIKE $pName OR summary LIKE $pName OR content LIKE $pName)";
            $params[$pName] = '%' . $kw . '%';
        }

        try {
            $sqlNews = "SELECT title, summary, content FROM news WHERE (status = 1 OR status IS NULL) AND (" . implode(" OR ", $whereClause) . ") ORDER BY id DESC LIMIT 1";
            $stmtNewsOpt = $conn->prepare($sqlNews);
            $stmtNewsOpt->execute($params);
            $newsOpt = $stmtNewsOpt->fetch(PDO::FETCH_ASSOC);

            if ($newsOpt) {
                $dbContent .= "BÀI VIẾT/HƯỚNG DẪN: " . $newsOpt['title'] . "\n";
                if (!empty($newsOpt['summary'])) $dbContent .= "Tóm tắt: " . $newsOpt['summary'] . "\n";
                if (!empty($newsOpt['content'])) $dbContent .= "Nội dung: " . strip_tags($newsOpt['content']) . "\n";
            }
        } catch (Exception $e) {}
    }

    // =========================================================================
    // BƯỚC 3, 4 & XỬ LÝ CHUYỂN CÂU HỎI CHO ADMIN
    // =========================================================================
    if (!empty($dbContent)) {
        // Gọi Gemini AI để tổng hợp câu trả lời mượt mà từ $dbContent
        $aiReply = generateAIResponse($userMessage, $dbContent);

        if ($aiReply) {
            respond(true, ['reply' => $aiReply]);
        } else {
            // Backup trường hợp API AI gặp sự cố: Trả dữ liệu gốc từ DB
            respond(true, ['reply' => "📌 **Dữ liệu tra cứu:**\n\n" . $dbContent]);
        }
    } else {
        // Lấy thông tin user đăng nhập để lưu vết
        $userId = $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? null;
        $userName = $_SESSION['user_name'] ?? $_SESSION['user']['fullname'] ?? $_SESSION['username'] ?? 'Người dân';

        // 1. Lưu câu hỏi vào bảng unanswered_questions trong CSDL
        try {
            $stmtSave = $conn->prepare("
                INSERT INTO unanswered_questions (user_id, user_name, question, status) 
                VALUES (?, ?, ?, 'pending')
            ");
            $stmtSave->execute([$userId, $userName, $userMessage]);
        } catch (Exception $e) {
            // Bỏ qua nếu chưa tạo bảng hoặc lỗi lưu
        }

        // 2. Trả về phản hồi cho người dân báo câu hỏi đã được chuyển cho Admin
        $replyToUser = "Hệ thống chưa tìm thấy dữ liệu phù hợp trong CSDL cho câu hỏi của anh/chị.\n\n"
                     . "📩 **Thông báo:** Câu hỏi đã được tự động chuyển đến **Ban Quản trị / Bộ phận Một cửa**. Admin sẽ kiểm tra và phản hồi trực tiếp cho anh/chị trong thời gian sớm nhất!";

        respond(true, [
            'reply' => $replyToUser,
            'transferred_to_admin' => true
        ]);
    }

} catch (Exception $e) {
    respond(false, ['message' => 'Lỗi xử lý hệ thống: ' . $e->getMessage()]);
}
