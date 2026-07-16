<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

require_once "../config/database.php";
require_once "../config/session.php";

if(!isset($_SESSION['admin'])){
    header("Location:login.php");
    exit;
}

$db=new Database();
$conn=$db->connect();

/*==============================
THỐNG KÊ
==============================*/

$totalNews=0;
$totalProcedures=0;
$totalUsers=0;
$totalFaq=0;
$totalChat=0;

try{

$totalNews=$conn->query("
SELECT COUNT(*)
FROM news
")->fetchColumn();

}catch(Exception $e){}

try{

$totalProcedures=$conn->query("
SELECT COUNT(*)
FROM procedures
")->fetchColumn();

}catch(Exception $e){}

try{

$totalUsers=$conn->query("
SELECT COUNT(*)
FROM users
")->fetchColumn();

}catch(Exception $e){}

try{

$totalFaq=$conn->query("
SELECT COUNT(*)
FROM faq
")->fetchColumn();

}catch(Exception $e){}

try{

$totalChat=$conn->query("
SELECT COUNT(*)
FROM chat_history
")->fetchColumn();

}catch(Exception $e){}

/*==============================
TIN MỚI
==============================*/

$latestNews=[];

try{

$latestNews=$conn->query("
SELECT
title,
created_at,
status
FROM news
ORDER BY id DESC
LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

}catch(Exception $e){}

/*==============================
THỦ TỤC MỚI
==============================*/

$latestProcedures=[];

try{

$latestProcedures=$conn->query("
SELECT
title,
created_at,
status
FROM procedures
ORDER BY id DESC
LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

}catch(Exception $e){}

/*==============================
USER MỚI
==============================*/

$latestUsers=[];

try{

$latestUsers=$conn->query("
SELECT
fullname,
email,
avatar,
created_at
FROM users
ORDER BY id DESC
LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

}catch(Exception $e){}

?>
<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width,initial-scale=1">

<title>

Dashboard

</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="assets/css/admin.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<link rel="stylesheet" href="smart-gov-portal/admin/assets/css/dashboard.css">

</head>

<body>

<?php require "includes/sidebar.php"; ?>

<div class="main">

<?php require "includes/header.php"; ?>

<div class="content">

<div class="mb-4">



<p class="text-muted">

Chào mừng quay trở lại hệ thống quản trị.

</p>

</div>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">

<div class="card border-0 shadow-sm bg-primary text-white">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center">

<div>

<h6 class="text-uppercase">

Tin tức

</h6>

<h2 class="fw-bold">

<?= $totalNews ?>

</h2>

<p class="mb-0">

Tổng số bài viết

</p>

</div>

<div>

<i class="bi bi-newspaper display-4"></i>

</div>

</div>

</div>

</div>

</div>

<div class="col-xl-3 col-md-6 mb-4">

<div class="card border-0 shadow-sm bg-success text-white">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center">

<div>

<h6 class="text-uppercase">

Thủ tục

</h6>

<h2 class="fw-bold">

<?= $totalProcedures ?>

</h2>

<p class="mb-0">

Tổng thủ tục

</p>

</div>

<div>

<i class="bi bi-file-earmark-text display-4"></i>

</div>

</div>

</div>

</div>

</div>

<div class="col-xl-3 col-md-6 mb-4">

<div class="card border-0 shadow-sm bg-warning text-dark">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center">

<div>

<h6 class="text-uppercase">

FAQ

</h6>

<h2 class="fw-bold">

<?= $totalFaq ?>

</h2>

<p class="mb-0">

Câu hỏi thường gặp

</p>

</div>

<div>

<i class="bi bi-question-circle display-4"></i>

</div>

</div>

</div>

</div>

</div>

<div class="col-xl-3 col-md-6 mb-4">

<div class="card border-0 shadow-sm bg-danger text-white">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center">

<div>

<h6 class="text-uppercase">

Người dùng

</h6>

<h2 class="fw-bold">

<?= $totalUsers ?>

</h2>

<p class="mb-0">

Tài khoản hệ thống

</p>

</div>

<div>

<i class="bi bi-people-fill display-4"></i>

</div>

</div>

</div>

</div>

</div>



<div class="row">

<div class="col-lg-8 mb-4">

<div class="card shadow-sm border-0">

<div class="card-header bg-white">

<h5 class="mb-0">

<i class="bi bi-bar-chart-line"></i>

Thống kê dữ liệu hệ thống

</h5>

</div>

<div class="card-body">

<canvas id="dashboardChart" height="110"></canvas>

</div>

</div>

</div>


<script>

const ctx=document.getElementById('dashboardChart');

new Chart(ctx,{

type:'bar',

data:{

labels:[

'Tin tức',

'Thủ tục',

'FAQ',

'Người dùng',

'Chat AI'

],

datasets:[{

label:'Số lượng',

data:[

<?= $totalNews ?>,

<?= $totalProcedures ?>,

<?= $totalFaq ?>,

<?= $totalUsers ?>,

<?= $totalChat ?>

],

borderWidth:1,

borderRadius:8

}]

},

options:{

responsive:true,

plugins:{

legend:{

display:false

}

},

scales:{

y:{

beginAtZero:true

}

}

}

});

const pie=document.getElementById('pieChart');

new Chart(pie,{

type:'doughnut',

data:{

labels:[

'Tin tức',

'Thủ tục',

'FAQ',

'Người dùng'

],

datasets:[{

data:[

<?= $totalNews ?>,

<?= $totalProcedures ?>,

<?= $totalFaq ?>,

<?= $totalUsers ?>

]

}]

},

options:{

responsive:true,

plugins:{

legend:{

position:'bottom'

}

}

}

});

</script>


<div class="col-lg-6 mb-4">

<div class="card shadow-sm border-0">

<div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

<h5 class="mb-0">

<i class="bi bi-newspaper"></i>

Tin tức mới nhất

</h5>

<a
href="news/index.php"
class="btn btn-light btn-sm">

<!-- Xem tất cả -->

</a>

</div>

<div class="card-body p-0">

<div class="table-responsive">

<table class="table table-hover mb-0 align-middle">

<thead>

<tr>

<th>Tiêu đề</th>

<th width="120">Ngày đăng</th>

<th width="100">Trạng thái</th>

</tr>

</thead>

<tbody>

<?php if(count($latestNews)>0): ?>

<?php foreach($latestNews as $news): ?>

<tr>

<td>

<?= htmlspecialchars($news['title']) ?>

</td>

<td>

<?= date("d/m/Y",strtotime($news['created_at'])) ?>

</td>

<td>

<?php if($news['status']==1): ?>

<span class="badge bg-success">

Hiển thị

</span>

<?php else: ?>

<span class="badge bg-secondary">

Ẩn

</span>

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="3" class="text-center py-4">

Chưa có dữ liệu.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

</div>





<div class="col-lg-6 mb-4">

<div class="card shadow-sm border-0">

<div class="card-header bg-info text-white d-flex justify-content-between align-items-center">

<h5 class="mb-0">

<i class="bi bi-people"></i>

Người dùng mới

</h5>

<a
href="users/index.php"
class="btn btn-light btn-sm">

<!-- Xem tất cả -->

</a>

</div>

<div class="card-body p-0">

<table class="table table-hover align-middle mb-0">

<tbody>

<?php if(count($latestUsers)>0): ?>

<?php foreach($latestUsers as $u): ?>

<tr>

<td width="70">

<?php if(!empty($u['avatar'])): ?>

<img
src="../uploads/avatar/<?= $u['avatar'] ?>"
style="width:50px;height:50px;border-radius:50%;object-fit:cover;">

<?php else: ?>

<div
class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center"
style="width:50px;height:50px;">

<i class="bi bi-person-fill"></i>

</div>

<?php endif; ?>

</td>

<td>

<strong>

<?= htmlspecialchars($u['fullname']) ?>

</strong>

<br>

<small class="text-muted">

<?= htmlspecialchars($u['email']) ?>

</small>

</td>

<td width="120">

<?= date("d/m/Y",strtotime($u['created_at'])) ?>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td class="text-center py-4">

Chưa có người dùng.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

</div>
<?php

/*====================================
THỐNG KÊ AI
====================================*/

$todayChat=0;
$onlineUsers=0;

try{

$stmt=$conn->query("
SELECT COUNT(*)
FROM chat_history
WHERE DATE(created_at)=CURDATE()
");

$todayChat=$stmt->fetchColumn();

}catch(Exception $e){}

try{

$stmt=$conn->query("
SELECT COUNT(*)
FROM users
WHERE status=1
");

$onlineUsers=$stmt->fetchColumn();

}catch(Exception $e){}

/*====================================
HOẠT ĐỘNG GẦN ĐÂY
====================================*/

$activities=[];

try{

$stmt=$conn->query("
SELECT
fullname,
created_at
FROM users
ORDER BY created_at DESC
LIMIT 8
");

$activities=$stmt->fetchAll(PDO::FETCH_ASSOC);

}catch(Exception $e){}

?>


<div class="row">

<div class="col-12">

<div class="card border-0 shadow-sm">

<div class="card-body">

<div class="row text-center">

<div class="col-md-3">

<i class="bi bi-shield-check display-5 text-success"></i>

<h6 class="mt-3">

Bảo mật

</h6>

<p class="text-muted mb-0">

Hệ thống hoạt động an toàn.

</p>

</div>

<div class="col-md-3">

<i class="bi bi-cloud-check display-5 text-primary"></i>

<h6 class="mt-3">

Sao lưu

</h6>

<p class="text-muted mb-0">

Dữ liệu luôn sẵn sàng.

</p>

</div>

<div class="col-md-3">

<i class="bi bi-cpu display-5 text-warning"></i>

<h6 class="mt-3">

AI Assistant

</h6>

<p class="text-muted mb-0">

Sẵn sàng hỗ trợ người dân.

</p>

</div>

<div class="col-md-3">

<i class="bi bi-globe2 display-5 text-danger"></i>

<h6 class="mt-3">

Website

</h6>

<p class="text-muted mb-0">

Hoạt động ổn định.

</p>

</div>

</div>

</div>

</div>

</div>

</div>

<footer class="mt-4">

<div class="card border-0 shadow-sm">

<div class="card-body text-center">

<p class="mb-1 fw-semibold">

CỔNG THÔNG TIN ĐIỆN TỬ XÃ MỸ HƯƠNG

</p>


</div>

</div>

</footer>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>

setInterval(function(){

const now=new Date();

const h=String(now.getHours()).padStart(2,'0');
const m=String(now.getMinutes()).padStart(2,'0');
const s=String(now.getSeconds()).padStart(2,'0');

const clock=document.getElementById("liveClock");

if(clock){

clock.innerHTML=h+":"+m+":"+s;

}

},1000);

</script>
</body>

</html>