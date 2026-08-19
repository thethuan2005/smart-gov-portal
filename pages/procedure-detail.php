<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Sửa đường dẫn kết nối CSDL
require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

// 2. Lấy ID thủ tục từ URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("
    SELECT p.*, c.category_name 
    FROM procedures p 
    LEFT JOIN categories c ON c.id = p.field_id 
    WHERE p.id = ? AND p.status = 1
");
$stmt->execute([$id]);
$procedure = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$procedure) {
    header("Location: procedures.php");
    exit;
}

$pageTitle = $procedure['title'];

// 3. Nhúng giao diện Header & Navbar
require_once "../includes/header.php";
require_once "../includes/navbar.php";
?>

<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/smart-gov-portal/pages/home.php">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="/smart-gov-portal/pages/procedure.php">Thủ tục hành chính</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($procedure['title']) ?></li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="badge bg-primary px-3 py-2">
                <?= htmlspecialchars($procedure['category_name'] ?? 'Hành chính') ?>
            </span>
            <span class="badge bg-success px-3 py-2">Đang áp dụng</span>
        </div>

        <h1 class="fw-bold mb-3"><?= htmlspecialchars($procedure['title']) ?></h1>
        <p class="text-muted lead"><?= htmlspecialchars($procedure['description'] ?? '') ?></p>

        <div class="row g-3 my-3 p-3 bg-light rounded-3">
            <div class="col-md-6">
                <strong><i class="bi bi-clock-history text-primary me-2"></i>Thời gian giải quyết:</strong>
                <div><?= htmlspecialchars($procedure['processing_time'] ?? 'Theo quy định') ?></div>
            </div>
            <div class="col-md-6">
                <strong><i class="bi bi-cash-stack text-success me-2"></i>Lệ phí:</strong>
                <div><?= htmlspecialchars($procedure['fee'] ?? 'Miễn phí') ?></div>
            </div>
        </div>

        <div class="mt-4">
            <h4 class="fw-bold border-bottom pb-2">Nội dung chi tiết & Quy trình thực hiện</h4>
            <div class="mt-3 procedure-content">
                <?= $procedure['content'] ?? '<p>Chưa có nội dung chi tiết.</p>' ?>
            </div>
        </div>

        <div class="mt-5 d-flex gap-3">
            <a href="/smart-gov-portal/pages/procedure.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
            </a>
            <a href="chatbot.php" class="btn btn-primary">
                <i class="bi bi-robot me-1"></i> Hỏi Trợ lý AI về thủ tục này
            </a>
        </div>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>