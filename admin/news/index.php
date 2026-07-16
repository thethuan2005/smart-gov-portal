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

$keyword = trim($_GET['keyword'] ?? '');

$sql = "
SELECT
    news.*,
    categories.category_name,
    users.fullname
FROM news
INNER JOIN categories
ON news.category_id = categories.id
INNER JOIN users
ON news.user_id = users.id
";

$params = [];

if($keyword != ""){
    $sql .= "
    WHERE
        news.title LIKE ?
        OR categories.category_name LIKE ?
        OR users.fullname LIKE ?
    ";

    $like = "%".$keyword."%";

    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$sql .= " ORDER BY news.id DESC ";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

$news = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>


<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Quản lý Tin tức</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<?php require "../includes/sidebar.php"; ?>

<div class="main">

<?php require "../includes/header.php"; ?>

<div class="content">


<form method="GET" class="mb-4">

    <div class="row">

        <div class="col-md-5">

            <input
                type="text"
                name="keyword"
                class="form-control"
                placeholder="Tìm theo tiêu đề, danh mục hoặc tác giả..."
                value="<?= htmlspecialchars($keyword) ?>">

        </div>

        <div class="col-md-2">

            <button class="btn btn-success w-100">
                🔍 Tìm kiếm
            </button>

        </div>

        <div class="col-md-2">

            <a href="index.php" class="btn btn-secondary w-100">
                Làm mới
            </a>

        </div>

    </div>

</form>



<a
href="create.php"
class="btn btn-primary">

+ Đăng tin

</a>

</div>

<?php if(isset($_GET['delete'])): ?>

<div class="alert alert-success">

Đã xóa tin thành công.

</div>

<?php endif; ?>

<?php if(isset($_GET['success']) && $_GET['success']=="update"): ?>

<div class="alert alert-success">

Cập nhật tin thành công.

</div>

<?php endif; ?>

<?php if(isset($_GET['success']) && $_GET['success']=="add"): ?>

<div class="alert alert-success">

Đăng tin thành công.

</div>

<?php endif; ?>

<?php if(isset($_GET['success']) && $_GET['success']=="delete"): ?>

<div class="alert alert-danger">

Đã xóa tin thành công.

</div>

<?php endif; ?>

<div class="card shadow-sm border-0 mt-3">

    <div class="card-body p-3">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle mb-0">

<thead>

<tr>

<th>ID</th>

<th>Ảnh</th>

<th>Tiêu đề</th>

<th>Danh mục</th>

<th>Tác giả</th>

<th>Lượt xem</th>

<th>Trạng thái</th>

<th width="170">

Thao tác

</th>

</tr>

</thead>

<tbody>

<?php if(count($news)>0): ?>

<?php foreach($news as $row): ?>

<tr>

<td><?= $row['id'] ?></td>

<td>

<?php if($row['thumbnail']): ?>

<img
src="../../uploads/news/<?= $row['thumbnail'] ?>"
width="80">

<?php endif; ?>

</td>

<td><?= $row['title'] ?></td>

<td><?= $row['category_name'] ?></td>

<td><?= $row['fullname'] ?></td>

<td><?= $row['views'] ?></td>

<td>

<?= $row['status']?'Hiển thị':'Ẩn' ?>

</td>

<td>

<a
href="edit.php?id=<?= $row['id'] ?>"
class="btn btn-warning btn-sm">

Sửa

</a>

<a
href="delete.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Bạn có chắc muốn xóa tin này?');">
Xóa
</a>


</td>

</tr>

<?php endforeach; ?>


<?php else: ?>

<tr>

    <td colspan="8" class="text-center py-4">

        Không tìm thấy tin tức.

    </td>

</tr>

<?php endif; ?>
</tbody>

            </table>

        </div>

    </div>

</div>

</div>

</div>

</body>

</html>