<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$pageTitle = "Tin tức";

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

/*=========================================
=            NHẬN THAM SỐ                 =
=========================================*/

$keyword = trim($_GET['keyword'] ?? '');
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$page = max(1, (int)($_GET['page'] ?? 1));

$limit = 9;
$offset = ($page - 1) * $limit;

/*=========================================
=            ĐIỀU KIỆN TÌM KIẾM           =
=========================================*/

// Chấp nhận status = 1 hoặc status = 'active'
$where = " WHERE (news.status = 1 OR news.status = 'active') ";
$params = [];

if (!empty($keyword)) {
    $where .= " AND (news.title LIKE ? OR news.summary LIKE ?) ";
    $params[] = "%{$keyword}%";
    $params[] = "%{$keyword}%";
}

if ($category > 0) {
    $where .= " AND news.category_id = ? ";
    $params[] = $category;
}

/*=========================================
=            DANH SÁCH TIN TỨC            =
=========================================*/

$sql = "
SELECT
    news.*,
    categories.category_name
FROM news
LEFT JOIN categories ON categories.id = news.category_id
{$where}
ORDER BY news.id DESC
LIMIT {$limit} OFFSET {$offset}
";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$news = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*=========================================
=            TỔNG SỐ TIN                 =
=========================================*/

$countSql = "SELECT COUNT(*) FROM news {$where}";
$stmt = $conn->prepare($countSql);
$stmt->execute($params);

$totalRows = (int)$stmt->fetchColumn();
$totalPages = max(1, ceil($totalRows / $limit));

/*=========================================
=            DANH MỤC                    =
=========================================*/

$categorySql = "SELECT id, category_name FROM categories ORDER BY category_name ASC";
$categories = $conn->query($categorySql)->fetchAll(PDO::FETCH_ASSOC);

/*=========================================
=            TIN MỚI NHẤT                =
=========================================*/

$latestSql = "SELECT * FROM news WHERE (status = 1 OR status = 'active') ORDER BY id DESC LIMIT 5";
$latest = $conn->query($latestSql)->fetchAll(PDO::FETCH_ASSOC);

/*=========================================
=          TIN XEM NHIỀU                 =
=========================================*/

$popularSql = "SELECT * FROM news WHERE (status = 1 OR status = 'active') ORDER BY views DESC LIMIT 5";
$popular = $conn->query($popularSql)->fetchAll(PDO::FETCH_ASSOC);

/*=========================================
=              HEADER                    =
=========================================*/

require_once "../includes/header.php";
require_once "../includes/navbar.php";

// Hàm hỗ trợ kiểm tra và lấy đường dẫn ảnh chuẩn
function getNewsImage($row) {
    // Ưu tiên lấy từ cột 'image', nếu không có thì lấy 'thumbnail'
    $imgName = !empty($row['image']) ? $row['image'] : ($row['thumbnail'] ?? '');
    
    if (!empty($imgName)) {
        if (file_exists("../uploads/news/" . $imgName)) {
            return "../uploads/news/" . $imgName;
        } elseif (file_exists("../uploads/avatar/" . $imgName)) {
            return "../uploads/avatar/" . $imgName;
        }
    }
    return "../assets/images/no-image.jpg"; // Ảnh mặc định nếu không tìm thấy
}

?>

<link rel="stylesheet" href="../public/css/news.css">
<section class="news-hero py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-2 mb-3">Cổng thông tin điện tử</span>
                <h1 class="display-5 fw-bold mb-3">Tin tức - Sự kiện</h1>
                <p class="lead opacity-75">
                    Cập nhật nhanh chóng các tin tức, thông báo, sự kiện, văn bản mới nhất của UBND xã Mỹ Hương.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
<div class="container">
<div class="row">

<!-- ==========================
     DANH SÁCH TIN TỨC
