<link
rel="stylesheet"
href="/smart-gov-portal/public/css/style.css">

<?php
require_once __DIR__ . "/../config/database.php";
$db = new Database();
$conn = $db->connect();
$stmt = $conn->query("SELECT * FROM website_settings LIMIT 1");
$website = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<footer class="footer">

<div class="container">

<div class="row gy-5">

<div class="col-lg-4">

<div class="footer-logo d-flex align-items-center mb-3">

<div>

<h3 class="text-white mb-0">

<?= htmlspecialchars($website['site_name']) ?>

</h3>

<small class="text-light">

Cổng thông tin điện tử

</small>

</div>

</div>

<p>

Hệ thống hỗ trợ tra cứu thủ tục hành chính,
tin tức, văn bản pháp luật và tích hợp Trợ lý AI
nhằm hỗ trợ người dân mọi lúc, mọi nơi.

</p>

<div class="mt-4">

<?php if(!empty($website['facebook'])): ?>

<a
href="<?= htmlspecialchars($website['facebook']) ?>"
target="_blank"
class="text-white me-3">

<i class="bi bi-facebook fs-4"></i>

</a>

<?php endif; ?>

</div>

</div>

<div class="col-lg-2">

<h5>Liên kết</h5>

<ul>

<li>

<a href="/smart-gov-portal/pages/home.php">

Trang chủ

</a>

</li>

<li>

<a href="/smart-gov-portal/pages/news.php">

Tin tức

</a>

</li>

<li>

<a href="/smart-gov-portal/pages/procedure.php">

Thủ tục

</a>

</li>

<li>

<a href="/smart-gov-portal/pages/contact.php">

Liên hệ

</a>

</li>

</ul>

</div>

<div class="col-lg-3">

<h5>Dịch vụ</h5>

<ul>

<li>

<a href="/smart-gov-portal/pages/search.php">

Tìm kiếm

</a>

</li>

<li>

<a href="/smart-gov-portal/pages/chatbot.php">

Trợ lý AI

</a>

</li>

<li>

<a href="/smart-gov-portal/pages/procedure.php">

Tra cứu thủ tục

</a>

</li>

<li>

<a href="/smart-gov-portal/pages/news.php">

Tin tức

</a>

</li>

</ul>

</div>

<div class="col-lg-3">

<h5>Thông tin liên hệ</h5>

<div class="footer-contact">

<p>

<i class="bi bi-geo-alt-fill"></i>

<?= nl2br(htmlspecialchars($website['address'])) ?>

</p>

<p>

<i class="bi bi-envelope-fill"></i>

<?= htmlspecialchars($website['email']) ?>

</p>

<p>

<i class="bi bi-telephone-fill"></i>

<?= htmlspecialchars($website['phone']) ?>

</p>

<p>

<i class="bi bi-clock-fill"></i>

<?= htmlspecialchars($website['working_time']) ?>

</p>

</div>

</div>

</div>

<hr>

<div class="row align-items-center">

<div class="col-md-6">



</div>

<div class="col-md-6 text-md-end">

</div>

</div>

</div>

</footer>
