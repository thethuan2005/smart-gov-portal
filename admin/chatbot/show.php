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
c.*,
u.full_name,
u.username,
u.email
FROM ai_conversations c
LEFT JOIN users u
ON c.user_id=u.id
WHERE c.id=?
LIMIT 1
";

$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$data){
    header("Location:index.php");
    exit;
}

$stmt = $conn->prepare("
SELECT COUNT(*)
FROM ai_messages
WHERE conversation_id=?
");

$stmt->execute([$id]);

$totalMessages = $stmt->fetchColumn();

?>

<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Chi tiết hội thoại AI</title>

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

<?php require "../includes/sidebar.php"; ?>

<div class="main">

<?php require "../includes/header.php"; ?>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-4">

<h3>Chi tiết hội thoại AI</h3>

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Quay lại

</a>

</div>

<div class="card shadow-sm">

<div class="card-header bg-primary text-white">

<h5 class="mb-0">

Thông tin hội thoại

</h5>

</div>

<div class="card-body">

<div class="row">
    <div class="col-md-6 mb-3">

<label class="fw-bold">

ID hội thoại

</label>

<div class="form-control bg-light">

#<?= $data['id']; ?>

</div>

</div>

<div class="col-md-6 mb-3">

<label class="fw-bold">

Người dùng

</label>

<div class="form-control bg-light">

<?= htmlspecialchars($data['full_name']); ?>

</div>

</div>

<div class="col-md-6 mb-3">

<label class="fw-bold">

Tên đăng nhập

</label>

<div class="form-control bg-light">

<?= htmlspecialchars($data['username']); ?>

</div>

</div>

<div class="col-md-6 mb-3">

<label class="fw-bold">

Email

</label>

<div class="form-control bg-light">

<?= htmlspecialchars($data['email']); ?>

</div>

</div>

<div class="col-md-12 mb-3">

<label class="fw-bold">

Tiêu đề cuộc hội thoại

</label>

<div class="border rounded p-3 bg-light">

<?= htmlspecialchars($data['title']); ?>

</div>

</div>

<div class="col-md-4 mb-3">

<label class="fw-bold">

Tổng tin nhắn

</label>

<div class="form-control bg-light">

<?= $totalMessages; ?>

</div>

</div>

<div class="col-md-4 mb-3">

<label class="fw-bold">

Ngày tạo

</label>

<div class="form-control bg-light">

<?= date("d/m/Y H:i",strtotime($data['created_at'])); ?>

</div>

</div>

<div class="col-md-4 mb-3">

<label class="fw-bold">

Cập nhật

</label>

<div class="form-control bg-light">

<?= date("d/m/Y H:i",strtotime($data['updated_at'])); ?>

</div>

</div>
<div class="col-md-12 mb-3">

<label class="fw-bold">

Trạng thái

</label>

<div>

<?php if($data['status']==1): ?>

<span class="badge bg-success fs-6">

Đang hoạt động

</span>

<?php else: ?>

<span class="badge bg-danger fs-6">

Đã đóng

</span>

<?php endif; ?>

</div>

</div>

</div>

<hr>

<div class="d-flex justify-content-end">

<a
href="messages.php?id=<?= $data['id']; ?>"
class="btn btn-info me-2">

<i class="bi bi-chat-dots"></i>

Xem tin nhắn

</a>

<a
href="delete.php?id=<?= $data['id']; ?>"
class="btn btn-danger me-2"
onclick="return confirm('Bạn có chắc muốn xóa cuộc hội thoại này?')">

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
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
</script>

<script>

document.addEventListener("DOMContentLoaded",function(){

const card=document.querySelector(".card");

card.classList.add("border-0");

const buttons=document.querySelectorAll(".btn");

buttons.forEach(function(btn){

btn.addEventListener("mouseenter",function(){

this.style.transform="translateY(-2px)";

this.style.transition="all .2s";

});

btn.addEventListener("mouseleave",function(){

this.style.transform="translateY(0)";

});

});

});

</script>

</body>

</html>