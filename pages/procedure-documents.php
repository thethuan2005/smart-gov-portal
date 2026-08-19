<?php
// 1. Display errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. Include database connection
if (file_exists(__DIR__ . '/config/database.php')) {
    require_once __DIR__ . '/config/database.php';
} elseif (file_exists(__DIR__ . '/../config/database.php')) {
    require_once __DIR__ . '/../config/database.php';
} else {
    die("Error: Config file config/database.php not found.");
}

try {
    $db = new Database();
    $conn = $db->connect();
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}

$pageTitle = "Required Documents - Administrative Procedures";

// 3. Get Filter Inputs
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

// 4. CẤU HÌNH PHÂN TRANG (PAGINATION)
$limit = 5; // Số thủ tục hiển thị trên 1 trang
$page = isset($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// 5. Fetch Categories for Dropdown Filter
$categories = [];
try {
    $catSql = "SELECT id, name FROM procedure_categories WHERE status = 1 ORDER BY id ASC";
    $catStmt = $conn->prepare($catSql);
    $catStmt->execute();
    $categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $categories = [];
}

// 6. Build Query Conditions
$whereConditions = ["p.status = 1 AND p.required_documents IS NOT NULL AND p.required_documents != ''"];
$params = [];

// Filter by Keyword
if (!empty($keyword)) {
    $whereConditions[] = "(p.title LIKE :keyword OR p.required_documents LIKE :keyword)";
    $params[':keyword'] = '%' . $keyword . '%';
}

// Filter by Category
if ($categoryId > 0) {
    $whereConditions[] = "p.category_id = :category_id";
    $params[':category_id'] = $categoryId;
}

$whereSql = implode(" AND ", $whereConditions);

// 7. Đếm tổng số bản ghi phục vụ phân trang
$totalProcedures = 0;
$totalPages = 1;

try {
    $countSql = "SELECT COUNT(*) FROM procedures p WHERE $whereSql";
    $countStmt = $conn->prepare($countSql);
    $countStmt->execute($params);
    $totalProcedures = (int)$countStmt->fetchColumn();
    $totalPages = ceil($totalProcedures / $limit);
} catch (Exception $e) {
    $totalProcedures = 0;
}

// 8. Lấy danh sách thủ tục theo Trang (LIMIT & OFFSET)
$procedures = [];
try {
    $sql = "SELECT p.*, c.name AS category_name 
            FROM procedures p 
            LEFT JOIN procedure_categories c ON p.category_id = c.id 
            WHERE $whereSql 
            ORDER BY p.id ASC 
            LIMIT :limit OFFSET :offset";

    $stmt = $conn->prepare($sql);
    
    // Bind các tham số điều kiện
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    // Bind các tham số phân trang dưới dạng Integer
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();
    $procedures = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $procedures = [];
}

// Include Header & Navbar
if (file_exists(__DIR__ . '/includes/header.php')) {
    require_once __DIR__ . '/includes/header.php';
    require_once __DIR__ . '/includes/navbar.php';
} elseif (file_exists(__DIR__ . '/../includes/header.php')) {
    require_once __DIR__ . '/../includes/header.php';
    require_once __DIR__ . '/../includes/navbar.php';
}
?>

<style>
    body {
        background-color: #f4f6f9;
        color: #333;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
    }

    .doc-wrapper {
        max-width: 1000px;
        margin: 30px auto;
    }

    .doc-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 35px 40px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    }

    .doc-header-title {
        font-size: 1.35rem;
        font-weight: 700;
        color: #0f4c81;
        border-bottom: 2px solid #e9ecef;
        padding-bottom: 15px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Search & Filter Form Styling */
    .filter-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 25px;
    }

    .filter-form {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .filter-input {
        flex: 2;
        min-width: 200px;
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 0.95rem;
        outline: none;
    }

    .filter-select {
        flex: 1;
        min-width: 180px;
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 0.95rem;
        background-color: #ffffff;
        outline: none;
    }

    .btn-search {
        padding: 10px 20px;
        background-color: #0d6efd;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-search:hover {
        background-color: #0b5ed7;
    }

    .btn-reset {
        padding: 10px 15px;
        background-color: #6c757d;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
    }

    .btn-reset:hover {
        background-color: #5c636a;
    }

    /* Procedure Item Card Styling */
    .proc-item-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 20px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    }

    .proc-item-header {
        background: #f8fafc;
        padding: 15px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .proc-item-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .proc-category-tag {
        background-color: #dbeafe;
        color: #1e40af;
        font-size: 0.8rem;
        padding: 2px 8px;
        border-radius: 4px;
        font-weight: 600;
        margin-left: 8px;
    }

    .proc-item-badge {
        font-size: 0.85rem;
        padding: 4px 10px;
        border-radius: 4px;
        background-color: #e2e8f0;
        color: #475569;
        font-weight: 600;
    }

    .proc-item-body {
        padding: 20px;
    }

    .doc-list-table {
        width: 100%;
        border-collapse: collapse;
    }

    .doc-list-table th, .doc-list-table td {
        padding: 10px 14px;
        border: 1px solid #edf2f7;
        font-size: 0.95rem;
    }

    .doc-list-table th {
        background-color: #f1f5f9;
        color: #334155;
        font-weight: 700;
        text-align: left;
    }

    .tag-doc {
        display: inline-block;
        background: #e0f2fe;
        color: #0369a1;
        padding: 3px 8px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 0.88rem;
        margin-right: 5px;
        margin-bottom: 5px;
    }

    .btn-download-link {
        color: #0d6efd;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .btn-download-link:hover {
        text-decoration: underline;
    }

    /* CSS PHÂN TRANG BEAUTIFUL */
    .custom-pagination-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .custom-pagination-info {
        font-size: 0.9rem;
        color: #64748b;
    }

    .custom-pagination {
        display: flex;
        list-style: none;
        padding: 0;
        margin: 0;
        gap: 5px;
    }

    .custom-pagination .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        height: 38px;
        padding: 0 12px;
        font-size: 0.9rem;
        font-weight: 600;
        color: #334155;
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .custom-pagination .page-link:hover {
        background-color: #f1f5f9;
        color: #0d6efd;
        border-color: #94a3b8;
    }

    .custom-pagination .page-item.active .page-link {
        background-color: #0d6efd;
        color: #ffffff;
        border-color: #0d6efd;
    }

    .custom-pagination .page-item.disabled .page-link {
        color: #cbd5e1;
        background-color: #f8fafc;
        border-color: #e2e8f0;
        cursor: not-allowed;
    }
</style>

<div class="container doc-wrapper">
    <div class="doc-card">
        
        <div class="doc-header-title">
            📂 Tra Cứu Thành Phần Hồ Sơ Thủ Tục Hành Chính
        </div>

        <!-- SEARCH & CATEGORY FILTER FORM -->
        <div class="filter-box">
            <form method="GET" action="" class="filter-form">
                <input type="text" name="keyword" class="filter-input" placeholder="Nhập tên thủ tục hoặc giấy tờ..." value="<?= htmlspecialchars($keyword) ?>">
                
                <select name="category_id" class="filter-select">
                    <option value="0"> Tất cả lĩnh vực </option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $categoryId == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="btn-search"> Tìm kiếm</button>
                
                <?php if (!empty($keyword) || $categoryId > 0): ?>
                    <a href="procedure-documents.php" class="btn-reset">Xóa lọc</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- RESULTS LIST -->
        <?php if (!empty($procedures)): ?>
            <?php foreach ($procedures as $proc): ?>
                
                <div class="proc-item-box">
                    <div class="proc-item-header">
                        <h3 class="proc-item-title">
                            📌 <?= htmlspecialchars($proc['title']) ?>
                            <?php if (!empty($proc['category_name'])): ?>
                                <span class="proc-category-tag"><?= htmlspecialchars($proc['category_name']) ?></span>
                            <?php endif; ?>
                        </h3>
                        <div>
                            <span class="proc-item-badge">⏱️ <?= htmlspecialchars($proc['processing_time'] ?? 'N/A') ?></span>
                            <span class="proc-item-badge" style="background:#dcfce7; color:#15803d;">💰 <?= htmlspecialchars($proc['fee'] ?? 'Free') ?></span>
                        </div>
                    </div>

                    <div class="proc-item-body">
                        <table class="doc-list-table">
                            <thead>
                                <tr>
                                    <th style="width: 60%;">Giấy Tờ / Hồ Sơ Bắt Buộc</th>
                                    <th style="width: 20%;">Kết Quả Nhận Được</th>
                                    <th style="width: 20%; text-align: center;">Tải Mẫu Đơn</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <?php 
                                            // Split required documents separated by semicolon (;)
                                            $docsList = explode(';', $proc['required_documents']);
                                            foreach ($docsList as $docItem) {
                                                $docItem = trim($docItem);
                                                if (!empty($docItem)) {
                                                    echo '<span class="tag-doc">📄 ' . htmlspecialchars($docItem) . '</span> ';
                                                }
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <strong style="color: #2e7d32;">
                                            <?= htmlspecialchars($proc['result'] ?? 'Theo quy định') ?>
                                        </strong>
                                    </td>
                                    <td style="text-align: center;">
                                        <?php if (!empty($proc['document_file'])): ?>
                                            <a href="<?= htmlspecialchars($proc['document_file']) ?>" class="btn-download-link" download>
                                                📥 Tải mẫu
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted" style="font-size: 0.85rem;">Không có mẫu</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php endforeach; ?>

            <!-- THANH PHÂN TRANG (PAGINATION) -->
            <?php if ($totalPages > 1): ?>
                <div class="custom-pagination-container">
                    <div class="custom-pagination-info">
                        Hiển thị từ <b><?= $offset + 1; ?></b> đến <b><?= min($offset + $limit, $totalProcedures); ?></b> trên tổng số <b><?= $totalProcedures; ?></b> thủ tục
                    </div>
                    <nav>
                        <ul class="custom-pagination">
                            <!-- Nút Trang trước -->
                            <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?keyword=<?= urlencode($keyword); ?>&category_id=<?= $categoryId; ?>&page=<?= $page - 1; ?>">
                                    &laquo;
                                </a>
                            </li>

                            <!-- Các nút số trang -->
                            <?php
                            $range = 1;
                            for ($i = 1; $i <= $totalPages; $i++):
                                if ($i == 1 || $i == $totalPages || ($i >= $page - $range && $i <= $page + $range)):
                            ?>
                                    <li class="page-item <?= ($page == $i) ? 'active' : ''; ?>">
                                        <a class="page-link" href="?keyword=<?= urlencode($keyword); ?>&category_id=<?= $categoryId; ?>&page=<?= $i; ?>"><?= $i; ?></a>
                                    </li>
                            <?php 
                                elseif (($i == 2 && $page - $range > 2) || ($i == $totalPages - 1 && $page + $range < $totalPages - 1)): 
                            ?>
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                            <?php 
                                endif;
                            endfor; 
                            ?>

                            <!-- Nút Trang kế tiếp -->
                            <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?keyword=<?= urlencode($keyword); ?>&category_id=<?= $categoryId; ?>&page=<?= $page + 1; ?>">
                                    &raquo;
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="alert alert-info" style="padding: 15px; background: #e0f2fe; color: #0369a1; border-radius: 6px;">
                Chưa tìm thấy thủ tục nào phù hợp với yêu cầu tìm kiếm.
            </div>
        <?php endif; ?>

    </div>
</div>

<?php
if (file_exists(__DIR__ . '/includes/footer.php')) {
    require_once __DIR__ . '/includes/footer.php';
} elseif (file_exists(__DIR__ . '/../includes/footer.php')) {
    require_once __DIR__ . '/../includes/footer.php';
}
?>