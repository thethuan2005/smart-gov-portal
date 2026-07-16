<?php

$pageTitle = "Chi tiết thủ tục";

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id<=0){
    header("Location: procedures.php");
    exit;
}

$stmt = $conn->prepare("
SELECT
p.*,
c.category_name
FROM procedures p
LEFT JOIN categories c
ON p.category_id = c.id
WHERE p.id = ?
LIMIT 1
");

$stmt->execute([$id]);

$procedure = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$procedure){
    header("Location: procedures.php");
    exit;
}

$related = $conn->prepare("
SELECT
id,
title,
processing_time,
fee
FROM procedures
WHERE category_id=?
AND id<>?
AND status=1
ORDER BY created_at DESC
LIMIT 5
");

$related->execute([
    $procedure['category_id'],
    $id
]);

$relatedList = $related->fetchAll(PDO::FETCH_ASSOC);

require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>

<section class="bg-primary text-white py-5">

<div class="container">

<nav>

<!-- <ol class="breadcrumb"> -->

<!-- <li class="breadcrumb-item"> -->

<!-- <a href="../pages/home.php" class="text-white">

Trang chủ

</a> -->

<!-- </li>

<li class="breadcrumb-item"> -->

<!-- <a href="procedure.php" class="text-white">

Thủ tục

</a> -->

<!-- </li>

<li class="breadcrumb-item active text-light">

<?= htmlspecialchars($procedure['title']) ?>

</li> -->
<!-- 
</ol> -->

</nav>

<h1 class="display-5 fw-bold">

<?= htmlspecialchars($procedure['title']) ?>

</h1>

<div class="mt-3">

<span class="badge bg-warning text-dark">

<?= htmlspecialchars($procedure['category_name']) ?>

</span>

<?php if($procedure['status']==1): ?>

<span class="badge bg-success">

Đang áp dụng

</span>

<?php endif; ?>

</div>

</div>

</section>

<section class="py-5">

<div class="container">

<div class="row">

<div class="col-lg-8">

<div class="card border-0 shadow rounded-4">

<div class="card-body p-4">

<h3>

Giới thiệu

</h3>

<p>

<?= nl2br(htmlspecialchars($procedure['description'])) ?>

</p>

<hr>

<h3>

Nội dung thủ tục

</h3>

<div>

<?= $procedure['content'] ?>

</div>

<hr>

<div class="row">

<div class="col-md-6">

<div class="alert alert-primary">

<strong>Thời gian giải quyết</strong>

<br>

<?= htmlspecialchars($procedure['processing_time']) ?>

</div>

</div>

<div class="col-md-6">

<div class="alert alert-success">

<strong>Lệ phí</strong>

<br>

<?= htmlspecialchars($procedure['fee']) ?>

</div>

</div>

</div>

<hr>

<h3>

Hồ sơ cần chuẩn bị

</h3>

<div>

<?= nl2br($procedure['required_documents']) ?>

</div>

<hr>

<h3>

Kết quả thực hiện

</h3>

<div>

<?= nl2br($procedure['result']) ?>

</div>

<hr>

<h3>

Quy trình thực hiện

</h3>

<div>

<?= nl2br($procedure['process']) ?>

</div>

<?php

$file="../uploads/procedures/".$procedure['document_file'];

if(!empty($procedure['document_file']) && file_exists($file)):

?>

<hr>

<a

href="<?= $file ?>"

target="_blank"

class="btn btn-success">

<i class="bi bi-download"></i>

Tải biểu mẫu

</a>

<?php endif; ?>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card border-0 shadow rounded-4 mb-4">

<div class="card-body">

<h4>

Thông tin nhanh

</h4>

<table class="table">

<tr>

<th>Danh mục</th>

<td><?= htmlspecialchars($procedure['category_name']) ?></td>

</tr>

<tr>

<th>Thời gian</th>

<td><?= htmlspecialchars($procedure['processing_time']) ?></td>

</tr>

<tr>

<th>Lệ phí</th>

<td><?= htmlspecialchars($procedure['fee']) ?></td>

</tr>

<tr>

<th>Trạng thái</th>

<td>

<?php if($procedure['status']==1): ?>

<span class="badge bg-success">

Đang áp dụng

</span>

<?php else: ?>

<span class="badge bg-danger">

Ngừng

</span>

<?php endif; ?>

</td>

</tr>

</table>

</div>

</div>

<div class="card border-0 shadow rounded-4 mb-4">

<div class="card-body">

<h4>

Trợ lý AI

</h4>

<p>

Bạn chưa hiểu quy trình thực hiện?

</p>

<a

href="chatbot.php?procedure=<?= $procedure['id'] ?>"

class="btn btn-primary w-100">

Hỏi AI

</a>

</div>

</div>

<div class="card border-0 shadow rounded-4">

<div class="card-body">

<h4>

Thủ tục liên quan

</h4>

<?php foreach($relatedList as $item): ?>

<div class="border-bottom py-3">

<a

href="procedure-detail.php?id=<?= $item['id'] ?>"

class="fw-bold text-decoration-none">

<?= htmlspecialchars($item['title']) ?>

</a>

<br>

<small class="text-muted">

<?= htmlspecialchars($item['processing_time']) ?>

</small>

</div>

<?php endforeach; ?>

</div>

</div>

</div>

</div>

</div>

</section>

<section class="py-5 bg-light">

<div class="container">

<div class="card border-0 bg-primary text-white rounded-4">

<div class="card-body text-center py-5">

<h2>

CẦN HỖ TRỢ

</h2>

<p class="lead">

Trợ lý AI sẽ hướng dẫn bạn từng bước thực hiện thủ tục hành chính.

</p>

<a

href="chatbot.php"

class="btn btn-light btn-lg">

<i class="bi bi-robot"></i>

<!-- Bắt đầu trò chuyện -->

</a>

</div>

</div>

</div>

</section>

<!-- <a href="chatbot.php" class="ai-chat">

<i class="bi bi-robot"></i>

</a>

<div id="backTop" class="back-top">

<i class="bi bi-arrow-up"></i>

</div> -->

<?php require_once "../includes/footer.php"; ?>

<script src="../public/js/main.js"></script>

</body>

</html>
