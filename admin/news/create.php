<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

$db = new Database();
$conn = $db->connect();
$error = '';

// Lấy user_id từ Session đăng nhập (nếu không có thì mặc định lấy 1)
$user_id = $_SESSION['admin']['id'] ?? $_SESSION['user_id'] ?? 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title'] ?? '');
    $summary  = trim($_POST['summary'] ?? '');
    $content  = trim($_POST['content'] ?? '');
    $status   = (int)($_POST['status'] ?? 1);

    if (empty($title)) {
        $error = "Vui lòng nhập tiêu đề bài viết.";
    } else {
        $image_name = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['image']['tmp_name'];
            $fileName = $_FILES['image']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($fileExtension, $allowedExtensions)) {
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                $uploadFileDir = '../../uploads/news/';

                if (!is_dir($uploadFileDir)) {
                    mkdir($uploadFileDir, 0755, true);
                }

                if (move_uploaded_file($fileTmpPath, $uploadFileDir . $newFileName)) {
                    $image_name = $newFileName;
                }
            } else {
                $error = "Chỉ chấp nhận các định dạng ảnh: JPG, JPEG, PNG, WEBP.";
            }
        }

        if (empty($error)) {
            try {
                // Thêm cột user_id vào câu lệnh INSERT
                $stmt = $conn->prepare("
                    INSERT INTO news (user_id, title, summary, content, image, status, views, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, 0, NOW())
                ");
                // Truyền $user_id vào tham số đầu tiên
                $stmt->execute([$user_id, $title, $summary, $content, $image_name, $status]);
                
                header("Location: index.php?msg=saved");
                exit;
            } catch (Exception $e) {
                $error = "Lỗi khi lưu bài viết: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Tin Tức Mới - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #334155; }
        .card-custom { background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px -5px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="d-flex">
    <?php if (file_exists("../includes/sidebar.php")) require "../includes/sidebar.php"; ?>

    <div class="main w-100" style="min-height: 100vh;">
        <?php if (file_exists("../includes/header.php")) require "../includes/header.php"; ?>

        <div class="content p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Thêm Tin Tức Mới</h4>
                    <p class="text-muted small mb-0">Tạo tin tức hoặc thông báo mới tải lên hệ thống.</p>
                </div>
                <a href="index.php" class="btn btn-outline-secondary fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Quay lại
                </a>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle me-1"></i> <?= $error ?></div>
            <?php endif; ?>

            <div class="card-custom p-4">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-9">
                            <label class="form-label fw-semibold">Tiêu Đề Bài Viết <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required placeholder="Nhập tiêu đề tin tức...">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Trạng Thái</label>
                            <select name="status" class="form-select">
                                <option value="1">Hiển thị</option>
                                <option value="0">Ẩn bài viết</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Ảnh Minh Họa Tin Tức</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Tóm Tắt Ngắn</label>
                            <textarea name="summary" class="form-control" rows="3" placeholder="Đoạn tóm tắt hiển thị ở danh sách tin..."></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Nội Dung Chi Tiết</label>
                            <textarea name="content" class="form-control" rows="10" placeholder="Nội dung bài viết..."></textarea>
                        </div>

                        <div class="col-12 pt-2">
                            <button type="submit" class="btn btn-primary px-4 fw-semibold me-2">
                                <i class="bi bi-cloud-upload me-1"></i> Đăng Bài Viết
                            </button>
                            <a href="index.php" class="btn btn-light border px-4">Hủy Bỏ</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>