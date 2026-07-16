<?php

$pageTitle = "Chi tiết tin tức";

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id<=0){
    header("Location: news.php");
    exit;
}

$conn->prepare("
UPDATE news
SET views = views + 1
WHERE id=?
")->execute([$id]);

$sql="

SELECT
n.*,
c.category_name

FROM news n

LEFT JOIN categories c
ON c.id=n.category_id

WHERE n.id=?
AND n.status=1

LIMIT 1

";

$stmt=$conn->prepare($sql);
$stmt->execute([$id]);

$news=$stmt->fetch(PDO::FETCH_ASSOC);

if(!$news){
    header("Location: news.php");
    exit;
}

require_once "../includes/header.php";
require_once "../includes/navbar.php";
?>
<section class="bg-primary text-white py-5">

<div class="container">

<h1 class="fw-bold">

<?= htmlspecialchars($news['title']) ?>

</h1>

<div class="mt-3">

<span class="badge bg-warning text-dark">

<?= htmlspecialchars($news['category_name']) ?>

</span>

<span class="ms-3">

<i class="bi bi-calendar3"></i>

<?= date('d/m/Y',strtotime($news['created_at'])) ?>

</span>

<span class="ms-3">

<i class="bi bi-eye"></i>

<?= $news['views']+1 ?>

lượt xem

</span>

</div>

</div>

</section>
<section class="py-5">

<div class="container">

<div class="row">

<div class="col-lg-8">
    <?php

$image="../uploads/news/".$news['thumbnail'];

if(empty($news['thumbnail']) || !file_exists($image)){
    $image="../assets/images/no-image.jpg";
}

?>

<img
src="<?= $image ?>"
class="img-fluid rounded shadow mb-4"
style="width:100%;">
<?php if(!empty($news['summary'])): ?>

<div class="alert alert-primary">

<strong>Tóm tắt</strong>

<hr>

<?= nl2br(htmlspecialchars($news['summary'])) ?>

</div>

<?php endif; ?>
<div class="news-content">

<?= $news['content'] ?>

</div>
<div class="mt-5">

<a href="news.php" class="btn btn-outline-primary">

<!-- <i class="bi bi-arrow-left"></i> -->

Quay lại danh sách

</a>

</div>

</div>
<div class="col-lg-4">
    <div class="card shadow-sm border-0 rounded-4 mb-4">

<div class="card-header">

Tin mới nhất

</div>

<div class="card-body">
    <?php

$list=$conn->query("

SELECT id,title,thumbnail

FROM news

WHERE status=1

ORDER BY created_at DESC

LIMIT 5

")->fetchAll(PDO::FETCH_ASSOC);

foreach($list as $item):

$img="../uploads/news/".$item['thumbnail'];

if(empty($item['thumbnail']) || !file_exists($img))
    $img="../assets/images/no-image.jpg";

?>

<div class="d-flex mb-3">

<img
src="<?= $img ?>"
width="90"
height="70"
style="object-fit:cover;border-radius:8px;">

<div class="ms-3">

<a
href="news-detail.php?id=<?= $item['id'] ?>"
class="text-decoration-none">

<?= htmlspecialchars($item['title']) ?>

</a>

</div>

</div>

<?php endforeach; ?>

</div>

</div>
<div class="card shadow-sm border-0 rounded-4">

<div class="card-header">

Danh mục

</div>

<div class="list-group list-group-flush">
    <?php

$cats=$conn->query("

SELECT *

FROM categories

WHERE status=1

ORDER BY category_name

")->fetchAll(PDO::FETCH_ASSOC);

foreach($cats as $cat):

$count=$conn->query("

SELECT COUNT(*)

FROM news

WHERE category_id=".$cat['id']."

AND status=1

")->fetchColumn();

?>

<a
href="news.php?category=<?= $cat['id'] ?>"
class="list-group-item d-flex justify-content-between">

<?= htmlspecialchars($cat['category_name']) ?>

<span class="badge bg-primary">

<?= $count ?>

</span>

</a>

<?php endforeach; ?>

</div>

</div>
</div>

</div>

</div>

</section>

<?php require_once "../includes/footer.php"; ?>