<?php

$pageTitle = "Tin tức";

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : "";

$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if($page<1){
    $page=1;
}

$limit = 9;

$offset = ($page-1)*$limit;

$where = " WHERE news.status=1 ";

$params = [];

if($keyword!=""){

    $where.=" AND news.title LIKE ? ";

    $params[]="%".$keyword."%";

}

if($category>0){

    $where.=" AND news.category_id=? ";

    $params[]=$category;

}

$sql="SELECT
news.*,
categories.category_name
FROM news
LEFT JOIN categories
ON news.category_id=categories.id
$where
ORDER BY news.published_at DESC
LIMIT $limit OFFSET $offset";

$stmt=$conn->prepare($sql);

$stmt->execute($params);

$news=$stmt->fetchAll(PDO::FETCH_ASSOC);

$countSql="SELECT COUNT(*) FROM news
$where";

$stmt=$conn->prepare($countSql);

$stmt->execute($params);

$totalRows=$stmt->fetchColumn();

$totalPages=ceil($totalRows/$limit);

$categories=$conn->query("
SELECT *
FROM categories
WHERE status=1
ORDER BY category_name
")->fetchAll(PDO::FETCH_ASSOC);

require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>
<section class="news-hero py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-8">
                <span class="badge bg-warning text-dark mb-3 px-3 py-2">
                    Cổng thông tin điện tử
                </span>

                <h1 class="display-5 fw-bold mb-3">
                    Tin tức - Sự kiện
                </h1>

                <p class="lead opacity-75">
                    Cập nhật nhanh chóng các tin tức, thông báo, hoạt động,
                    văn bản mới nhất của UBND xã Mỹ Hương.
                </p>
            </div>
        </div>
    </div>
</section>



<section class="py-5">

<div class="container">

<div class="row">

<div class="col-lg-8">

<div class="row g-4">
    <?php if(count($news)>0): ?>

<?php foreach($news as $row): ?>

<?php

$image="../uploads/news/".$row['thumbnail'];

if(empty($row['thumbnail']) || !file_exists($image)){
    $image="../assets/images/no-image.jpg";
}

?>

<div class="col-md-6">

<div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">

<div class="position-relative">

<img
src="<?= $image ?>"
class="card-img-top"
style="height:230px;object-fit:cover;">

<span
class="badge bg-primary position-absolute top-0 start-0 m-3">

<?= htmlspecialchars($row['category_name']) ?>

</span>

</div>

<div class="card-body d-flex flex-column">

<h4 class="fw-bold mb-3">

<?= htmlspecialchars($row['title']) ?>

</h4>

<p class="text-muted flex-grow-1">

<?= mb_substr(strip_tags($row['summary']),0,120) ?>

...

</p>

<div
class="d-flex justify-content-between align-items-center text-muted small mb-3">

<span>

<i class="bi bi-calendar3"></i>

<?= date('d/m/Y',strtotime($row['created_at'])) ?>

</span>

<span>

<i class="bi bi-eye"></i>

<?= $row['views'] ?>

</span>

</div>

<a href="/smart-gov-portal/pages/news-detail.php?id=<?= $row['id'] ?>"
   class="btn btn-primary rounded-pill w-100">
    Đọc tiếp
   
</a>

</div>

</div>

</div>

<?php endforeach; ?>

<?php else: ?>

<div class="col-12">

<div class="alert alert-warning text-center p-5">

<h4>Không tìm thấy tin tức.</h4>

<p class="mb-0">

Vui lòng thử lại với từ khóa khác.

</p>

</div>

</div>

<?php endif; ?>
</div>

<nav class="mt-5">

<ul class="pagination justify-content-center">

<?php if($page>1): ?>

<li class="page-item">

<a

class="page-link"

href="?page=<?= $page-1 ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>">

«

</a>

</li>

<?php endif; ?>

<?php for($i=1;$i<=$totalPages;$i++): ?>

<li class="page-item <?= $page==$i?'active':'' ?>">

<a

class="page-link"

href="?page=<?= $i ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>">

<?= $i ?>

</a>

</li>

<?php endfor; ?>

<?php if($page<$totalPages): ?>

<li class="page-item">

<a

class="page-link"

href="?page=<?= $page+1 ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>">

»

</a>

</li>

<?php endif; ?>

</ul>

</nav>

</div>
<div class="col-lg-4">

    <!-- Tìm kiếm -->

    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body">

            <h4 class="mb-4">

                <i class="bi bi-search"></i>

                Tìm kiếm

            </h4>

            <form method="GET">

                <input
                    type="text"
                    name="keyword"
                    value="<?= htmlspecialchars($keyword) ?>"
                    class="form-control mb-3"
                    placeholder="Nhập từ khóa...">

                <select
                    name="category"
                    class="form-select mb-3">

                    <option value="0">

                        Tất cả danh mục

                    </option>

                    <?php foreach($categories as $cat): ?>

                    <option
                        value="<?= $cat['id'] ?>"
                        <?= $category==$cat['id']?'selected':'' ?>>

                        <?= htmlspecialchars($cat['category_name']) ?>

                    </option>

                    <?php endforeach; ?>

                </select>

                <button class="btn btn-primary w-100">

                    <!-- <i class="bi bi-search"></i> -->

                    Tìm kiếm

                </button>

            </form>

        </div>

    </div>

    <!-- Danh mục -->

    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body">

            <h4 class="mb-4">

                <i class="bi bi-folder"></i>

                Danh mục

            </h4>

            <ul class="list-group list-group-flush">

                <?php foreach($categories as $cat):

                $count=$conn->query("
                    SELECT COUNT(*)
                    FROM news
                    WHERE status=1
                    AND category_id=".$cat['id'])->fetchColumn();

                ?>

                <li class="list-group-item d-flex justify-content-between">

                    <a
                        class="text-decoration-none"
                        href="?category=<?= $cat['id'] ?>">

                        <?= htmlspecialchars($cat['category_name']) ?>

                    </a>

                    <span class="badge bg-primary rounded-pill">

                        <?= $count ?>

                    </span>

                </li>

                <?php endforeach; ?>

            </ul>

        </div>

    </div>

    <!-- Tin mới -->

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body">

            <h4 class="mb-4">

                <i class="bi bi-newspaper"></i>

                Tin mới nhất

            </h4>

<?php

$latest=$conn->query("

SELECT id,title,thumbnail,created_at

FROM news

WHERE status=1

ORDER BY created_at DESC

LIMIT 5

")->fetchAll(PDO::FETCH_ASSOC);

?>

<?php foreach($latest as $item):

$img="../uploads/news/".$item['thumbnail'];

if(empty($item['thumbnail'])||!file_exists($img)){

$img="../assets/images/no-image.jpg";

}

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
class="fw-semibold text-dark text-decoration-none">

<?= htmlspecialchars($item['title']) ?>

</a>

<div class="small text-muted mt-1">

<i class="bi bi-calendar3"></i>

<?= date('d/m/Y',strtotime($item['created_at'])) ?>

</div>

</div>

</div>

<?php endforeach; ?>

        </div>

    </div>

</div>
</div>

</div>

</section>

<?php require_once "../includes/footer.php"; ?>