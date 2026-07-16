<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<?php

$current = basename($_SERVER['PHP_SELF']);

?>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">

<div class="container">

<a class="navbar-brand d-flex align-items-center fw-bold" href="/smart-gov-portal/">

<!-- <img
src="/smart-gov-portal/assets/images/logo.png"
alt="Logo"
width="45"
class="me-2"> -->

<span class="text-primary">

XÃ MỸ HƯƠNG

</span>

</a>

<button
class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbar">

<span class="navbar-toggler-icon"></span>

</button>

<div
class="collapse navbar-collapse"
id="navbar">

<ul class="navbar-nav mx-auto">

<li class="nav-item">

<a
class="nav-link <?= $current=="index.php"?"active":"" ?>"
href="/smart-gov-portal/">

Trang chủ

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
href="/smart-gov-portal/pages/news.php">

Tin tức

</a>

</li>

<li class="nav-item">
<a
class="nav-link"
href="/smart-gov-portal/pages/procedure.php">
Thủ tục
</a>
</li>

<li class="nav-item">
<li class="nav-item">

</li>

<li class="nav-item">
<a
class="nav-link"
href="/smart-gov-portal/pages/contact.php">
Liên hệ
</a>
</li>

</ul>

<div class="d-flex align-items-center">



<?php if(isset($_SESSION['user'])): ?>

<!-- <span class="me-3">
Xin chào,
<strong><?= htmlspecialchars($_SESSION['user']['fullname']) ?></strong>
</span> -->

<a href="/smart-gov-portal/user/logout.php"
onclick="return confirm('Bạn có chắc chắn muốn đăng xuất không?');"
class="btn btn-outline-primary me-2">
Đăng xuất
</a>

<?php else: ?>
<a href="/smart-gov-portal/public/login.php"
class="btn btn-outline-primary me-2">
Đăng nhập
</a>
<?php endif; ?>

<a href="/smart-gov-portal/pages/chatbot.php"
class="btn btn-primary">
<i class="bi bi-robot"></i>
<!-- Trợ lý AI --> AI
</a>
</div>
</div>
</div>
</nav>
<div style="height:85px;"></div>