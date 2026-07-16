<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../config/database.php";
require_once "../../config/session.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$keyword = trim($_GET['keyword'] ?? '');

if ($keyword != '') {

    $stmtCount = $conn->prepare("
        SELECT COUNT(*)
        FROM categories
        WHERE category_name LIKE ?
    ");
    $stmtCount->execute(["%$keyword%"]);
    $total = $stmtCount->fetchColumn();

    $totalPage = ceil($total / $limit);

    $stmt = $conn->prepare("
        SELECT *
        FROM categories
        WHERE category_name LIKE ?
        ORDER BY id DESC
        LIMIT $offset, $limit
    ");

    $stmt->execute(["%$keyword%"]);

} else {

    $total = $conn->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $totalPage = ceil($total / $limit);

    $stmt = $conn->prepare("
        SELECT *
        FROM categories
        ORDER BY id DESC
        LIMIT $offset, $limit
    ");

    $stmt->execute();

}

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<link rel="stylesheet" href="smart-gov-portal/admin/assets/css/admin.css">

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Quản lý Danh mục</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>

<?php require_once "../includes/sidebar.php"; ?>

<div class="main">

<?php require_once "../includes/header.php"; ?>

<div class="content">

<?php if(isset($_GET['success'])): ?>

    <?php if($_GET['success']=="add"): ?>

        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0">

            <i class="bi bi-check-circle-fill me-2"></i>

            Thêm danh mục thành công.

            <button class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    <?php endif; ?>

    <?php if($_GET['success']=="edit"): ?>

        <div class="alert alert-warning alert-dismissible fade show shadow-sm border-0">

            <i class="bi bi-pencil-square me-2"></i>

            Cập nhật danh mục thành công.

            <button class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    <?php endif; ?>

    <?php if($_GET['success']=="delete"): ?>

        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0">

            <i class="bi bi-trash-fill me-2"></i>

            Xóa danh mục thành công.

            <button class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    <?php endif; ?>

<?php endif; ?>

<div class="page-header mb-4">

    <div>

        <h2 class="page-title">

            <i class="bi bi-folder2-open text-primary me-2"></i>

            Quản lý Danh mục

        </h2>

        <p class="page-subtitle">

            Quản lý các danh mục tin tức của hệ thống.

        </p>

    </div>

    <a href="create.php" class="btn btn-primary btn-lg shadow-sm">

        <i class="bi bi-plus-circle me-2"></i>

        Thêm danh mục

    </a>

</div>

<div class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <form method="GET">

            <div class="row g-3">

                <div class="col-lg-10">

                    <div class="input-group">

                        <span class="input-group-text bg-white">

                            <i class="bi bi-search"></i>

                        </span>

                        <input

                            type="text"

                            name="keyword"

                            class="form-control"

                            placeholder="Nhập tên danh mục..."

                            value="<?= $_GET['keyword'] ?? '' ?>">

                    </div>

                </div>

                <div class="col-lg-2 d-grid">

                    <button class="btn btn-primary">

                        <i class="bi bi-search me-1"></i>

                        Tìm kiếm

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<div class="card shadow border-0">

<div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">

    <h5 class="mb-0">

        <i class="bi bi-table me-2 text-primary"></i>

        Danh sách danh mục

    </h5>

</div>

<div class="table-responsive">

<table class="table table-hover align-middle mb-0">

<thead class="table-light">

<tr>

<th width="80">ID</th>

<th>Tên danh mục</th>

<th>Slug</th>

<th width="140" class="text-center">

Trạng thái

</th>

<th width="170" class="text-center">

Thao tác

</th>

</tr>

</thead>

<tbody>

<?php foreach($categories as $row): ?>

<tr>

<td>

<strong>#<?= $row['id']; ?></strong>

</td>

<td>

<?= $row['category_name']; ?>

</td>

<td>

<code><?= $row['slug']; ?></code>

</td>

<td class="text-center">

<?php if($row['status']): ?>

<span class="badge rounded-pill bg-success">

Hiển thị

</span>

<?php else: ?>

<span class="badge rounded-pill bg-secondary">

Ẩn

</span>

<?php endif; ?>

</td>

<td class="text-center">
    <a
href="edit.php?id=<?= $row['id']; ?>"
class="btn btn-outline-warning btn-sm"
title="Sửa">

<i class="bi bi-pencil-square"></i>

</a>

<a
href="delete.php?id=<?= $row['id']; ?>"
class="btn btn-outline-danger btn-sm"
title="Xóa"
onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này?')">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php endforeach; ?>

<?php if(empty($categories)): ?>

<tr>

<td colspan="5" class="text-center py-5">

<div class="text-muted">

<i class="bi bi-folder-x display-4 d-block mb-3"></i>

<h5>Không có dữ liệu</h5>

<p class="mb-0">

Chưa có danh mục nào hoặc không tìm thấy kết quả.

</p>

</div>

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

<div class="d-flex justify-content-between align-items-center mt-4">

<div>

<p class="text-muted mb-0">

Hiển thị

<strong><?= count($categories) ?></strong>

danh mục

</p>

</div>

<nav>

<ul class="pagination mb-0">

<?php for($i=1;$i<=$totalPage;$i++): ?>

<li class="page-item <?= $page==$i?'active':'' ?>">

<a

class="page-link"

href="?page=<?= $i ?>&keyword=<?= urlencode($_GET['keyword'] ?? '') ?>">

<?= $i ?>

</a>

</li>

<?php endfor; ?>

</ul>

</nav>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
