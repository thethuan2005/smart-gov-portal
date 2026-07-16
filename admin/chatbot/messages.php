<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if(!isset($_SESSION['admin'])){
    header("Location:../login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$db=new Database();
$conn=$db->connect();

$id=(int)$_GET['id'];

$stmt=$conn->prepare("
SELECT
c.*,
u.full_name,
u.username
FROM ai_conversations c
LEFT JOIN users u
ON c.user_id=u.id
WHERE c.id=?
LIMIT 1
");

$stmt->execute([$id]);

$conversation=$stmt->fetch(PDO::FETCH_ASSOC);

if(!$conversation){

    header("Location:index.php");

    exit;

}

$stmt=$conn->prepare("
SELECT *
FROM ai_messages
WHERE conversation_id=?
ORDER BY created_at ASC
");

$stmt->execute([$id]);

$messages=$stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Lịch sử AI Chat</title>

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

<div>

<h3>Lịch sử hội thoại AI</h3>

<p class="text-muted">

<?= htmlspecialchars($conversation['full_name']) ?>

(<?= htmlspecialchars($conversation['username']) ?>)

</p>

</div>

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Quay lại

</a>

</div>
<div class="card shadow-sm mb-4">

<div class="card-header bg-primary text-white">

<h5 class="mb-0">

Thông tin cuộc hội thoại

</h5>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-4">

<strong>ID hội thoại</strong>

<div>

#<?= $conversation['id']; ?>

</div>

</div>

<div class="col-md-4">

<strong>Người dùng</strong>

<div>

<?= htmlspecialchars($conversation['full_name']); ?>

</div>

</div>

<div class="col-md-4">

<strong>Tài khoản</strong>

<div>

<?= htmlspecialchars($conversation['username']); ?>

</div>

</div>

<div class="col-md-12 mt-3">

<strong>Tiêu đề</strong>

<div class="border rounded p-3 bg-light">

<?= htmlspecialchars($conversation['title']); ?>

</div>

</div>

</div>

</div>

</div>

<div class="card shadow-sm">

<div class="card-header bg-success text-white">

<h5 class="mb-0">

Lịch sử tin nhắn

</h5>

</div>

<div class="card-body">

<?php if(count($messages)>0): ?>

<?php foreach($messages as $msg): ?>

<?php

$isUser=$msg['sender']=="user";

?>

<div class="mb-4">

<div class="d-flex <?= $isUser?'justify-content-end':'justify-content-start'; ?>">

<div
class="p-3 rounded shadow-sm <?= $isUser?'bg-primary text-white':'bg-light'; ?>"
style="max-width:75%;">

<div class="fw-bold mb-2">

<?= $isUser?'Người dùng':'AI'; ?>

</div>

<div>

<?= nl2br(htmlspecialchars($msg['message'])); ?>

</div>

<div class="small mt-2 opacity-75">

<?= date("d/m/Y H:i:s",strtotime($msg['created_at'])); ?>

</div>

</div>

</div>

</div>

<?php endforeach; ?>

<?php else: ?>
    <div class="text-center py-5">

<i class="bi bi-chat-dots display-3 text-secondary"></i>

<p class="mt-3 mb-0">

Chưa có tin nhắn nào trong cuộc hội thoại này.

</p>

</div>

<?php endif; ?>

</div>

<div class="card-footer bg-white">

<div class="d-flex justify-content-between align-items-center">

<div>

<strong>

Tổng số tin nhắn:

</strong>

<span class="badge bg-primary">

<?= count($messages); ?>

</span>

</div>

<div>

<a
href="show.php?id=<?= $conversation['id']; ?>"
class="btn btn-info">

<i class="bi bi-eye"></i>

Chi tiết

</a>

<a
href="delete.php?id=<?= $conversation['id']; ?>"
class="btn btn-danger"
onclick="return confirm('Bạn có chắc muốn xóa cuộc hội thoại này?')">

<i class="bi bi-trash"></i>

Xóa

</a>

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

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

const cards=document.querySelectorAll(".rounded.shadow-sm");

cards.forEach(function(card){

card.addEventListener("mouseenter",function(){

this.style.transform="translateY(-2px)";

this.style.transition="0.2s";

});

card.addEventListener("mouseleave",function(){

this.style.transform="translateY(0px)";

});

});

const container=document.querySelector(".card-body");

container.scrollTop=container.scrollHeight;

});

</script>
</body>

</html>