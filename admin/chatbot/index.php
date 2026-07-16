<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

$db=new Database();
$conn=$db->connect();

$limit=10;

$page=isset($_GET['page'])?(int)$_GET['page']:1;

if($page<1){
    $page=1;
}

$offset=($page-1)*$limit;

$keyword=trim($_GET['keyword']??'');

$where="";

$params=[];

if($keyword!=""){

    $where=" WHERE u.full_name LIKE ? OR u.username LIKE ? ";

    $params[]="%{$keyword}%";

    $params[]="%{$keyword}%";

}

$sqlCount="

SELECT COUNT(*)

FROM ai_conversations c

LEFT JOIN users u

ON c.user_id=u.id

".$where;

$stmt=$conn->prepare($sqlCount);

$stmt->execute($params);

$total=$stmt->fetchColumn();

$totalPage=ceil($total/$limit);

$sql="

SELECT

c.*,

u.full_name,

u.username,

(

SELECT COUNT(*)

FROM ai_messages m

WHERE m.conversation_id=c.id

) total_messages

FROM ai_conversations c

LEFT JOIN users u

ON c.user_id=u.id

".$where."

ORDER BY c.id DESC

LIMIT $offset,$limit

";

$stmt=$conn->prepare($sql);

$stmt->execute($params);

$conversations=$stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Quản lý AI Chat</title>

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

<h3>

Quản lý AI Chat

</h3>

<a
href="statistics.php"
class="btn btn-success">

<i class="bi bi-bar-chart"></i>

Thống kê

</a>

</div>
<?php if(isset($_GET['success'])): ?>

<div class="alert alert-success alert-dismissible fade show">

<?php

switch($_GET['success']){

    case "delete":

        echo "Đã xóa cuộc hội thoại.";

    break;

}

?>

<button
type="button"
class="btn-close"
data-bs-dismiss="alert"></button>

</div>

<?php endif; ?>

<div class="card shadow-sm mb-4">

<div class="card-body">

<form method="GET">

<div class="row">

<div class="col-md-6">

<label class="form-label">

Tìm kiếm người dùng

</label>

<input
type="text"
name="keyword"
class="form-control"
placeholder="Tên hoặc tài khoản..."
value="<?= htmlspecialchars($keyword); ?>">

</div>

<div class="col-md-6 d-flex align-items-end">

<button
class="btn btn-primary me-2">

<i class="bi bi-search"></i>

Tìm kiếm

</button>

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-repeat"></i>

Làm mới

</a>

</div>

</div>

</form>

</div>

</div>

<div class="card shadow-sm">

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle mb-0">

<thead class="table-primary">

<tr>

<th width="60">

ID

</th>

<th>

Người dùng

</th>

<th>

Tiêu đề

</th>

<th width="120">

Tin nhắn

</th>

<th width="180">

Thời gian

</th>

<th width="170">

Thao tác

</th>

</tr>

</thead>

<tbody>

<?php if(count($conversations)>0): ?>

<?php foreach($conversations as $row): ?>

<tr>

<td>

<?= $row['id']; ?>

</td>

<td>

<strong>

<?= htmlspecialchars($row['full_name']); ?>

</strong>

<br>

<small class="text-muted">

<?= htmlspecialchars($row['username']); ?>

</small>

</td>

<td>

<?= htmlspecialchars($row['title']); ?>

</td>

<td>

<span class="badge bg-primary">

<?= $row['total_messages']; ?>

</span>

</td>

<td>

<?= date("d/m/Y H:i",strtotime($row['created_at'])); ?>

</td>

<td>
<a
href="messages.php?id=<?= $row['id']; ?>"
class="btn btn-info btn-sm">

<i class="bi bi-chat-dots"></i>

</a>

<a
href="show.php?id=<?= $row['id']; ?>"
class="btn btn-primary btn-sm">

<i class="bi bi-eye"></i>

</a>

<a
href="delete.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Bạn có chắc muốn xóa cuộc hội thoại này?')">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="6" class="text-center py-5">

<i class="bi bi-robot display-5 text-secondary"></i>

<p class="mt-3 mb-0">

Chưa có cuộc hội thoại AI nào.

</p>

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

<?php if($totalPage>1): ?>

<nav class="mt-4">

<ul class="pagination justify-content-center">

<li class="page-item <?= $page==1?'disabled':''; ?>">

<a
class="page-link"
href="?page=<?= $page-1 ?>&keyword=<?= urlencode($keyword); ?>">

<i class="bi bi-chevron-left"></i>

</a>

</li>

<?php for($i=1;$i<=$totalPage;$i++): ?>

<li class="page-item <?= $page==$i?'active':''; ?>">

<a
class="page-link"
href="?page=<?= $i ?>&keyword=<?= urlencode($keyword); ?>">

<?= $i ?>

</a>

</li>

<?php endfor; ?>
<li class="page-item <?= $page==$totalPage?'disabled':''; ?>">

<a
class="page-link"
href="?page=<?= $page+1 ?>&keyword=<?= urlencode($keyword); ?>">

<i class="bi bi-chevron-right"></i>

</a>

</li>

</ul>

</nav>

<?php endif; ?>

</div>

<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
</script>

<script>

document.addEventListener("DOMContentLoaded",function(){

const rows=document.querySelectorAll("tbody tr");

rows.forEach(function(row){

row.addEventListener("mouseenter",function(){

this.classList.add("table-active");

});

row.addEventListener("mouseleave",function(){

this.classList.remove("table-active");

});

});

});

</script>
</body>

</html>