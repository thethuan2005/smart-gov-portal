<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pageTitle = "Chi tiết tin tức";

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

/*=========================================
=            NHẬN ID BÀI VIẾT            =
=========================================*/
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: news.php");
    exit;
}

/*=========================================
=          TĂNG LƯỢT XEM                 =
=========================================*/
$update = $conn->prepare("UPDATE news SET views = views + 1 WHERE id = ?");
$update->execute([$id]);

/*=========================================
=          LẤY CHI TIẾT TIN              =
=========================================*/
$sql = "
SELECT
    n.id,
    n.category_id,
    n.title,
    n.slug,
    n.summary,
    n.content,
    n.image,
    n.thumbnail,
    n.views,
    n.status,
    n.published_at,
    n.created_at,
    c.category_name
FROM news n
LEFT JOIN categories c ON c.id = n.category_id
WHERE n.id = ? AND n.status = 1
LIMIT 1
";

$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$news = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news) {
    header("Location: news.php");
    exit;
}

/*=========================================
=       LẤY DỮ LIỆU FILE ĐÍNH KÈM         =
=========================================*/
$sqlDocs = "
SELECT id, title, file_name, file_path, file_type 
FROM documents 
WHERE news_id = ? AND status = 1
";
$stmtDocs = $conn->prepare($sqlDocs);
$stmtDocs->execute([$id]);
$documents = $stmtDocs->fetchAll(PDO::FETCH_ASSOC);

/*=========================================
=          HEADER                        =
=========================================*/
require_once "../includes/header.php";
require_once "../includes/navbar.php";
?>

<section class="bg-primary text-white py-5">
    <div class="container">
        <h1 class="fw-bold mb-3"><?= htmlspecialchars($news['title']) ?></h1>
        <div class="d-flex flex-wrap align-items-center gap-3">
            <?php if (!empty($news['category_name'])): ?>
                <span class="badge bg-warning text-dark px-3 py-2">
                    <?= htmlspecialchars($news['category_name']) ?>
                </span>
            <?php endif; ?>
            <span>
                <i class="bi bi-calendar3"></i>
                <?= date("d/m/Y", strtotime($news['published_at'] ?: $news['created_at'])) ?>
            </span>
            <span>
                <i class="bi bi-eye"></i>
                <?= (int)$news['views'] ?> lượt xem
            </span>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- ======================================
                    NỘI DUNG CHÍNH
            ======================================= -->
            <div class="col-lg-8">
                <?php
                // Kiểm tra tên ảnh (hình đại diện)
                $thumbName = !empty($news['image']) ? $news['image'] : $news['thumbnail'];
                $imagePath = "../uploads/news/" . $thumbName;
                
                if (empty($thumbName) || !file_exists($imagePath)) {
                    $imagePath = "../assets/images/no-image.jpg"; 
                }
                ?>

                <img src="<?= $imagePath ?>" 
                     class="img-fluid rounded-4 shadow mb-4" 
                     style="width:100%;max-height:520px;object-fit:cover;" 
                     alt="<?= htmlspecialchars($news['title']) ?>">

                <?php if (!empty($news['summary'])): ?>
                    <div class="alert alert-primary rounded-4">
                        <h5 class="fw-bold mb-3">Tóm tắt</h5>
                        <p class="mb-0"><?= nl2br(htmlspecialchars($news['summary'])) ?></p>
                    </div>
                <?php endif; ?>

                <div class="news-content mb-4">
                    <?= $news['content'] ?>
                </div>

                <!-- ======================================
                        HIỂN THỊ TÀI LIỆU ĐÍNH KÈM (BẢNG DOCUMENTS)
                ======================================= -->
                <?php if (!empty($documents)): ?>
                    <div class="card border-0 shadow-sm bg-light rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3 text-primary">
                                <i class="bi bi-paperclip me-2"></i>Tài liệu / File đính kèm
                            </h5>
                            <div class="list-group list-group-flush rounded-3">
                                <?php foreach ($documents as $doc): ?>
                                    <?php 
                                    // Xử lý đường dẫn file (file_path đã chứa "uploads/documents/...")
                                    $filePath = "../" . ltrim($doc['file_path'], '/'); 
                                    $fileTitle = !empty($doc['title']) ? $doc['title'] : ($doc['file_name'] ?? 'Tài liệu đính kèm');
                                    ?>
                                    <div class="list-group-item d-flex align-items-center justify-content-between bg-white mb-2 rounded-3 border">
                                        <div class="d-flex align-items-center text-truncate me-3">
                                            <i class="bi bi-file-earmark-arrow-down fs-4 text-danger me-3"></i>
                                            <div>
                                                <h6 class="fw-semibold text-dark mb-0 text-truncate"><?= htmlspecialchars($fileTitle) ?></h6>
                                                <?php if (!empty($doc['file_type'])): ?>
                                                    <small class="text-muted text-uppercase"><?= htmlspecialchars($doc['file_type']) ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <a href="<?= htmlspecialchars($filePath) ?>" download target="_blank" class="btn btn-sm btn-primary rounded-pill px-3 flex-shrink-0">
                                            <i class="bi bi-download me-1"></i> Tải về
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="mt-4">
                    <a href="news.php" class="btn btn-outline-primary rounded-pill">
                        <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
                    </a>
                </div>
            </div>

            <!-- ======================================
                        SIDEBAR
            ======================================= -->
            <div class="col-lg-4">
                <?php
                /* TIN MỚI NHẤT */
                $sqlLatest = "
                    SELECT id, title, image, thumbnail, published_at, created_at
                    FROM news
                    WHERE status = 1 AND id <> ?
                    ORDER BY published_at DESC, created_at DESC
                    LIMIT 5
                ";
                $stmtLatest = $conn->prepare($sqlLatest);
                $stmtLatest->execute([$id]);
                $latest = $stmtLatest->fetchAll(PDO::FETCH_ASSOC);
                ?>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body">
                        <h4 class="fw-bold mb-4">
                            <i class="bi bi-newspaper me-2"></i>Tin mới nhất
                        </h4>
                        <?php foreach ($latest as $item): ?>
                            <?php
                            $sideThumb = !empty($item['image']) ? $item['image'] : $item['thumbnail'];
                            $img = "../uploads/news/" . $sideThumb;
                            if (empty($sideThumb) || !file_exists($img)) {
                                $img = "../assets/images/no-image.jpg";
                            }
                            ?>
                            <div class="d-flex mb-3 pb-3 border-bottom">
                                <img src="<?= $img ?>" width="90" height="70" style="object-fit:cover;border-radius:10px;">
                                <div class="ms-3">
                                    <a href="news-detail.php?id=<?= $item['id'] ?>" class="fw-semibold text-dark text-decoration-none d-block">
                                        <?= htmlspecialchars($item['title']) ?>
                                    </a>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3"></i>
                                        <?= date("d/m/Y", strtotime($item['published_at'] ?: $item['created_at'])) ?>
                                    </small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php
                /* DANH MỤC */
                $sqlCat = "SELECT id, category_name FROM categories WHERE status=1 ORDER BY category_name";
                $categories = $conn->query($sqlCat)->fetchAll(PDO::FETCH_ASSOC);
                ?>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <h4 class="fw-bold mb-4">
                            <i class="bi bi-folder me-2"></i>Danh mục
                        </h4>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($categories as $cat): ?>
                                <?php
                                $stmtCount = $conn->prepare("SELECT COUNT(*) FROM news WHERE category_id = ? AND status = 1");
                                $stmtCount->execute([$cat['id']]);
                                $count = $stmtCount->fetchColumn();
                                ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <a href="news.php?category=<?= $cat['id'] ?>" class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($cat['category_name']) ?>
                                    </a>
                                    <span class="badge bg-primary rounded-pill"><?= $count ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
