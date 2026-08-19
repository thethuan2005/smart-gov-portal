<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/../config/database.php";

$db = new Database();
$conn = $db->connect();

/* 1. LẤY DANH MỤC & THÔNG TIN LỌC */
$categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
$keyword    = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

try {
    $stmtCat = $conn->query("SELECT id, name AS category_name FROM procedure_categories ORDER BY name ASC");
} catch (Exception $e) {
    $stmtCat = $conn->query("SELECT id, category_name FROM categories WHERE status = 1 ORDER BY category_name ASC");
}
$categories = $stmtCat->fetchAll(PDO::FETCH_ASSOC);

/* 2. CẤU HÌNH PHÂN TRANG (PAGINATION) */
$limit = 5; // Số lượng thủ tục trên mỗi trang
$page  = isset($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Điều kiện lọc
$whereConditions = ["p.status = 1"];
$paramsProc = [];

if ($categoryId > 0) { 
    $whereConditions[] = "p.category_id = ?"; 
    $paramsProc[] = $categoryId; 
}

if (!empty($keyword)) { 
    $whereConditions[] = "(p.title LIKE ? OR p.description LIKE ?)"; 
    $paramsProc[] = "%$keyword%"; 
    $paramsProc[] = "%$keyword%"; 
}

$whereSql = implode(" AND ", $whereConditions);

// Đếm tổng số bản ghi
$sqlCount = "SELECT COUNT(*) FROM procedures p WHERE $whereSql";
$stmtCount = $conn->prepare($sqlCount);
$stmtCount->execute($paramsProc);
$totalProcedures = (int)$stmtCount->fetchColumn();
$totalPages = ceil($totalProcedures / $limit);

// Lấy danh sách thủ tục theo trang
$sqlProc = "SELECT p.*, c.name AS category_name 
            FROM procedures p 
            LEFT JOIN procedure_categories c ON p.category_id = c.id 
            WHERE $whereSql 
            ORDER BY p.id DESC 
            LIMIT $limit OFFSET $offset";

$stmtProc = $conn->prepare($sqlProc);
$stmtProc->execute($paramsProc);
$procedures = $stmtProc->fetchAll(PDO::FETCH_ASSOC);

/* 3. LẤY FILE PHÂN LOẠI CHUẨN */
$ruleDocuments = [];
$formDocuments = [];

try {
    $stmtRules = $conn->prepare("SELECT * FROM documents WHERE document_type = 'document' AND status = 1 ORDER BY id DESC LIMIT 5");
    $stmtRules->execute();
    $ruleDocuments = $stmtRules->fetchAll(PDO::FETCH_ASSOC);

    $stmtForms = $conn->prepare("SELECT * FROM documents WHERE document_type = 'form' AND status = 1 ORDER BY id DESC LIMIT 5");
    $stmtForms->execute();
    $formDocuments = $stmtForms->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </br>
        </br>
            </br>
                </br>
    <title>Giới thiệu thủ tục hành chính - Xã Mỹ Hương</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { 
            background-color: #f4f6f9; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        
        /* BANNER HEADER: Tăng padding-bottom để đệm không gian cho khối nội dung */
        .hero-header { 
            background: linear-gradient(135deg, #0d6efd 0%, #0052cc 100%); 
            color: #ffffff; 
            padding: 50px 0 90px 0; 
        }
        .hero-badge { 
            background-color: #ffc107; 
            color: #000; 
            font-weight: 600; 
            font-size: 0.8rem; 
            border-radius: 20px; 
            padding: 4px 12px; 
        }
        .card-custom { 
            border: none; 
            border-radius: 12px; 
            box-shadow: 0 2px 12px rgba(0,0,0,0.04); 
        }
        .accordion-button:not(.collapsed) { 
            background-color: #e7f1ff; 
            color: #0c63e4; 
        }

        /* CUSTOM PAGINATION STYLE */
        .custom-pagination .page-link {
            border: none;
            margin: 0 3px;
            color: #495057;
            font-weight: 600;
            border-radius: 50px !important;
            padding: 8px 16px;
            transition: all 0.2s ease-in-out;
            background-color: #ffffff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        }
        .custom-pagination .page-link:hover {
            background-color: #0d6efd;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.25);
        }
        .custom-pagination .page-item.active .page-link {
            background-color: #0d6efd;
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
        }
        .custom-pagination .page-item.disabled .page-link {
            background-color: #e9ecef;
            color: #adb5bd;
            box-shadow: none;
            transform: none;
        }
    </style>
</head>

<body>

<!-- HEADER NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top py-3">
    <div class="container">
        <a class="navbar-title fw-bold text-primary fs-4 text-decoration-none" href="../index.php">XÃ MỸ HƯƠNG</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto font-weight-bold">
                <li class="nav-item"><a class="nav-link text-uppercase fw-semibold px-3" href="../index.php">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link text-uppercase fw-semibold px-3" href="about.php">Giới thiệu</a></li>
                <li class="nav-item"><a class="nav-link text-uppercase fw-semibold px-3" href="news.php">Tin tức</a></li>
                <li class="nav-item"><a class="nav-link text-uppercase fw-semibold px-3 active text-primary" href="overview.php">Thủ tục</a></li>
                <li class="nav-item"><a class="nav-link text-uppercase fw-semibold px-3" href="contact.php">Liên hệ</a></li>
            </ul>
            <div class="d-flex gap-2">
                <a href="../admin/login.php" class="btn btn-outline-primary rounded-pill px-4">Đăng nhập</a>
                <a href="ai-chat.php" class="btn btn-primary rounded-pill px-3"><i class="bi bi-robot me-1"></i> AI</a>
            </div>
        </div>
    </div>
</nav>

<!-- HERO BANNER -->
<section class="hero-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="hero-badge mb-3 d-inline-block">Dịch vụ công trực tuyến</span>
                <h1 class="fw-bold mb-3">Giới thiệu thủ tục hành chính</h1>
                <p class="fs-6 opacity-90 mb-0">Tra cứu thông tin, hồ sơ, quy trình thực hiện, thời gian giải quyết và tài liệu đính kèm từng lĩnh vực.</p>
            </div>
            <div class="col-lg-4 text-end d-none d-lg-block">
                <i class="bi bi-folder2-open display-1 opacity-50"></i>
            </div>
        </div>
    </div>
</section>

<!-- MAIN CONTENT (Margin âm vừa phải -40px giúp nổi khung nhưng không che chữ) -->
<div class="container mb-5" style="margin-top: -40px;">
    <div class="row">
        
        <!-- CỘT TRA CỨU THỦ TỤC -->
        <div class="col-lg-8 mb-4">
            <div class="card card-custom p-3 mb-4 bg-white">
                <form method="GET" action="" class="row g-2">
                    <div class="col-md-5">
                        <select name="category_id" class="form-select border-light-subtle bg-light">
                            <option value="0">Tất cả lĩnh vực</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id']; ?>" <?= $categoryId == $cat['id'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($cat['category_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="keyword" class="form-control border-light-subtle bg-light" placeholder="Nhập tên thủ tục..." value="<?= htmlspecialchars($keyword); ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>

            <?php if (!empty($procedures)): ?>
                <div class="accordion" id="procedureAccordion">
                    <?php foreach ($procedures as $index => $proc): ?>
                        <div class="accordion-item card-custom mb-3 overflow-hidden">
                            <h2 class="accordion-header" id="heading<?= $proc['id']; ?>">
                                <button class="accordion-button <?= $index !== 0 ? 'collapsed' : ''; ?> fw-bold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $proc['id']; ?>">
                                    <i class="bi bi-file-earmark-text text-primary me-2 fs-5"></i>
                                    <div class="w-100 d-flex justify-content-between align-items-center me-3">
                                        <span><?= htmlspecialchars($proc['title'] ?? ''); ?></span>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1 small">
                                            <?= htmlspecialchars($proc['processing_time'] ?? '01 ngày làm việc'); ?>
                                        </span>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapse<?= $proc['id']; ?>" class="accordion-collapse collapse <?= $index === 0 ? 'show' : ''; ?>" data-bs-parent="#procedureAccordion">
                                <div class="accordion-body bg-white p-4">
                                    <div class="mb-3">
                                        <h6 class="fw-bold text-primary"><i class="bi bi-info-circle me-1"></i> Giới thiệu thủ tục</h6>
                                        <div class="p-3 bg-light rounded text-secondary border">
                                            <?= nl2br(htmlspecialchars($proc['description'] ?? 'Chưa có thông tin giới thiệu.')); ?>
                                        </div>
                                    </div>
                                    <?php if (!empty($proc['required_documents'])): ?>
                                        <div class="mb-3">
                                            <h6 class="fw-bold text-primary"><i class="bi bi-journal-check me-1"></i> Giấy tờ cần chuẩn bị</h6>
                                            <div class="p-3 bg-light rounded text-secondary border">
                                                <?= nl2br(htmlspecialchars($proc['required_documents'])); ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- THANH PHÂN TRANG HIỆN ĐẠI -->
                <?php if ($totalPages > 1): ?>
                    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between mt-4 bg-white p-3 rounded-4 shadow-sm">
                        <div class="text-muted small mb-2 mb-md-0">
                            Hiển thị <b><?= $offset + 1; ?></b> - <b><?= min($offset + $limit, $totalProcedures); ?></b> trên tổng số <b><?= $totalProcedures; ?></b> thủ tục
                        </div>
                        <nav aria-label="Page navigation">
                            <ul class="pagination custom-pagination mb-0">
                                <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?category_id=<?= $categoryId; ?>&keyword=<?= urlencode($keyword); ?>&page=<?= $page - 1; ?>" aria-label="Previous">
                                        <i class="bi bi-chevron-left"></i>
                                    </a>
                                </li>

                                <?php
                                $range = 1;
                                for ($i = 1; $i <= $totalPages; $i++):
                                    if ($i == 1 || $i == $totalPages || ($i >= $page - $range && $i <= $page + $range)):
                                ?>
                                        <li class="page-item <?= ($page == $i) ? 'active' : ''; ?>">
                                            <a class="page-link" href="?category_id=<?= $categoryId; ?>&keyword=<?= urlencode($keyword); ?>&page=<?= $i; ?>"><?= $i; ?></a>
                                        </li>
                                <?php 
                                    elseif (($i == 2 && $page - $range > 2) || ($i == $totalPages - 1 && $page + $range < $totalPages - 1)): 
                                ?>
                                        <li class="page-item disabled"><span class="page-link border-0 bg-transparent">...</span></li>
                                <?php 
                                    endif;
                                endfor; 
                                ?>

                                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?category_id=<?= $categoryId; ?>&keyword=<?= urlencode($keyword); ?>&page=<?= $page + 1; ?>" aria-label="Next">
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="card card-custom p-5 text-center bg-white text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                    Không tìm thấy thủ tục hành chính nào phù hợp.
                </div>
            <?php endif; ?>
        </div>

        <!-- CỘT BÊN PHẢI: KHỐI TÀI LIỆU -->
        <div class="col-lg-4">
            
            <!-- VĂN BẢN QUY ĐỊNH -->
            <div class="card card-custom mb-4 bg-white">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-0">
                    <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-file-earmark-text me-2"></i>VĂN BẢN QUY ĐỊNH</h6>
                    <span class="badge bg-primary-subtle text-primary fw-normal">MỚI NHẤT</span>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($ruleDocuments)): ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($ruleDocuments as $doc): ?>
                                <li class="list-group-item p-3 d-flex align-items-center justify-content-between border-bottom-0">
                                    <div class="d-flex align-items-center overflow-hidden me-2">
                                        <i class="bi bi-file-earmark-pdf text-danger fs-4 me-2"></i>
                                        <span class="text-truncate small fw-semibold" title="<?= htmlspecialchars($doc['title'] ?? basename($doc['file_path'])); ?>">
                                            <?= htmlspecialchars($doc['title'] ?? basename($doc['file_path'])); ?>
                                        </span>
                                    </div>
                                    <a href="../<?= htmlspecialchars($doc['file_path']); ?>" download class="btn btn-sm btn-light text-primary border flex-shrink-0">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="p-4 text-center text-muted small">Chưa có văn bản đính kèm nào.</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- BIỂU MẪU THỦ TỤC -->
            <div class="card card-custom bg-white">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-0">
                    <h6 class="fw-bold mb-0 text-success"><i class="bi bi-file-earmark-word me-2"></i>BIỂU MẪU THỦ TỤC</h6>
                    <span class="badge bg-success-subtle text-success fw-normal">MỚI NHẤT</span>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($formDocuments)): ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($formDocuments as $doc): ?>
                                <li class="list-group-item p-3 d-flex align-items-center justify-content-between border-bottom-0">
                                    <div class="d-flex align-items-center overflow-hidden me-2">
                                        <i class="bi bi-file-earmark-word text-primary fs-4 me-2"></i>
                                        <span class="text-truncate small fw-semibold" title="<?= htmlspecialchars($doc['title'] ?? basename($doc['file_path'])); ?>">
                                            <?= htmlspecialchars($doc['title'] ?? basename($doc['file_path'])); ?>
                                        </span>
                                    </div>
                                    <a href="../<?= htmlspecialchars($doc['file_path']); ?>" download class="btn btn-sm btn-light text-success border flex-shrink-0">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="p-4 text-center text-muted small">Chưa có biểu mẫu tải về nào.</div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

    </div>
</div>
<?php require_once "../includes/footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>