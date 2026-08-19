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

// 1. NHẬN DIỆN THÔNG TIN NGƯỜI DÙNG TỪ SESSION
$userId = $_SESSION['user_id'] 
        ?? $_SESSION['id'] 
        ?? $_SESSION['user']['id'] 
        ?? $_SESSION['account']['id'] 
        ?? $_SESSION['username'] 
        ?? $_SESSION['user'] 
        ?? null;

$userName = $_SESSION['user_name'] 
          ?? $_SESSION['user']['fullname'] 
          ?? $_SESSION['user']['name'] 
          ?? $_SESSION['username'] 
          ?? 'Người dân';

if (!$userId) {
    respond(false, ['require_login' => true, 'message' => 'Vui lòng đăng nhập để sử dụng Trợ lý AI.']);
}

// 2. KẾT NỐI CƠ SỞ DỮ LIỆU
$possiblePaths = [
    __DIR__ . '/../config/database.php',
    __DIR__ . '/../../config/database.php',
    $_SERVER['DOCUMENT_ROOT'] . '/smart-gov-portal/config/database.php'
];

$dbPath = null;
foreach ($possiblePaths as $path) {
    if (file_exists($path)) {
        $dbPath = $path;
        break;
    }
}

if (!$dbPath) {
    respond(false, ['message' => 'Không tìm thấy file config/database.php']);
}

require_once $dbPath;

try {
    $conn = null;
    if (class_exists('Database')) {
        /** @var mixed $db */
        $db = new Database();
        if (method_exists($db, 'connect')) {
            $conn = $db->connect();
        } elseif (method_exists($db, 'getConnection')) {
            $conn = $db->getConnection();
        }
    } elseif (isset($GLOBALS['conn'])) {
        $conn = $GLOBALS['conn'];
    } elseif (isset($GLOBALS['pdo'])) {
        $conn = $GLOBALS['pdo'];
    }

    if (!$conn) {
        respond(false, ['message' => 'Không thể kết nối CSDL.']);
    }
} catch (Exception $e) {
    respond(false, ['message' => 'Lỗi CSDL: ' . $e->getMessage()]);
}

// Đọc dữ liệu gửi từ Client
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

