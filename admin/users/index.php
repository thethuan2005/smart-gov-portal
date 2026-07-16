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

$keyword = trim($_GET['keyword'] ?? '');
$status = $_GET['status'] ?? '';
$role = $_GET['role'] ?? '';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if($page<=0){
    $page=1;
}

$limit=10;
$offset=($page-1)*$limit;

$where=[];
$params=[];

if($keyword!=""){

    $where[]="(fullname LIKE ? OR username LIKE ? OR email LIKE ?)";

    $params[]="%$keyword%";
    $params[]="%$keyword%";
    $params[]="%$keyword%";

}

if($status!=""){

    $where[]="status=?";

    $params[]=$status;

}

if($role!=""){

    $where[]="role_id=?";

    $params[]=$role;

}

$whereSql="";

if(count($where)>0){

    $whereSql=" WHERE ".implode(" AND ",$where);

}

$countSql="SELECT COUNT(*) FROM users".$whereSql;

$stmt=$conn->prepare($countSql);

$stmt->execute($params);

$total=$stmt->fetchColumn();

$totalPage=ceil($total/$limit);

$sql="

SELECT *

FROM users

$whereSql

ORDER BY id DESC

LIMIT $offset,$limit

";

$stmt=$conn->prepare($sql);

$stmt->execute($params);

$users=$stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1.0">

<title>Quản lý người dùng</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>

<?php require_once "../includes/sidebar.php"; ?>

<div class="main">

<?php require_once "../includes/header.php"; ?>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h3>Quản lý người dùng</h3>

<p class="text-muted mb-0">

Danh sách tài khoản hệ thống

</p>

</div>

</div>

<div class="card shadow-sm">

<div class="card-body">

<form method="GET">

<div class="row">

<div class="col-md-5">

<input
type="text"
name="keyword"
class="form-control"
placeholder="Tên, Username hoặc Email..."
value="<?= htmlspecialchars($keyword) ?>">

</div>

<div class="col-md-2">

<select
name="role"
class="form-select">

<option value="">Vai trò</option>

<option value="1" <?= $role=="1"?"selected":"" ?>>

Admin

</option>

<option value="2" <?= $role=="2"?"selected":"" ?>>

User

</option>

</select>

</div>
<div class="col-md-2">

<select
name="status"
class="form-select">

<option value="">

Trạng thái

</option>

<option
value="1"
<?= $status=="1"?"selected":""; ?>>

Hoạt động

</option>

<option
value="0"
<?= $status=="0"?"selected":""; ?>>

Khóa

</option>

</select>

</div>

<div class="col-md-3">

<button class="btn btn-primary">

<i class="bi bi-search"></i>

Tìm kiếm

</button>

<a
href="index.php"
class="btn btn-secondary">

Làm mới

</a>

</div>

</div>

</form>

</div>

</div>

<div class="card shadow-sm mt-4">

<div class="card-body p-0">

<div class="table-responsive">

<table class="table table-hover table-bordered align-middle mb-0">

<thead class="table-primary">

<tr>

<th width="60">

ID

</th>

<th width="80">

Avatar

</th>

<th>

Họ tên

</th>

<th>

Username

</th>

<th>

Email

</th>

<th width="100">

Vai trò

</th>

<th width="110">

Trạng thái

</th>

<th width="170">

Ngày tạo

</th>

<th width="200">

Thao tác

</th>

</tr>

</thead>

<tbody>

<?php if(count($users)>0): ?>

<?php foreach($users as $row): ?>

<tr>

<td>

<?= $row['id']; ?>

</td>

<td class="text-center">

<?php if(!empty($row['avatar'])): ?>

<img
src="../../uploads/avatar/<?= $row['avatar']; ?>"
style="width:45px;height:45px;border-radius:50%;object-fit:cover;">

<?php else: ?>

<div
class="bg-secondary text-white rounded-circle d-inline-flex justify-content-center align-items-center"
style="width:45px;height:45px;">

<i class="bi bi-person"></i>

</div>

<?php endif; ?>

</td>

<td>

<strong>

<?= htmlspecialchars($row['fullname']); ?>

</strong>

</td>

<td>

<?= htmlspecialchars($row['username']); ?>

</td>

<td>

<?= htmlspecialchars($row['email']); ?>

</td>

<td>

<?php

if($row['role_id']==1){

echo '<span class="badge bg-danger">Admin</span>';

}else{

echo '<span class="badge bg-primary">User</span>';

}

?>

</td>
<td>

<?php if($row['status']==1): ?>

<span class="badge bg-success">

Hoạt động

</span>

<?php else: ?>

<span class="badge bg-danger">

Đã khóa

</span>

<?php endif; ?>

</td>

<td>

<?= date("d/m/Y H:i",strtotime($row['created_at'])) ?>

</td>

<td>

<a
href="show.php?id=<?= $row['id'] ?>"
class="btn btn-info btn-sm"
title="Chi tiết">

<i class="bi bi-eye"></i>

</a>


<?php if($row['status']==1): ?>

<a
href="status.php?id=<?= $row['id'] ?>&status=0"
class="btn btn-secondary btn-sm"
onclick="return confirm('Khóa tài khoản này?')"
title="Khóa">

<i class="bi bi-lock-fill"></i>

</a>

<?php else: ?>

<a
href="status.php?id=<?= $row['id'] ?>&status=1"
class="btn btn-success btn-sm"
onclick="return confirm('Mở khóa tài khoản này?')"
title="Mở khóa">

<i class="bi bi-unlock-fill"></i>

</a>

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="9" class="text-center py-5">

<i class="bi bi-people display-5 text-secondary"></i>

<p class="mt-3 mb-0">

Không có người dùng nào.

</p>

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

<?php if($totalPage>1): ?>

<nav class="mt-4">

<ul class="pagination justify-content-center">

<li class="page-item <?= $page==1?'disabled':'' ?>">

<a
class="page-link"
href="?page=<?= $page-1 ?>&keyword=<?= urlencode($keyword) ?>&role=<?= $role ?>&status=<?= $status ?>">

<i class="bi bi-chevron-left"></i>

</a>

</li>

<?php

for($i=1;$i<=$totalPage;$i++):

?>

<li class="page-item <?= $page==$i?'active':'' ?>">

<a
class="page-link"
href="?page=<?= $i ?>&keyword=<?= urlencode($keyword) ?>&role=<?= $role ?>&status=<?= $status ?>">

<?= $i ?>

</a>

</li>

<?php endfor; ?>

<li class="page-item <?= $page==$totalPage?'disabled':'' ?>">

<a
class="page-link"
href="?page=<?= $page+1 ?>&keyword=<?= urlencode($keyword) ?>&role=<?= $role ?>&status=<?= $status ?>">

<i class="bi bi-chevron-right"></i>

</a>

</li>

</ul>

</nav>

<?php endif; ?>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.addEventListener("DOMContentLoaded",function(){

    const table=document.querySelector("table");

    if(table){

        table.querySelectorAll("tbody tr").forEach(function(row){

            row.addEventListener("mouseenter",function(){

                this.classList.add("table-active");

            });

            row.addEventListener("mouseleave",function(){

                this.classList.remove("table-active");

            });

        });

    }

});

</script>

</body>

</html>
