<?php
// Bật hiển thị lỗi trực tiếp để hỗ trợ phát triển
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1. Tự động tìm file config/database.php theo nhiều cấp thư mục
$possiblePaths = [
    __DIR__ . '/../../config/database.php', // Trường hợp file nằm trong admin/unanswered_questions/
    __DIR__ . '/../config/database.php',    // Trường hợp file nằm trong admin/
    __DIR__ . '/config/database.php',       // Trường hợp file nằm ở thư mục gốc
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
    die("<div style='color:red; padding:20px; font-family:sans-serif;'>
            <h3>⚠️ Không tìm thấy file kết nối CSDL!</h3>
            <p>Vui lòng kiểm tra lại cấu hình đường dẫn tới file <code>config/database.php</code>.</p>
         </div>");
}

require_once $dbPath;

try {
    // 2. Khởi tạo kết nối DB linh hoạt
    $conn = null;
    if (class_exists('Database')) {
        $db = new Database();
        if (method_exists($db, 'connect')) {
            $conn = $db->connect();
        } elseif (method_exists($db, 'getConnection')) {
            $conn = $db->getConnection();
        }
    }

    if (!$conn && isset($GLOBALS['conn'])) {
        $conn = $GLOBALS['conn'];
    }

    if (!$conn) {
        die("<h3 style='color:red;'>Lỗi: Không thể khởi tạo kết nối PDO. Vui lòng kiểm tra file config/database.php</h3>");
    }

    // 3. Xử lý khi Admin gửi phản hồi
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['admin_response'])) {
        $id = intval($_POST['id']);
        $response = trim($_POST['admin_response']);
        
        $stmtUpdate = $conn->prepare("UPDATE unanswered_questions SET admin_response = ?, status = 'answered' WHERE id = ?");
        $stmtUpdate->execute([$response, $id]);
        
        echo "<script>alert('Đã gửi phản hồi thành công!'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
    }

    // 4. Lấy danh sách câu hỏi
    $stmt = $conn->prepare("SELECT * FROM unanswered_questions ORDER BY status ASC, id DESC");
    $stmt->execute();
    $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("<div style='color:red; padding:20px; font-family:sans-serif;'>
            <h3>⚠️ Lỗi truy vấn Cơ sở dữ liệu!</h3>
            <p>Chi tiết lỗi: <code>" . htmlspecialchars($e->getMessage()) . "</code></p>
            <hr>
            <p><b>Gợi ý:</b> Bảng <code>unanswered_questions</code> có thể chưa được tạo trong MySQL. Hãy chạy câu lệnh SQL sau trong phpMyAdmin:</p>
            <pre style='background:#f4f4f4; padding:15px; border:1px solid #ccc; overflow-x:auto;'>
CREATE TABLE IF NOT EXISTS `unanswered_questions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NULL,
  `user_name` VARCHAR(100) NULL,
  `question` TEXT NOT NULL,
  `status` ENUM('pending', 'answered') DEFAULT 'pending',
  `admin_response` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            </pre>
         </div>");
} catch (Exception $e) {
    die("<h3 style='color:red;'>Lỗi hệ thống:</h3> " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý câu hỏi chờ Admin phản hồi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light p-4">
<div class="container bg-white p-4 rounded shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Danh sách câu hỏi AI chưa trả lời (Chờ Admin xử lý)</h3>
        <span class="badge bg-primary fs-6">Tổng số: <?= count($questions) ?></span>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th style="width: 160px;">Người hỏi</th>
                    <th>Nội dung câu hỏi</th>
                    <th style="width: 160px;">Thời gian</th>
                    <th style="width: 130px;">Trạng thái</th>
                    <th style="width: 320px;">Hành động / Phản hồi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($questions)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Hiện tại không có câu hỏi nào cần xử lý.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($questions as $q): ?>
                    <tr>
                        <td><?= $q['id'] ?></td>
                        <td>
                            <strong><?= htmlspecialchars($q['user_name'] ?? 'Người dân') ?></strong>
                            <?php if (!empty($q['user_id'])): ?>
                                <br><small class="text-muted">UID: <?= $q['user_id'] ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($q['question']) ?></td>
                        <td><small><?= date('d/m/Y H:i', strtotime($q['created_at'])) ?></small></td>
                        <td>
                            <?php if ($q['status'] == 'pending'): ?>
                                <span class="badge bg-warning text-dark">Chờ phản hồi</span>
                            <?php else: ?>
                                <span class="badge bg-success">Đã phản hồi</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($q['status'] == 'pending'): ?>
                                <form method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="id" value="<?= $q['id'] ?>">
                                    <input type="text" name="admin_response" class="form-control form-control-sm" placeholder="Nhập câu trả lời..." required>
                                    <button type="submit" class="btn btn-sm btn-primary text-nowrap">Gửi</button>
                                </form>
                            <?php else: ?>
                                <div class="p-2 bg-light rounded text-success small">
                                    <strong>Trả lời:</strong> <?= htmlspecialchars($q['admin_response']) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>