<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

$id = (int)$_GET['id'];

$sql = "

SELECT

p.*,

c.category_name

FROM procedures p

LEFT JOIN categories c

ON p.category_id=c.id

WHERE p.id=?

LIMIT 1

";

$stmt = $conn->prepare($sql);

$stmt->execute([$id]);

$procedure = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$procedure){

    header("Location:index.php");

    exit;

}

?>

<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Chi tiết thủ tục</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../assets/css/admin.css">

</head>

<body>

<?php require_once "../includes/sidebar.php"; ?>

<div class="main">

<?php require_once "../includes/header.php"; ?>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h3 class="mb-1">

Chi tiết thủ tục hành chính

</h3>

<p class="text-muted mb-0">

Thông tin chi tiết của thủ tục

</p>

</div>

<div>

<a
href="edit.php?id=<?= $procedure['id']; ?>"
class="btn btn-warning">

<i class="bi bi-pencil-square"></i>

Sửa

</a>

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Quay lại

</a>

</div>

</div>

<div class="card shadow-sm">

<div class="card-header bg-primary text-white">

<h5 class="mb-0">

<i class="bi bi-file-earmark-text"></i>

Thông tin thủ tục

</h5>

</div>

<div class="card-body">
    <div class="row">

<div class="col-md-6 mb-3">

<label class="fw-bold">

Danh mục

</label>

<div class="form-control bg-light">

<?= htmlspecialchars($procedure['category_name']); ?>

</div>

</div>

<div class="col-md-6 mb-3">

<label class="fw-bold">

Trạng thái

</label>

<div>

<?php if($procedure['status']==1): ?>

<span class="badge bg-success fs-6">

Hiển thị

</span>

<?php else: ?>

<span class="badge bg-danger fs-6">

Ẩn

</span>

<?php endif; ?>

</div>

</div>

<div class="col-md-12 mb-3">

<label class="fw-bold">

Tên thủ tục

</label>

<div class="form-control bg-light">

<?= htmlspecialchars($procedure['title']); ?>

</div>

</div>

<div class="col-md-12 mb-3">

<label class="fw-bold">

Mô tả

</label>

<div class="border rounded p-3 bg-light">

<?= nl2br(htmlspecialchars($procedure['description'])); ?>

</div>

</div>

<div class="col-md-12 mb-3">

<label class="fw-bold">

Giấy tờ cần chuẩn bị

</label>

<div class="border rounded p-3 bg-light">

<?= nl2br(htmlspecialchars($procedure['required_documents'])); ?>

</div>

</div>

<div class="col-md-6 mb-3">

<label class="fw-bold">

Thời gian giải quyết

</label>

<div class="form-control bg-light">

<?= htmlspecialchars($procedure['processing_time']); ?>

</div>

</div>

<div class="col-md-6 mb-3">

<label class="fw-bold">

Lệ phí

</label>

<div class="form-control bg-light">

<?= htmlspecialchars($procedure['fee']); ?>

</div>

</div>
<div class="col-md-12 mb-3">

<label class="fw-bold">

Kết quả thực hiện

</label>

<div class="border rounded p-3 bg-light">

<?= nl2br(htmlspecialchars($procedure['result'])); ?>

</div>

</div>

<div class="col-md-12 mb-3">

<label class="fw-bold">

Quy trình thực hiện

</label>

<div
class="border rounded p-3 bg-light"
style="min-height:200px;">

<?= nl2br(htmlspecialchars($procedure['process'])); ?>

</div>

</div>

<div class="col-md-6 mb-3">

<label class="fw-bold">

Ngày cập nhật

</label>

<div class="form-control bg-light">

<?=

!empty($procedure['updated_at'])

? date("d/m/Y H:i",strtotime($procedure['updated_at']))

: "-"

?>

</div>

</div>

<div class="col-md-6 mb-3">

<label class="fw-bold">

Mã thủ tục

</label>

<div class="form-control bg-light">

#<?= $procedure['id']; ?>

</div>

</div>

</div>

<hr>

<div class="d-flex justify-content-end">

<a
href="edit.php?id=<?= $procedure['id']; ?>"
class="btn btn-warning me-2">

<i class="bi bi-pencil-square"></i>

Sửa

</a>

<a
href="delete.php?id=<?= $procedure['id']; ?>"
class="btn btn-danger me-2"
onclick="return confirm('Bạn có chắc muốn xóa thủ tục này?')">

<i class="bi bi-trash"></i>

Xóa

</a>

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left-circle"></i>

Quay lại

</a>

</div>

</div>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.addEventListener("DOMContentLoaded",function(){

    const card=document.querySelector(".card");

    card.classList.add("border-0");

});

</script>

</body>

</html>