/*=========================================
=          BÀI VIẾT LIÊN QUAN            =
=========================================*/
$sqlRelated = "
    SELECT id, title, image, thumbnail, summary, published_at, created_at
    FROM news
    WHERE status = 1 AND category_id = ? AND id <> ?
    ORDER BY published_at DESC, created_at DESC
    LIMIT 3
";
$stmtRelated = $conn->prepare($sqlRelated);
$stmtRelated->execute([$news['category_id'], $news['id']]);
$related = $stmtRelated->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if (count($related) > 0): ?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Bài viết liên quan</h2>
            <a href="news.php?category=<?= $news['category_id'] ?>" class="btn btn-outline-primary rounded-pill">Xem tất cả</a>
        </div>
        <div class="row g-4">
            <?php foreach ($related as $row): ?>
                <?php
                $relThumb = !empty($row['image']) ? $row['image'] : $row['thumbnail'];
                $image = "../uploads/news/" . $relThumb;
                if (empty($relThumb) || !file_exists($image)) {
                    $image = "../assets/images/no-image.jpg";
                }
                ?>
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <img src="<?= $image ?>" class="card-img-top" style="height:220px;object-fit:cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-bold mb-3"><?= htmlspecialchars($row['title']) ?></h5>
                            <p class="text-muted flex-grow-1">
                                <?= mb_substr(strip_tags($row['summary']), 0, 100) ?>...
                            </p>
                            <div class="d-flex justify-content-between text-muted small mb-3">
                                <span>
                                    <i class="bi bi-calendar3"></i>
                                    <?= date("d/m/Y", strtotime($row['published_at'] ?: $row['created_at'])) ?>
                                </span>
                            </div>
                            <a href="news-detail.php?id=<?= $row['id'] ?>" class="btn btn-primary rounded-pill">Đọc tiếp</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once "../includes/footer.php"; ?>