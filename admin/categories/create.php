<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

$tab = $_GET['tab'] ?? 'news';
$isProcedure = ($tab === 'procedure');

$title = $isProcedure ? "Thêm Lĩnh vực Thủ tục" : "Thêm Danh mục Tin tức";
$labelName = $isProcedure ? "Tên lĩnh vực thủ tục" : "Tên danh mục tin tức";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<?php require_once "../includes/sidebar.php"; ?>

<div class="main">
    <?php require_once "../includes/header.php"; ?>

    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-1"><?= $title ?></h3>
                <p class="text-muted mb-0">Thêm mới dữ liệu vào hệ thống</p>
            </div>
            <a href="index.php?tab=<?= $tab ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white fw-bold">
                <i class="bi bi-plus-circle me-1"></i> Thông tin nhập liệu
            </div>
            <div class="card-body">
                <form action="store.php" method="POST">
                    <input type="hidden" name="tab" value="<?= $tab ?>">

                    <div class="mb-3">
                        <label class="form-label fw-semibold"><?= $labelName ?> <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="nameInput" class="form-control" placeholder="Nhập tên..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Đường dẫn tĩnh (Slug)</label>
                        <input type="text" name="slug" id="slugInput" class="form-control" placeholder="Tự động tạo nếu để trống">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="1" selected>Hiển thị</option>
                            <option value="0">Ẩn</option>
                        </select>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-end">
                        <a href="index.php?tab=<?= $tab ?>" class="btn btn-secondary me-2">Hủy</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Lưu lại
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Tự động tạo Slug tiếng Việt khi gõ tên
document.getElementById('nameInput').addEventListener('input', function() {
    let slug = this.value.toLowerCase()
        .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
        .replace(/[đĐ]/g, 'd')
        .replace(/([^0-9a-z-\s])/g, '')
        .replace(/(\s+)/g, '-')
        .replace(/^-+|-+$/g, '');
    document.getElementById('slugInput').value = slug;
});
</script>
</body>
</html>