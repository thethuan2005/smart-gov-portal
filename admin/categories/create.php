<?php

require_once "../../config/session.php";

if(!isset($_SESSION['admin'])){

header("Location:../login.php");

exit;

}

?>

<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Thêm Danh mục</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>

<?php require "../includes/sidebar.php"; ?>

<div class="main">

<?php require "../includes/header.php"; ?>

<div class="content">

<h3 class="mb-4">

Thêm Danh mục

</h3>

<form action="store.php" method="post">

<div class="mb-3">

<label>

Tên danh mục

</label>

<input
type="text"
name="category_name"
class="form-control"
required>

</div>

<button
class="btn btn-success">

Lưu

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