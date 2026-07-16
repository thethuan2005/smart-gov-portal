<?php

require_once "../../config/database.php";
require_once "../../config/session.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

$id = (int)$_GET['id'];

/* Lấy danh sách danh mục */

$stmt = $conn->query("
SELECT *
FROM categories
WHERE status = 1
ORDER BY category_name ASC
");

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Lấy tin */

$stmt = $conn->prepare("
SELECT *
FROM news
WHERE id = ?
");

$stmt->execute([$id]);

$news = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news) {
    header("Location:index.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Sửa Tin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>

<?php require "../includes/sidebar.php"; ?>

<div class="main">

<?php require "../includes/header.php"; ?>

<div class="content">

<h3 class="mb-4">

Sửa Tin

</h3>

<form action="update.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $news['id']; ?>">

<input type="hidden" name="old_image" value="<?= $news['thumbnail']; ?>">

<div class="mb-3">

<label>Danh mục</label>

<select name="category_id" class="form-select">

<?php foreach($categories as $cat): ?>

<option
value="<?= $cat['id']; ?>"
<?= $cat['id']==$news['category_id']?'selected':''; ?>>

<?= htmlspecialchars($cat['category_name']); ?>

</option>

<?php endforeach; ?>

</select>

</div>

<div class="mb-3">

<label>Tiêu đề</label>

<input
type="text"
name="title"
class="form-control"
value="<?= htmlspecialchars($news['title']); ?>"
required>

</div>

<div class="mb-3">

<label>Mô tả</label>

<textarea
name="summary"
rows="3"
class="form-control"><?= htmlspecialchars($news['summary']); ?></textarea>

</div>

<div class="mb-3">

<label>Nội dung</label>

<textarea
name="content"
rows="10"
class="form-control"><?= htmlspecialchars($news['content']); ?></textarea>

</div>

<div class="mb-3">

<label>Ảnh hiện tại</label>

<br>

<?php if($news['thumbnail']!=""): ?>

<img
src="../../uploads/news/<?= $news['thumbnail']; ?>"
width="200"
class="img-thumbnail">

<?php endif; ?>

</div>

<div class="mb-3">

<label>Ảnh mới</label>

<input
type="file"
name="thumbnail"
class="form-control">

</div>

<div class="mb-3">

<label>Trạng thái</label>

<select
name="status"
class="form-select">

<option
value="1"
<?= $news['status']==1?'selected':''; ?>>

Hiển thị

</option>

<option
value="0"
<?= $news['status']==0?'selected':''; ?>>

Ẩn

</option>

</select>

</div>

<button class="btn btn-success">

Cập nhật

</button>

<a href="index.php" class="btn btn-secondary">

Quay lại

</a>

</form>

</div>

</div>

</body>

</html>