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

$totalConversations = $conn->query("
SELECT COUNT(*)
FROM ai_conversations
")->fetchColumn();

$totalMessages = $conn->query("
SELECT COUNT(*)
FROM ai_messages
")->fetchColumn();

$totalUsers = $conn->query("
SELECT COUNT(DISTINCT user_id)
FROM ai_conversations
")->fetchColumn();

$todayMessages = $conn->query("
SELECT COUNT(*)
FROM ai_messages
WHERE DATE(created_at)=CURDATE()
")->fetchColumn();

$monthly = $conn->query("
SELECT
DATE(created_at) AS day,
COUNT(*) AS total
FROM ai_messages
WHERE created_at>=DATE_SUB(NOW(),INTERVAL 30 DAY)
GROUP BY DATE(created_at)
ORDER BY DATE(created_at)
")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Thống kê AI Chat</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../assets/css/admin.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<?php require "../includes/sidebar.php"; ?>

<div class="main">

<?php require "../includes/header.php"; ?>

<div class="content">

<h3 class="mb-4">

<i class="bi bi-bar-chart-fill"></i>

Thống kê AI Chat

</h3>

<div class="row">
    <div class="col-lg-3 col-md-6 mb-4">

<div class="card border-0 shadow-sm bg-primary text-white">

<div class="card-body text-center">

<i class="bi bi-chat-dots-fill display-4"></i>

<h2 class="mt-3">

<?= $totalConversations; ?>

</h2>

<p class="mb-0">

Tổng hội thoại

</p>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card border-0 shadow-sm bg-success text-white">

<div class="card-body text-center">

<i class="bi bi-chat-left-text-fill display-4"></i>

<h2 class="mt-3">

<?= $totalMessages; ?>

</h2>

<p class="mb-0">

Tổng tin nhắn

</p>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card border-0 shadow-sm bg-warning text-dark">

<div class="card-body text-center">

<i class="bi bi-people-fill display-4"></i>

<h2 class="mt-3">

<?= $totalUsers; ?>

</h2>

<p class="mb-0">

Người dùng AI

</p>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card border-0 shadow-sm bg-danger text-white">

<div class="card-body text-center">

<i class="bi bi-calendar-event-fill display-4"></i>

<h2 class="mt-3">

<?= $todayMessages; ?>

</h2>

<p class="mb-0">

Tin nhắn hôm nay

</p>

</div>

</div>

</div>

</div>

<div class="card shadow-sm">

<div class="card-header bg-primary text-white">

<h5 class="mb-0">

Biểu đồ số lượng tin nhắn trong 30 ngày

</h5>

</div>

<div class="card-body">

<canvas
id="messageChart"
height="100"></canvas>

</div>

</div>

<div class="mt-4">

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Quay lại

</a>

</div>
<script>

const labels = [

<?php foreach($monthly as $row): ?>

"<?= date('d/m',strtotime($row['day'])); ?>",

<?php endforeach; ?>

];

const values = [

<?php foreach($monthly as $row): ?>

<?= $row['total']; ?>,

<?php endforeach; ?>

];

const ctx=document.getElementById("messageChart");

new Chart(ctx,{

type:"line",

data:{

labels:labels,

datasets:[{

label:"Tin nhắn AI",

data:values,

borderWidth:3,

fill:false,

tension:0.35

}]

},

options:{

responsive:true,

plugins:{

legend:{

display:true

}

},

scales:{

y:{

beginAtZero:true,

ticks:{

precision:0

}

}

}

}

});

</script>
<div class="row mt-4">

<div class="col-lg-6 mb-4">

<div class="card shadow-sm">

<div class="card-header bg-success text-white">

<h5 class="mb-0">

Tổng quan AI Chat

</h5>

</div>

<div class="card-body">

<table class="table table-bordered mb-0">

<tr>

<th width="55%">

Tổng số hội thoại

</th>

<td>

<?= number_format($totalConversations); ?>

</td>

</tr>

<tr>

<th>

Tổng số tin nhắn

</th>

<td>

<?= number_format($totalMessages); ?>

</td>

</tr>

<tr>

<th>

Người dùng đã sử dụng AI

</th>

<td>

<?= number_format($totalUsers); ?>

</td>

</tr>

<tr>

<th>

Tin nhắn hôm nay

</th>

<td>

<?= number_format($todayMessages); ?>

</td>

</tr>

</table>

</div>

</div>

</div>

<div class="col-lg-6 mb-4">

<div class="card shadow-sm">

<div class="card-header bg-info text-white">

<h5 class="mb-0">

Đánh giá hoạt động

</h5>

</div>

<div class="card-body">

<?php

$avg = $totalConversations > 0
    ? round($totalMessages / $totalConversations,2)
    : 0;

?>

<p>

<strong>Trung bình tin nhắn / hội thoại:</strong>

<?= $avg; ?>

</p>

<p>

<strong>Số người đã tương tác với AI:</strong>

<?= number_format($totalUsers); ?>

</p>

<p>

<strong>Tỷ lệ hoạt động hôm nay:</strong>

<?= $totalMessages>0
? round(($todayMessages/$totalMessages)*100,2)
:0; ?>%

</p>

<div class="progress mt-3">

<div
class="progress-bar bg-success"
role="progressbar"
style="width: <?= $totalMessages>0?($todayMessages/$totalMessages)*100:0; ?>%">

<?= $totalMessages>0
? round(($todayMessages/$totalMessages)*100)
:0; ?>%

</div>

</div>

</div>

</div>

</div>

</div>
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
</script>

<script>

document.addEventListener("DOMContentLoaded",function(){

const cards=document.querySelectorAll(".card");

cards.forEach(function(card){

card.addEventListener("mouseenter",function(){

this.style.transform="translateY(-3px)";

this.style.transition="all .25s ease";

this.style.boxShadow="0 .5rem 1rem rgba(0,0,0,.15)";

});

card.addEventListener("mouseleave",function(){

this.style.transform="translateY(0)";

this.style.boxShadow="";

});

});

});

</script>

</div>

</body>

</html>