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
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name  = trim($_POST['full_name'] ?? '');
    $position   = trim($_POST['position'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $status     = $_POST['status'] ?? 'active';

    if (empty($full_name)) {
        $error = "Vui lòng nhập họ và tên cán bộ.";
    } else {
        // Xử lý Upload Ảnh Avatar
        $avatar_name = '';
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
                    $avatar_name = $newFileName;
                }
            } else {
                $error = "Chỉ chấp nhận các định dạng ảnh: JPG, JPEG, PNG, WEBP.";
            }
        }

        if (empty($error)) {
            try {
                // Đã bỏ cột 'bio' để tránh lỗi CSDL
                $stmt = $conn->prepare("
                    INSERT INTO apparatus_members 
                    (full_name, position, department, email, phone, avatar, sort_order, status, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
                ");
                $stmt->execute([
                    $full_name, $position, $department, $email, $phone, $avatar_name, $sort_order, $status
                ]);

                header("Location: index.php?msg=added");
                exit;
            } catch (Exception $e) {
                $error = "Lỗi khi lưu dữ liệu: " . $e->getMessage();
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
    <title>Thêm Cán Bộ Mới - Admin</title>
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
                    <h4 class="fw-bold mb-1">Thêm Cán Bộ Mới</h4>
                    <p class="text-muted small mb-0">Thêm nhân sự mới vào sơ đồ bộ máy tổ chức.</p>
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
                            <input type="text" name="full_name" class="form-control" required placeholder="Ví dụ: Nguyễn Văn A">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Chức Vụ</label>
                            <input type="text" name="position" class="form-control" placeholder="Ví dụ: Chủ tịch UBND Xã">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phòng Ban / Đơn Vị</label>
                            <input type="text" name="department" class="form-control" placeholder="Ví dụ: Văn phòng HĐND & UBND">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="canbo@myhuong.gov.vn">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Số Điện Thoại</label>
                            <input type="text" name="phone" class="form-control" placeholder="0912...">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Ảnh Đại Diện (Avatar)</label>
                            <input type="file" name="avatar" class="form-control" accept="image/*">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Thứ Tự Sắp Xếp</label>
                            <input type="number" name="sort_order" class="form-control" value="0">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Trạng Thái</label>
                            <select name="status" class="form-select">
                                <option value="active">Hiển thị (Active)</option>
                                <option value="hidden">Tạm ẩn (Hidden)</option>
                            </select>
                        </div>

                        <div class="col-12 pt-2">
                            <button type="submit" class="btn btn-primary px-4 fw-semibold me-2">
                                <i class="bi bi-save me-1"></i> Lưu Cán Bộ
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