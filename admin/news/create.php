<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

$categories = $conn->query("
    SELECT *
    FROM news_categories
    WHERE status = 1
    ORDER BY name ASC
")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Đăng Tin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>

<?php require "../includes/sidebar.php"; ?>

<div class="main">

<?php require "../includes/header.php"; ?>

<div class="content">

<h3 class="mb-4">Đăng Tin Mới</h3>

<form action="store.php" method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Danh mục</label>

<select name="category_id" class="form-select" required>

<option value="">-- Chọn danh mục --</option>

<?php foreach($categories as $cat): ?>

<option value="<?= $cat['id']; ?>">

<?= htmlspecialchars($cat['name']); ?>

</option>

<?php endforeach; ?>

</select>

</div>

<div class="mb-3">

<label>Tiêu đề</label>

<input
type="text"
name="title"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Mô tả ngắn</label>

<textarea
name="summary"
rows="3"
class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Nội dung</label>

<textarea
name="content"
rows="10"
class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Ảnh đại diện</label>

<input
type="file"
name="thumbnail"
class="form-control"
accept="image/*">

</div>

<div class="mb-3">

<label>Trạng thái</label>

<select name="status" class="form-select">

<option value="1">Hiển thị</option>

<option value="0">Ẩn</option>

</select>

</div>

<button class="btn btn-success">

Lưu Tin

</button>

<a href="index.php" class="btn btn-secondary">

Quay lại

</a>

</form>

</div>

</div>

</body>

</html>