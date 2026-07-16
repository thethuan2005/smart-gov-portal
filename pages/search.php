<?php
ini_set('display_errors',1);
error_reporting(E_ALL);

$pageTitle = "Tìm kiếm";

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

$q = trim($_GET['q'] ?? '');

$news = [];
$procedures = [];
$faqs = [];

if($q != ''){

    $like = "%{$q}%";

    // Tin tức
    $stmt = $conn->prepare("
        SELECT id,title,summary,created_at
        FROM news
        WHERE title LIKE ?
           OR summary LIKE ?
        ORDER BY created_at DESC
    ");
    $stmt->execute([$like,$like]);
    $news = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Thủ tục
    $stmt = $conn->prepare("
        SELECT id,title,description
        FROM procedures
        WHERE title LIKE ?
           OR description LIKE ?
    ");
    $stmt->execute([$like,$like]);
    $procedures = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // FAQ
    $stmt = $conn->prepare("
        SELECT question,answer
        FROM faqs
        WHERE question LIKE ?
    ");
    $stmt->execute([$like]);
    $faqs = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

require "../includes/header.php";
require "../includes/navbar.php";
?>

<main class="container py-5 search-page">

<h2 class="mb-2">Kết quả tìm kiếm</h2>

<p class="text-muted mb-5">
Từ khóa:
<strong><?= htmlspecialchars($q) ?></strong>
</p>

<!-- ================= Tin tức ================= -->

<h3 class="mb-3">
📰 Tin tức
</h3>

<?php if(count($news)>0): ?>

<?php foreach($news as $row): ?>

<div class="card shadow-sm border-0 mb-3">

<div class="card-body">

<h5><?= htmlspecialchars($row['title']) ?></h5>

<p class="text-muted">
<?= htmlspecialchars($row['summary']) ?>
</p>

<a class="btn btn-primary btn-sm"
href="news-detail.php?id=<?= $row['id'] ?>">
Xem chi tiết
</a>

</div>

</div>

<?php endforeach; ?>

<?php else: ?>

<div class="alert alert-warning">
Không tìm thấy tin tức.
</div>

<?php endif; ?>


<!-- ================= Thủ tục ================= -->

<h3 class="mt-5 mb-3">
📄 Thủ tục hành chính
</h3>

<?php if(count($procedures)>0): ?>

<?php foreach($procedures as $row): ?>

<div class="card shadow-sm border-0 mb-3">

<div class="card-body">

<h5><?= htmlspecialchars($row['title']) ?></h5>

<p class="text-muted">
<?= htmlspecialchars($row['description']) ?>
</p>

<a class="btn btn-primary btn-sm"
href="procedure-detail.php?id=<?= $row['id'] ?>">
Xem chi tiết
</a>

</div>

</div>

<?php endforeach; ?>

<?php else: ?>

<div class="alert alert-warning">
Không tìm thấy thủ tục hành chính.
</div>

<?php endif; ?>


<!-- ================= FAQ ================= -->

<?php if(count($faqs)>0): ?>

<h3 class="mt-5 mb-3">
❓ Câu hỏi thường gặp
</h3>

<?php foreach($faqs as $row): ?>
<div class="card shadow-sm border-0 mb-3">

<div class="card-body">

<h5><?= htmlspecialchars($row['question']) ?></h5>

<p>
<?= htmlspecialchars($row['answer']) ?>
</p>

</div>

</div>

<?php endforeach; ?>

<?php endif; ?>

</main>

<?php require "../includes/footer.php"; ?>
