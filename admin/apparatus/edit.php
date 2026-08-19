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

// Lấy thông tin cán bộ hiện tại
$stmt = $conn->prepare("SELECT * FROM apparatus_members WHERE id = ?");
$stmt->execute([$id]);
$member = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$member) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name  = trim($_POST['full_name'] ?? '');
    $position   = trim($_POST['position'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $bio        = trim($_POST['bio'] ?? '');
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $status     = $_POST['status'] ?? 'active';

    if (empty($full_name)) {
        $error = "Vui lòng nhập họ và tên cán bộ.";
    } else {
        $avatar_name = $member['avatar'];

        // Nếu có chọn ảnh mới thì cập nhật
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['avatar']['tmp_name'];
            $fileName = $_FILES['avatar']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($fileExtension, $allowedExtensions)) {
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                $uploadFileDir = '../../uploads/avatar/';

                if (!is_dir($uploadFileDir)) {
                    mkdir($uploadFileDir, 0755, true);
                }

                $dest_path = $uploadFileDir . $newFileName;
                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    // Xóa ảnh cũ nếu có
                    if (!empty($member['avatar']) && file_exists($uploadFileDir . $member['avatar'])) {
                        unlink($uploadFileDir . $member['avatar']);
                    }
                    $avatar_name = $newFileName;
                }
            } else {
                $error = "Chỉ chấp nhận định dạng ảnh: JPG, JPEG, PNG, WEBP.";
            }
        }

        if (empty($error)) {
            try {
                $stmt = $conn->prepare("
                    UPDATE apparatus_members 
                    SET full_name = ?, position = ?, department = ?, email = ?, phone = ?, bio = ?, avatar = ?, sort_order = ?, status = ? 
                    WHERE id = ?
                ");
                $stmt->execute([
                    $full_name, $position, $department, $email, $phone, $bio, $avatar_name, $sort_order, $status, $id
                ]);

                header("Location: index.php?msg=updated");
                exit;
            } catch (Exception $e) {
                $error = "Lỗi cập nhật: " . $e->getMessage();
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
    <title>Chỉnh Sửa Cán Bộ - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #334155; }
        .card-custom { background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px -5px rgba(0,0,0,0.05); }
        .preview-avatar { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; }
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
                    <h4 class="fw-bold mb-1">Chỉnh Sửa Thông Tin Cán Bộ</h4>
                    <p class="text-muted small mb-0">Cập nhật thông tin cho cán bộ: <strong><?= htmlspecialchars($member['full_name']) ?></strong></p>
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
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Họ Và Tên <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control" required value="<?= htmlspecialchars($member['full_name']) ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Chức Vụ</label>
                            <input type="text" name="position" class="form-control" value="<?= htmlspecialchars($member['position'] ?? '') ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phòng Ban / Đơn Vị</label>
                            <input type="text" name="department" class="form-control" value="<?= htmlspecialchars($member['department'] ?? '') ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($member['email'] ?? '') ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Số Điện Thoại</label>
                            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($member['phone'] ?? '') ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Ảnh Đại Diện (Thay đổi nếu cần)</label>
                            <input type="file" name="avatar" class="form-control" accept="image/*">
                            <?php if (!empty($member['avatar']) && file_exists("../../uploads/avatar/" . $member['avatar'])): ?>
                                <div class="mt-2 d-flex align-items-center gap-3">
                                    <img src="../../uploads/avatar/<?= htmlspecialchars($member['avatar']) ?>" class="preview-avatar border">
                                    <small class="text-muted">Ảnh hiện tại</small>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Thứ Tự Sắp Xếp</label>
                            <input type="number" name="sort_order" class="form-control" value="<?= (int)($member['sort_order'] ?? 0) ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Trạng Thái</label>
                            <select name="status" class="form-select">
                                <option value="active" <?= ($member['status'] ?? '') === 'active' ? 'selected' : '' ?>>Hiển thị (Active)</option>
                                <option value="hidden" <?= ($member['status'] ?? '') === 'hidden' ? 'selected' : '' ?>>Tạm ẩn (Hidden)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Tiểu Sử / Ghi Chú Công Tác</label>
                            <textarea name="bio" class="form-control" rows="4"><?= htmlspecialchars($member['bio'] ?? '') ?></textarea>
                        </div>

                        <div class="col-12 pt-2">
                            <button type="submit" class="btn btn-primary px-4 fw-semibold me-2">
                                <i class="bi bi-check-lg me-1"></i> Cập Nhật Dữ Liệu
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