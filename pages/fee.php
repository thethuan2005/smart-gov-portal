<?php
// 1. Cấu hình kiểm tra lỗi và kết nối CSDL
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (file_exists(__DIR__ . '/config/database.php')) {
    require_once __DIR__ . '/config/database.php';
} elseif (file_exists(__DIR__ . '/../config/database.php')) {
    require_once __DIR__ . '/../config/database.php';
} else {
    die("Lỗi: Không tìm thấy file config/database.php");
}

try {
    $db = new Database();
    $conn = $db->connect();
} catch (Exception $e) {
    die("Lỗi kết nối CSDL: " . $e->getMessage());
}

$pageTitle = "Lệ phí thủ tục hành chính - Xã Mỹ Hương";

// 2. Xử lý tham số Lọc & Phân trang
$keyword   = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$catId     = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
$feeType   = isset($_GET['fee_type']) ? trim($_GET['fee_type']) : 'all';

// Kiểm tra xem người dùng có đang áp dụng bộ lọc nào không
$isFiltering = (!empty($keyword) || $catId > 0 || $feeType !== 'all');

$limit = 8; // Số lượng thủ tục trên 1 trang
$page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// 3. Lấy danh sách Lĩnh vực làm Dropdown Lọc
$categories = [];
try {
    $catStmt = $conn->query("SELECT id, name FROM procedure_categories WHERE status = 1 ORDER BY id ASC");
    $categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) { $categories = []; }

// 4. Lập câu truy vấn SQL tìm kiếm & lọc
$whereClauses = ["p.status = 1"];
$params = [];

if (!empty($keyword)) {
    $whereClauses[] = "(p.title LIKE :kw OR p.description LIKE :kw)";
    $params[':kw'] = '%' . $keyword . '%';
}
if ($catId > 0) {
    $whereClauses[] = "p.category_id = :cat_id";
    $params[':cat_id'] = $catId;
}
if ($feeType === 'free') {
    $whereClauses[] = "(p.fee LIKE '%Miễn phí%' OR p.fee = '0' OR p.fee IS NULL)";
} elseif ($feeType === 'paid') {
    $whereClauses[] = "(p.fee NOT LIKE '%Miễn phí%' AND p.fee != '0' AND p.fee IS NOT NULL)";
}

$whereSql = " WHERE " . implode(" AND ", $whereClauses);

// Tính tổng số bản ghi & Số trang
$countSql = "SELECT COUNT(*) FROM procedures p" . $whereSql;
$countStmt = $conn->prepare($countSql);
$countStmt->execute($params);
$totalRows = $countStmt->fetchColumn();
$totalPages = ceil($totalRows / $limit);

// Lấy danh sách cho trang hiện tại
$sql = "SELECT p.*, c.name AS category_name 
        FROM procedures p 
        LEFT JOIN procedure_categories c ON p.category_id = c.id 
        {$whereSql} 
        ORDER BY p.id ASC 
        LIMIT :limit OFFSET :offset";

$stmt = $conn->prepare($sql);
foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$procedures = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Nhúng Header
if (file_exists(__DIR__ . '/includes/header.php')) {
    require_once __DIR__ . '/includes/header.php';
    require_once __DIR__ . '/includes/navbar.php';
}
require_once "../includes/header.php";
require_once "../includes/navbar.php";
?>

