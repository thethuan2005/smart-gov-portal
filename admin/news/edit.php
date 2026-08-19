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

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $status  = (int)($_POST['status'] ?? 1);

    if (empty($title)) {
        $error = "Vui lòng nhập tiêu đề bài viết.";
    } else {
        $image_name = $news['image'];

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
                    if (!empty($news['image']) && file_exists($uploadFileDir . $news['image'])) {
                        unlink($uploadFileDir . $news['image']);
                    }
                    $image_name = $newFileName;
                }
            } else {
                $error = "Chỉ chấp nhận các định dạng ảnh: JPG, JPEG, PNG, WEBP.";
            }
        }

        if (empty($error)) {
            try {
                $stmt = $conn->prepare("
                    UPDATE news 
                    SET title = ?, summary = ?, content = ?, image = ?, status = ? 
                    WHERE id = ?
                ");
                $stmt->execute([$title, $summary, $content, $image_name, $status, $id]);
                header("Location: index.php?msg=saved");
                exit;
            } catch (Exception $e) {
                $error = "Lỗi khi cập nhật bài viết: " . $e->getMessage();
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
    <title>Sửa Bài Viết Tin Tức - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #334155; }
        .card-custom { background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px -5px rgba(0,0,0,0.05); }
        .preview-img { width: 120px; height: 80px; object-fit: cover; border-radius: 8px; }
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
                    <h4 class="fw-bold mb-1">Chỉnh Sửa Bài Viết</h4>
                    <p class="text-muted small mb-0">Thay đổi thông tin tin tức ID #<?= $news['id'] ?></p>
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
                            <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($news['title']) ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Trạng Thái</label>
                            <select name="status" class="form-select">
                                <option value="1" <?= ($news['status'] == 1) ? 'selected' : '' ?>>Hiển thị</option>
                                <option value="0" <?= ($news['status'] == 0) ? 'selected' : '' ?>>Ẩn bài viết</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Ảnh Minh Họa Tin Tức</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <?php if (!empty($news['image']) && file_exists("../../uploads/news/" . $news['image'])): ?>
                                <div class="mt-2 d-flex align-items-center gap-3">
                                    <img src="../../uploads/news/<?= htmlspecialchars($news['image']) ?>" class="preview-img border">
                                    <small class="text-muted">Ảnh minh họa hiện tại</small>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Tóm Tắt Ngắn</label>
                            <textarea name="summary" class="form-control" rows="3"><?= htmlspecialchars($news['summary'] ?? '') ?></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Nội Dung Chi Tiết</label>
                            <textarea name="content" class="form-control" rows="10"><?= htmlspecialchars($news['content'] ?? '') ?></textarea>
                        </div>

                        <div class="col-12 pt-2">
                            <button type="submit" class="btn btn-primary px-4 fw-semibold me-2">
                                <i class="bi bi-check-lg me-1"></i> Cập Nhật Bài Viết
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