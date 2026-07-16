<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if(!isset($_SESSION['admin'])){
    header("Location:../login.php");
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

$category=(int)($_GET['category']??0);

$status=$_GET['status']??'';

$where=[];

$params=[];

if($keyword!=""){
    $where[]="f.question LIKE ?";
    $params[]="%{$keyword}%";
}

if($category>0){
    $where[]="f.category_id=?";
    $params[]=$category;
}

if($status!==""){
    $where[]="f.status=?";
    $params[]=$status;
}

$whereSql="";

if(count($where)>0){
    $whereSql=" WHERE ".implode(" AND ",$where);
}

$countSql="

SELECT COUNT(*)

FROM faqs f

".$whereSql;

$stmt=$conn->prepare($countSql);

$stmt->execute($params);

$total=$stmt->fetchColumn();

$totalPage=ceil($total/$limit);

$sql="

SELECT

f.*,

c.category_name

FROM faqs f

LEFT JOIN categories c

ON f.category_id=c.id

".$whereSql."

ORDER BY f.sort_order ASC,f.id DESC

LIMIT $offset,$limit

";

$stmt=$conn->prepare($sql);

$stmt->execute($params);

$faqs=$stmt->fetchAll(PDO::FETCH_ASSOC);

$categories=$conn->query("

SELECT *

FROM categories

WHERE status=1

ORDER BY category_name ASC

")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Quản lý FAQ</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>

<?php require_once "../includes/sidebar.php"; ?>

<div class="main">

<?php require_once "../includes/header.php"; ?>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-4">

<h3>Quản lý Hỏi đáp (FAQ)</h3>

<a
href="create.php"
class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Thêm FAQ

</a>

</div>
<?php if(isset($_GET['success'])): ?>

<div class="alert alert-success alert-dismissible fade show">

<?php

switch($_GET['success']){

    case "add":
        echo "Thêm FAQ thành công.";
    break;

    case "update":
        echo "Cập nhật FAQ thành công.";
    break;

    case "delete":
        echo "Xóa FAQ thành công.";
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

<div class="row g-3">

<div class="col-md-4">

<label class="form-label">

Câu hỏi

</label>

<input
type="text"
name="keyword"
class="form-control"
placeholder="Nhập câu hỏi..."
value="<?= htmlspecialchars($keyword); ?>">

</div>

<div class="col-md-3">

<label class="form-label">

Danh mục

</label>

<select
name="category"
class="form-select">

<option value="">Tất cả</option>

<?php foreach($categories as $cat): ?>

<option
value="<?= $cat['id']; ?>"
<?= $category==$cat['id']?'selected':''; ?>>

<?= htmlspecialchars($cat['category_name']); ?>

</option>

<?php endforeach; ?>

</select>

</div>

<div class="col-md-2">

<label class="form-label">

Trạng thái

</label>

<select
name="status"
class="form-select">

<option value="">Tất cả</option>

<option
value="1"
<?= $status==='1'?'selected':''; ?>>

Hiển thị

</option>

<option
value="0"
<?= $status==='0'?'selected':''; ?>>

Ẩn

</option>

</select>

</div>

<div class="col-md-3 d-flex align-items-end">

<button class="btn btn-primary me-2">

<i class="bi bi-search"></i>

Tìm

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

<th width="60">ID</th>

<th>Câu hỏi</th>

<th width="180">Danh mục</th>

<th width="90">STT</th>

<th width="110">Trạng thái</th>

<th width="180">Thao tác</th>

</tr>

</thead>

<tbody>

<?php if(count($faqs)>0): ?>

<?php foreach($faqs as $row): ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['question']); ?></td>

<td><?= htmlspecialchars($row['category_name']); ?></td>

<td><?= $row['sort_order']; ?></td>

<td>
    <?php if($row['status']==1): ?>

<span class="badge bg-success">

Hiển thị

</span>

<?php else: ?>

<span class="badge bg-danger">

Ẩn

</span>

<?php endif; ?>

</td>

<td>

<a
href="show.php?id=<?= $row['id']; ?>"
class="btn btn-info btn-sm">

<i class="bi bi-eye"></i>

</a>

<a
href="edit.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

</a>

<a
href="delete.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Bạn có chắc muốn xóa FAQ này?')">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="6" class="text-center py-5">

<i class="bi bi-question-circle display-5 text-secondary"></i>

<p class="mt-3 mb-0">

Chưa có dữ liệu FAQ.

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
href="?page=<?= $page-1 ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>&status=<?= $status; ?>">

<i class="bi bi-chevron-left"></i>

</a>

</li>

<?php

for($i=1;$i<=$totalPage;$i++):

?>

<li class="page-item <?= $page==$i?'active':''; ?>">

<a
class="page-link"
href="?page=<?= $i ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>&status=<?= $status; ?>">

<?= $i ?>

</a>

</li>

<?php endfor; ?>
<li class="page-item <?= $page==$totalPage?'disabled':''; ?>">

<a
class="page-link"
href="?page=<?= $page+1 ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>&status=<?= $status; ?>">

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