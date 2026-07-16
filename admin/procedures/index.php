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

/* ===========================
   TÌM KIẾM
=========================== */

$keyword = trim($_GET['keyword'] ?? '');
$category = $_GET['category'] ?? '';
$status = $_GET['status'] ?? '';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = $page <= 0 ? 1 : $page;

$limit = 10;
$offset = ($page - 1) * $limit;

/* ===========================
   LOAD DANH MỤC
=========================== */

$categoryStmt = $conn->query("
SELECT *
FROM categories
WHERE status=1
ORDER BY category_name ASC
");

$categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);

/* ===========================
   BUILD QUERY
=========================== */

$where = [];
$params = [];

if($keyword != ''){

    $where[] = "p.title LIKE ?";

    $params[] = "%".$keyword."%";

}

if($category != ''){

    $where[] = "p.category_id=?";

    $params[] = $category;

}

if($status !== ''){

    $where[] = "p.status=?";

    $params[] = $status;

}

$whereSql = '';

if(count($where)>0){

    $whereSql = " WHERE ".implode(" AND ",$where);

}

/* ===========================
   ĐẾM
=========================== */

$countSql = "

SELECT COUNT(*)

FROM procedures p

LEFT JOIN categories c

ON p.category_id=c.id

".$whereSql;

$countStmt = $conn->prepare($countSql);

$countStmt->execute($params);

$total = $countStmt->fetchColumn();

$totalPage = ceil($total/$limit);

/* ===========================
   LẤY DỮ LIỆU
=========================== */

$sql = "

SELECT

p.*,

c.category_name

FROM procedures p

LEFT JOIN categories c

ON p.category_id=c.id

".$whereSql."

ORDER BY p.id DESC

LIMIT $offset,$limit

";

$stmt = $conn->prepare($sql);

$stmt->execute($params);

$procedures = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Quản lý thủ tục</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/admin.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

<?php require_once "../includes/sidebar.php"; ?>

<div class="main">

<?php require_once "../includes/header.php"; ?>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h3 class="mb-1">

Quản lý thủ tục hành chính

</h3>

<p class="text-muted mb-0">

Quản lý tất cả thủ tục hành chính

</p>

</div>

<a
href="create.php"
class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Thêm mới

</a>

</div>
<?php if(isset($_GET['success'])): ?>

<div class="alert alert-success alert-dismissible fade show">

<?php

switch($_GET['success']){

    case "add":
        echo "Thêm thủ tục thành công.";
    break;

    case "update":
        echo "Cập nhật thủ tục thành công.";
    break;

    case "delete":
        echo "Xóa thủ tục thành công.";
    break;

}

?>

<button
type="button"
class="btn-close"
data-bs-dismiss="alert">
</button>

</div>

<?php endif; ?>

<div class="card shadow-sm mb-4">

<div class="card-body">

<form method="GET">

<div class="row g-3">

<div class="col-md-4">

<label class="form-label">

Tên thủ tục

</label>

<input
type="text"
name="keyword"
class="form-control"
placeholder="Nhập tên thủ tục..."
value="<?= htmlspecialchars($keyword) ?>">

</div>

<div class="col-md-3">

<label class="form-label">

Danh mục

</label>

<select
name="category"
class="form-select">

<option value="">

Tất cả danh mục

</option>

<?php foreach($categories as $cat): ?>

<option
value="<?= $cat['id']; ?>"
<?= $category==$cat['id']?'selected':'';?>>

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

<option value="">

Tất cả

</option>

<option
value="1"
<?= $status==='1'?'selected':'';?>>

Hiển thị

</option>

<option
value="0"
<?= $status==='0'?'selected':'';?>>

Ẩn

</option>

</select>

</div>

<div class="col-md-3 d-flex align-items-end">

<button
class="btn btn-primary me-2">

<i class="bi bi-search"></i>

Tìm kiếm

</button>

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-clockwise"></i>

Làm mới

</a>

</div>

</div>

</form>

</div>

</div>

<div class="card shadow-sm">

<div class="card-body p-0">

<div class="table-responsive">

<table class="table table-hover table-bordered align-middle mb-0">

<thead class="table-primary">

<tr>

<th width="60">

ID

</th>

<th>

Tên thủ tục

</th>

<th width="180">

Danh mục

</th>

<th width="140">

Thời gian

</th>

<th width="140">

Lệ phí

</th>

<th width="120">

Trạng thái

</th>

<th width="160">

Cập nhật

</th>

<th width="220">

Thao tác

</th>

</tr>

</thead>

<tbody>

<?php if(count($procedures)>0): ?>

<?php foreach($procedures as $row): ?>

<tr>

<td>

<?= $row['id']; ?>

</td>

<td>

<strong>

<?= htmlspecialchars($row['title']); ?>

</strong>

</td>

<td>

<?= htmlspecialchars($row['category_name']); ?>

</td>

<td>

<?= htmlspecialchars($row['processing_time']); ?>

</td>

<td>

<?= htmlspecialchars($row['fee']); ?>

</td>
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

<?=
!empty($row['updated_at'])
? date("d/m/Y H:i", strtotime($row['updated_at']))
: "-"
?>

</td>

<td>

<div class="btn-group" role="group">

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
onclick="return confirm('Bạn có chắc muốn xóa thủ tục này?')">

<i class="bi bi-trash"></i>

</a>

</div>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="8" class="text-center py-5">

<i class="bi bi-folder-x display-5 text-secondary"></i>

<p class="mt-3 mb-0">

Không có dữ liệu.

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

<li class="page-item <?= $page==1?'disabled':''; ?>">

<a
class="page-link"
href="?page=<?= $page-1 ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>&status=<?= $status ?>">

<i class="bi bi-chevron-left"></i>

</a>

</li>

<?php

for($i=1;$i<=$totalPage;$i++):

?>

<li class="page-item <?= $page==$i?'active':''; ?>">

<a
class="page-link"
href="?page=<?= $i ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>&status=<?= $status ?>">

<?= $i ?>

</a>

</li>

<?php endfor; ?>

<li class="page-item <?= $page==$totalPage?'disabled':''; ?>">

<a
class="page-link"
href="?page=<?= $page+1 ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>&status=<?= $status ?>">

<i class="bi bi-chevron-right"></i>

</a>

</li>

</ul>

</nav>

<?php endif; ?>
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