=========================== -->
<div class="col-lg-8">
    <div class="row g-4">
    <?php if(count($news) > 0): ?>
        <?php foreach($news as $row): ?>
            <?php $image = getNewsImage($row); ?>
            <div class="col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                    <div class="position-relative">
                        <img src="<?= $image ?>" class="card-img-top" alt="<?= htmlspecialchars($row['title']) ?>" style="height:200px; object-fit:cover;">
                        <?php if(!empty($row['category_name'])): ?>
                            <span class="badge bg-primary position-absolute top-0 start-0 m-3">
                                <?= htmlspecialchars($row['category_name']) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold mb-2 fs-6 text-truncate-2" style="height: 48px; overflow: hidden;">
                            <?= htmlspecialchars($row['title']) ?>
                        </h5>
                        <p class="text-muted small flex-grow-1">
                            <?= mb_strimwidth(strip_tags($row['summary'] ?? ''), 0, 90, '...') ?>
                        </p>
                        <div class="d-flex justify-content-between text-muted small mb-3">
                            <span><i class="bi bi-calendar3 me-1"></i><?= date("d/m/Y", strtotime($row['created_at'])) ?></span>
                            <span><i class="bi bi-eye me-1"></i><?= (int)($row['views'] ?? 0) ?></span>
                        </div>
                        <a href="news-detail.php?id=<?= $row['id'] ?>" class="btn btn-primary rounded-pill w-100 btn-sm">
                            Đọc tiếp
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-warning text-center p-5 rounded-4">
                <h4 class="mb-2">Không tìm thấy bài viết nào.</h4>
                <p class="mb-0">Thử tìm kiếm với từ khóa khác hoặc bỏ chọn danh mục.</p>
            </div>
        </div>
    <?php endif; ?>
    </div>

    <!-- PHÂN TRANG -->
    <?php if($totalPages > 1): ?>
    <nav class="mt-5">
        <ul class="pagination justify-content-center">
            <?php if($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $page-1 ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>">&laquo;</a>
                </li>
            <?php endif; ?>

            <?php for($i=1; $i<=$totalPages; $i++): ?>
                <li class="page-item <?= $page==$i ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <?php if($page < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $page+1 ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>">&raquo;</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<!-- =====================================
            SIDEBAR
====================================== -->
<div class="col-lg-4">

    <!-- TÌM KIẾM -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3"><i class="bi bi-search me-2"></i>Tìm kiếm</h5>
            <form method="GET">
                <input type="text" name="keyword" class="form-control mb-3" placeholder="Nhập tiêu đề..." value="<?= htmlspecialchars($keyword) ?>">
                <select name="category" class="form-select mb-3">
                    <option value="0">Tất cả danh mục</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $category==$cat['id']?'selected':'' ?>>
                            <?= htmlspecialchars($cat['category_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-primary w-100"><i class="bi bi-search me-1"></i> Tìm kiếm</button>
            </form>
        </div>
    </div>

    <!-- DANH MỤC -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3"><i class="bi bi-folder-fill me-2"></i>Danh mục</h5>
            <ul class="list-group list-group-flush">
                <?php foreach($categories as $cat): ?>
                    <?php
                    $count = $conn->query("SELECT COUNT(*) FROM news WHERE (status=1 OR status='active') AND category_id=".$cat['id'])->fetchColumn();
                    ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <a href="?category=<?= $cat['id'] ?>" class="text-decoration-none text-dark">
                            <?= htmlspecialchars($cat['category_name']) ?>
                        </a>
                        <span class="badge bg-primary-subtle text-primary rounded-pill"><?= $count ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <!-- TIN MỚI NHẤT -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3"><i class="bi bi-newspaper me-2"></i>Tin mới nhất</h5>
            <?php foreach($latest as $item): ?>
                <?php $img = getNewsImage($item); ?>
                <div class="d-flex mb-3 pb-3 border-bottom align-items-center">
                    <img src="<?= $img ?>" width="80" height="60" class="rounded object-fit-cover">
                    <div class="ms-3">
                        <a href="news-detail.php?id=<?= $item['id'] ?>" class="fw-semibold text-dark text-decoration-none d-block small">
                            <?= htmlspecialchars($item['title']) ?>
                        </a>
                        <small class="text-muted fs-7"><i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y', strtotime($item['created_at'])) ?></small>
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