<!-- ĐỊNH KIỂU GIAO DIỆN CHUẨN XÃ MỸ HƯƠNG -->
<style>
    body { background-color: #f8fafc; color: #1e293b; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; }
    
    .fee-wrapper { max-width: 1000px; margin: 30px auto; padding: 0 15px; }
    .fee-card { background: #ffffff; border-radius: 12px; padding: 30px 35px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }

    /* Thanh lọc tìm kiếm */
    .filter-box { background: #f1f5f9; border-radius: 10px; padding: 15px; margin-bottom: 25px; }
    .filter-form { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
    .filter-input, .filter-select {
        padding: 9px 14px; border: 1px solid #cbd5e1; border-radius: 6px;
        font-size: 0.9rem; outline: none; background: #fff;
    }
    .filter-input { flex: 2; min-width: 200px; }
    .filter-select { flex: 1; min-width: 160px; }
    
    /* Nút bấm */
    .btn-submit {
        padding: 9px 20px; background: #2563eb; color: #fff; border: none;
        border-radius: 6px; font-weight: 600; cursor: pointer; transition: 0.2s;
        text-decoration: none; display: inline-flex; align-items: center; justify-content: center;
    }
    .btn-submit:hover { background: #1d4ed8; }
    
    .btn-reset {
        padding: 9px 16px; background: #e2e8f0; color: #475569; border: 1px solid #cbd5e1;
        border-radius: 6px; font-weight: 600; cursor: pointer; transition: 0.2s;
        text-decoration: none; display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.9rem;
    }
    .btn-reset:hover { background: #cbd5e1; color: #0f172a; }

    /* Bảng Lệ Phí */
    .fee-table-container { border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; background: #fff; }
    .fee-table { width: 100%; border-collapse: collapse; }
    .fee-table th { background: #fafafa; border-bottom: 1px solid #e2e8f0; padding: 12px 15px; font-size: 0.85rem; color: #64748b; font-weight: 700; text-transform: uppercase; }
    .fee-table td { padding: 16px 15px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .fee-table tr:hover { background-color: #f8fafc; }

    /* Cột dữ liệu */
    .col-stt { width: 45px; text-align: center; font-weight: 700; color: #475569; }
    .proc-title { font-size: 0.98rem; font-weight: 700; color: #0f172a; margin-bottom: 3px; }
    .proc-sub { font-size: 0.83rem; color: #64748b; margin: 0; }

    /* Badge kiểu Mỹ Hương */
    .badge-category {
        display: inline-block; background-color: #2563eb; color: #ffffff;
        font-size: 0.78rem; font-weight: 600; padding: 4px 12px; border-radius: 15px; text-align: center; white-space: nowrap;
    }
    .badge-free {
        display: inline-block; background-color: #dcfce7; color: #166534;
        font-size: 0.85rem; font-weight: 700; padding: 6px 16px; border-radius: 18px; text-align: center; white-space: nowrap;
    }
    .badge-paid {
        display: inline-block; background-color: #fef3c7; color: #92400e;
        font-size: 0.85rem; font-weight: 700; padding: 6px 16px; border-radius: 18px; text-align: center; white-space: nowrap;
    }

    /* Mở rộng chi tiết khi click */
    .detail-row { display: none; background: #f8fafc; }
    .detail-content { padding: 15px 20px; font-size: 0.88rem; border-left: 3px solid #2563eb; }
    .detail-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px; margin-top: 8px; color: #334155; }

    /* Phân trang */
    .pagination-bar { display: flex; justify-content: space-between; align-items: center; margin-top: 25px; flex-wrap: wrap; gap: 12px; }
    .page-info { font-size: 0.88rem; color: #64748b; }
    .pagination-list { display: flex; list-style: none; padding: 0; margin: 0; gap: 4px; }
    .pagination-list a, .pagination-list span {
        padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px;
        color: #334155; text-decoration: none; font-size: 0.85rem; font-weight: 600;
    }
    .pagination-list li.active span { background: #2563eb; color: #fff; border-color: #2563eb; }
</style>

<div class="fee-wrapper">
    <div class="fee-card">
        
        <!-- TIÊU ĐỀ TRANG -->
        <div style="border-bottom: 2px solid #f1f5f9; padding-bottom: 15px; margin-bottom: 20px;">
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #0f4c81; margin: 0;">
                Lệ Phí Thủ Tục Hành Chính - Xã Mỹ Hương
            </h2>
        </div>

        <!-- BỘ LỌC TÌM KIẾM -->
        <div class="filter-box">
            <form method="GET" action="" class="filter-form">
                <input type="text" name="keyword" class="filter-input" placeholder="Nhập tên thủ tục..." value="<?= htmlspecialchars($keyword) ?>">
                
                <select name="category_id" class="filter-select">
                    <option value="0">Tất cả lĩnh vực</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $catId == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="fee_type" class="filter-select">
                    <option value="all" <?= $feeType === 'all' ? 'selected' : '' ?>>Tất cả mức phí</option>
                    <option value="free" <?= $feeType === 'free' ? 'selected' : '' ?>>Miễn phí</option>
                    <option value="paid" <?= $feeType === 'paid' ? 'selected' : '' ?>>Có thu phí</option>
                </select>

                <button type="submit" class="btn-submit">Tìm</button>
                
                <!-- NÚT XÓA LỌC -->
                <?php if ($isFiltering): ?>
                    <a href="fee.php" class="btn-reset" title="Bỏ lọc và xem tất cả">Xóa lọc</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- BẢNG LỆ PHÍ -->
        <div class="fee-table-container">
            <table class="fee-table">
                <thead>
                    <tr>
                        <th class="col-stt">STT</th>
                        <th style="text-align: left;">Thủ tục hành chính</th>
                        <th style="text-align: center;">Lĩnh vực</th>
                        <th style="text-align: right; padding-right: 25px;">Lệ phí</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($procedures)): ?>
                        <?php foreach ($procedures as $idx => $item): 
                            $isFree = (empty($item['fee']) || mb_strpos(mb_strtolower($item['fee']), 'miễn phí') !== false || $item['fee'] == '0');
                            $feeText = !empty($item['fee']) ? $item['fee'] : 'Miễn phí';
                            $rowDetailId = "row-detail-" . $item['id'];
                        ?>
                            <!-- Dòng thủ tục chính -->
                            <tr style="cursor: pointer;" onclick="toggleRow('<?= $rowDetailId ?>')">
                                <td class="col-stt"><?= $offset + $idx + 1 ?></td>
                                <td>
                                    <div class="proc-title"><?= htmlspecialchars($item['title']) ?></div>
                                    <p class="proc-sub"><?= htmlspecialchars($item['description'] ?? $item['title']) ?></p>
                                </td>
                                <td style="text-align: center;">
                                    <span class="badge-category">
                                        <?= htmlspecialchars($item['category_name'] ?? 'Hộ tịch - Tư pháp') ?>
                                    </span>
                                </td>
                                <td style="text-align: right; padding-right: 20px;">
                                    <span class="<?= $isFree ? 'badge-free' : 'badge-paid' ?>">
                                        <?= htmlspecialchars($feeText) ?>
                                    </span>
                                </td>
                            </tr>

                            <!-- Dòng mở rộng chi tiết khi click -->
                            <tr id="<?= $rowDetailId ?>" class="detail-row">
                                <td colspan="4">
                                    <div class="detail-content">
                                        <strong>Thông tin triển khai thủ tục:</strong>
                                        <div class="detail-grid">
                                            <div><strong>Thời gian:</strong> <?= htmlspecialchars($item['processing_time'] ?? 'Trong ngày') ?></div>
                                            <div><strong>Hồ sơ cần có:</strong> <?= htmlspecialchars($item['required_documents'] ?? 'Theo quy định') ?></div>
                                            <div><strong>Kết quả trả:</strong> <?= htmlspecialchars($item['result'] ?? 'Văn bản/Giấy chứng nhận') ?></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 30px; color: #64748b;">
                                Không tìm thấy thủ tục nào phù hợp.<br>
                                <a href="le-phi.php" style="color: #2563eb; text-decoration: underline; margin-top: 8px; display: inline-block;">Bấm vào đây để xóa bộ lọc</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- KHU VỰC PHÂN TRANG -->
        <?php if ($totalPages > 1): ?>
            <?php
                $queryParams = $_GET;
                unset($queryParams['page']);
                $queryString = http_build_query($queryParams);
                $baseUrl = '?' . ($queryString ? $queryString . '&' : '');
            ?>
            <div class="pagination-bar">
                <div class="page-info">
                    Hiển thị <strong><?= $offset + 1 ?></strong> - <strong><?= min($offset + $limit, $totalRows) ?></strong> / <strong><?= $totalRows ?></strong> thủ tục
                </div>
                <ul class="pagination-list">
                    <?php if ($page > 1): ?>
                        <li><a href="<?= $baseUrl . 'page=' . ($page - 1) ?>">❮</a></li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php if ($i == $page): ?>
                            <li class="active"><span><?= $i ?></span></li>
                        <?php else: ?>
                            <li><a href="<?= $baseUrl . 'page=' . $i ?>"><?= $i ?></a></li>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <li><a href="<?= $baseUrl . 'page=' . ($page + 1) ?>">❯</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        <?php endif; ?>

    </div>
</div>
<?php require_once "../includes/footer.php"; ?>
<script>
    function toggleRow(elementId) {
        var el = document.getElementById(elementId);
        if (el.style.display === "table-row") {
            el.style.display = "none";
        } else {
            // Ẩn các chi tiết khác trước khi mở cái mới
            document.querySelectorAll('.detail-row').forEach(function(row) {
                row.style.display = 'none';
            });
            el.style.display = "table-row";
        }
    }
</script>
