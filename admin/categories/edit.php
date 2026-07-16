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

$id = $_GET['id'];

$sql = "SELECT * FROM categories WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$category = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$category){
    die("Danh mục không tồn tại.");
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Sửa Danh mục</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>

<?php require "../includes/sidebar.php"; ?>

<div class="main">

<?php require "../includes/header.php"; ?>

<div class="content">

<h3 class="mb-4">

Sửa Danh mục

</h3>

<form action="update.php" method="post">

<input
type="hidden"
name="id"
value="<?= $category['id']; ?>">

<div class="mb-3">

<label>

Tên danh mục

</label>

<input
type="text"
name="category_name"
class="form-control"
value="<?= htmlspecialchars($category['category_name']); ?>"
required>

</div>

<div class="mb-3">

<label>

Trạng thái

</label>

<select
name="status"
class="form-select">

<option value="1"
<?= $category['status']==1?'selected':'';?>>

Hiển thị

</option>

<option value="0"
<?= $category['status']==0?'selected':'';?>>

Ẩn

</option>

</select>

</div>

<button
class="btn btn-success">

Cập nhật

</button>

<a
href="index.php"
class="btn btn-secondary">

Quay lại

</a>

</form>

</div>

</div>

</body>

</html>