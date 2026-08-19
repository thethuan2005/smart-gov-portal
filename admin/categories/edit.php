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
$id = (int)($_GET['id'] ?? 0);
$isProcedure = ($tab === 'procedure');
$tableName = $isProcedure ? 'procedure_categories' : 'news_categories';

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("SELECT * FROM {$tableName} WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    header("Location: index.php?tab={$tab}");
    exit;
}

$titleName = $data['name'] ?? $data['category_name'] ?? '';
$title = $isProcedure ? "Sửa Lĩnh vực Thủ tục" : "Sửa Danh mục Tin tức";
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
                <p class="text-muted mb-0">Cập nhật thông tin dữ liệu</p>
            </div>
            <a href="index.php?tab=<?= $tab ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark fw-bold">
                <i class="bi bi-pencil-square me-1"></i> Cập nhật dữ liệu
            </div>
            <div class="card-body">
                <form action="update.php" method="POST">
                    <input type="hidden" name="tab" value="<?= $tab ?>">
                    <input type="hidden" name="id" value="<?= $data['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên hiển thị <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="nameInput" class="form-control" value="<?= htmlspecialchars($titleName) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Đường dẫn tĩnh (Slug)</label>
                        <input type="text" name="slug" id="slugInput" class="form-control" value="<?= htmlspecialchars($data['slug'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="1" <?= $data['status'] == 1 ? 'selected' : '' ?>>Hiển thị</option>
                            <option value="0" <?= $data['status'] == 0 ? 'selected' : '' ?>>Ẩn</option>
                        </select>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-end">
                        <a href="index.php?tab=<?= $tab ?>" class="btn btn-secondary me-2">Hủy</a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-circle me-1"></i> Cập nhật
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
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