// CHỨC NĂNG 1: TẢI LỊCH SỬ CHAT
if (isset($data['action']) && $data['action'] === 'get_history') {
    try {
        $stmtHistory = $conn->prepare("
            SELECT id, question, status, admin_response, DATE_FORMAT(created_at, '%H:%i') as time_str 
            FROM unanswered_questions 
            WHERE user_id = ? 
            ORDER BY id ASC
        ");
        $stmtHistory->execute([$userId]);
        $history = $stmtHistory->fetchAll(PDO::FETCH_ASSOC);

        respond(true, ['history' => $history]);
    } catch (Exception $e) {
        respond(false, ['message' => 'Lỗi tải lịch sử: ' . $e->getMessage()]);
    }
}

// CHỨC NĂNG 2: XỬ LÝ CÂU HỎI MỚI VÀ TRA CỨU DỮ LIỆU
$userMessage = trim($data['message'] ?? '');
if (empty($userMessage)) {
    respond(false, ['message' => 'Nội dung câu hỏi không được để trống.']);
}

function saveChatToDB($conn, $userId, $userName, $question, $response, $status) {
    try {
        $stmtSave = $conn->prepare("
            INSERT INTO unanswered_questions (user_id, user_name, question, admin_response, status) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmtSave->execute([$userId, $userName, $question, $response, $status]);
    } catch (Exception $e) {}
}

function cleanText($str) {
    $str = mb_strtolower($str, 'UTF-8');
    $str = preg_replace('/[^\p{L}\p{N}\s]/u', '', $str);
    return trim(preg_replace('/\s+/', ' ', $str));
}

// Lọc từ ngữ không phù hợp
$badWords = ['dm', 'dcm', 'clmm', 'vl', 'vcl', 'đồ ngu', 'chửi', 'má nó', 'đm', 'đĩ', 'chó', 'lồn', 'cặc'];
$msgLower = mb_strtolower($userMessage, 'UTF-8');
foreach ($badWords as $badWord) {
    if (mb_strpos($msgLower, $badWord) !== false) {
        respond(false, ['message' => 'Cảnh báo: Câu hỏi chứa từ ngữ không phù hợp tiêu chuẩn cộng đồng.']);
    }
}

$cleanUserMsg = cleanText($userMessage);

// BƯỚC 0: GIAO TIẾP TỰ NHIÊN (INTENTS)
$intentResponses = [
    'greetings' => [
        'patterns' => ['hi', 'hello', 'chao', 'xin chao', 'chao bot', 'alo', 'chao anh', 'chao em', 'hế lô', 'helo'],
        'replies' => [
            "Dạ xin chào **{$userName}**! Tôi có thể hỗ trợ thông tin gì cho anh/chị hôm nay ạ?",
            "Chào **{$userName}**! Rất vui được hỗ trợ anh/chị. Anh/chị cần tra cứu thủ tục hay thông tin gì cứ nói nhé!",
            "Chào **{$userName}**! Anh/chị cần hỗ trợ gì tại UBND Xã Mỹ Hương ạ?"
        ]
    ],
    'identity' => [
        'patterns' => ['ban la ai', 'ban la gi', 'ten la gi', 'ai day', 'gioi thieu', 'bot la ai'],
        'replies' => [
            "Tôi là Trợ lý AI tự động của UBND Xã Mỹ Hương, luôn sẵn sàng hỗ trợ anh/chị tra cứu thông tin hành chính 24/7!",
            "Chào anh/chị, tôi là trợ lý ảo phục vụ tư vấn thủ tục hành chính công cho người dân Xã Mỹ Hương."
        ]
    ],
    'thanks' => [
        'patterns' => ['cam on', 'thanks', 'thx', 'ok cam on', 'dieu nay tot', 'cam on bot', 'tuyet voi'],
        'replies' => [
            "Dạ không có chi ạ! Chúc **{$userName}** một ngày thật nhiều niềm vui nhé!",
            "Rất vui được giúp đỡ anh/chị. Nếu cần thêm thông tin gì khác, anh/chị cứ nhắn bất cứ lúc nào ạ!"
        ]
    ],
    'goodbye' => [
        'patterns' => ['tam biet', 'bye', 'goodbye', 'hen gap lai'],
        'replies' => [
            "Tạm biệt **{$userName}**! Hẹn gặp lại anh/chị sau nha.",
            "Dạ chào tạm biệt anh/chị! Chúc anh/chị một ngày tốt lành."
        ]
    ]
];

foreach ($intentResponses as $intent) {
    foreach ($intent['patterns'] as $pattern) {
        if ($cleanUserMsg === $pattern || mb_strpos($cleanUserMsg, $pattern) !== false) {
            $randomReply = $intent['replies'][array_rand($intent['replies'])];
            saveChatToDB($conn, $userId, $userName, $userMessage, $randomReply, 'ai_answered');
            respond(true, ['reply' => $randomReply]);
        }
    }
}

// BƯỚC 1: QUÉT BẢNG `faqs` (TRẢ VỀ NỘI DUNG TỰ NHIÊN)
try {
    $stmtFaqs = $conn->query("SELECT question, answer FROM faqs");
    $allFaqs = $stmtFaqs->fetchAll(PDO::FETCH_ASSOC);

    $bestFaq = null;
    $bestScore = 0;

    foreach ($allFaqs as $faq) {
        $cleanDB = cleanText($faq['question']);
        if (empty($cleanDB)) continue;

        if (mb_strpos($cleanUserMsg, $cleanDB) !== false || mb_strpos($cleanDB, $cleanUserMsg) !== false) {
            $bestFaq = $faq;
            $bestScore = 100;
            break;
        }

        $wordsDB = array_unique(explode(' ', $cleanDB));
        $wordsDB = array_filter($wordsDB, function($w) {
            return mb_strlen($w, 'UTF-8') >= 2;
        });

        $matchedCount = 0;
        foreach ($wordsDB as $w) {
            if (mb_strpos($cleanUserMsg, $w) !== false) {
                $matchedCount++;
            }
        }

        $matchRatio = count($wordsDB) > 0 ? ($matchedCount / count($wordsDB)) : 0;

        if ($matchRatio > $bestScore) {
            $bestScore = $matchRatio;
            $bestFaq = $faq;
        }
    }

    if ($bestFaq && $bestScore >= 0.5) {
        // Lấy trực tiếp câu trả lời trong CSDL mà không thêm các từ tiêu đề rườm rà
        $reply = strip_tags($bestFaq['answer']);
        saveChatToDB($conn, $userId, $userName, $userMessage, $reply, 'ai_answered');
        respond(true, ['reply' => $reply]);
    }
} catch (Exception $e) {}

// BƯỚC 2: QUÉT CÁC BẢNG KHÁC (HÀNH CHÍNH / TIN TỨC)
$dbResults = [];
$otherTables = ['procedures', 'documents', 'ai_documents', 'news', 'apparatus_members', 'site_introductions', 'about'];

foreach ($otherTables as $table) {
    try {
        $colsStmt = $conn->query("DESCRIBE `$table`");
        if (!$colsStmt) continue;
        $columns = $colsStmt->fetchAll(PDO::FETCH_COLUMN);

        $textCols = array_filter($columns, function($c) {
            return in_array($c, ['title', 'name', 'description', 'content', 'summary', 'duties', 'required_documents']);
        });

        if (empty($textCols)) continue;

        $where = [];
        $params = [];
        foreach ($textCols as $col) {
            $where[] = "LOWER(`$col`) LIKE ?";
            $params[] = '%' . $cleanUserMsg . '%';
        }

        $sql = "SELECT * FROM `$table` WHERE " . implode(' OR ', $where) . " LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $content = $row['description'] ?? $row['content'] ?? $row['summary'] ?? '';
            $dbResults[] = strip_tags($content);
            break;
        }
    } catch (Exception $e) {}
}

if (!empty($dbResults)) {
    $reply = implode("\n\n", $dbResults);
    saveChatToDB($conn, $userId, $userName, $userMessage, $reply, 'ai_answered');
    respond(true, ['reply' => $reply]);
}

// BƯỚC 3: PHẢN HỒI KHI KHÔNG TÌM THẤY DỮ LIỆU (TỰ NHIÊN HƠN)
$replyToUser = "Dạ hiện tại hệ thống chưa có thông tin chi tiết về câu hỏi này.\n\n"
             . "Tôi đã gửi câu hỏi của anh/chị đến **Bộ phận Một cửa**. Cán bộ sẽ kiểm tra và hỗ trợ anh/chị trong thời gian sớm nhất ạ!";

saveChatToDB($conn, $userId, $userName, $userMessage, $replyToUser, 'pending');
respond(true, ['reply' => $replyToUser, 'transferred_to_admin' => true]);