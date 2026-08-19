<?php
// 1. Hiển thị thông báo lỗi để phục vụ việc kiểm tra và lập trình (Debug)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. Nhúng file kết nối cơ sở dữ liệu
if (file_exists(__DIR__ . '/config/database.php')) {
    require_once __DIR__ . '/config/database.php';
} elseif (file_exists(__DIR__ . '/../config/database.php')) {
    require_once __DIR__ . '/../config/database.php';
} else {
    die("Lỗi: Không tìm thấy file cấu hình config/database.php");
}

try {
    $db = new Database();
    $conn = $db->connect();
} catch (Exception $e) {
    die("Lỗi kết nối CSDL: " . $e->getMessage());
}

$pageTitle = "Thời Gian & Cơ Quan Giải Quyết - Thủ Tục Hành Chính";

// 3. Lấy dữ liệu lọc từ Form (Phương thức GET)
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

// Cấu hình Phân trang
$limit = 5; // Số thủ tục hiển thị trên mỗi trang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// 4. Lấy danh sách Lĩnh vực/Chuyên mục từ bảng procedure_categories làm dữ liệu cho Dropdown
$categories = [];
try {
    $catSql = "SELECT id, name FROM procedure_categories WHERE status = 1 ORDER BY id ASC";
    $catStmt = $conn->prepare($catSql);
    $catStmt->execute();
    $categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $categories = [];
}

// 5. Truy vấn dữ liệu thủ tục theo điều kiện tìm kiếm, lọc và phân trang
$procedures = [];
$totalRows = 0;
$totalPages = 1;

try {
    // Xây dựng điều kiện WHERE dùng chung
    $whereSql = " WHERE p.status = 1";
    $params = [];

    // Điều kiện 1: Tìm theo từ khóa
    if (!empty($keyword)) {
        $whereSql .= " AND (p.title LIKE :keyword OR p.process LIKE :keyword)";
        $params[':keyword'] = '%' . $keyword . '%';
    }

    // Điều kiện 2: Lọc theo Lĩnh vực
    if ($categoryId > 0) {
        $whereSql .= " AND p.category_id = :category_id";
        $params[':category_id'] = $categoryId;
    }

    // Đếm tổng số bản ghi để tính số trang
    $countSql = "SELECT COUNT(*) FROM procedures p" . $whereSql;
    $countStmt = $conn->prepare($countSql);
    $countStmt->execute($params);
    $totalRows = $countStmt->fetchColumn();
    $totalPages = ceil($totalRows / $limit);

    // Truy vấn dữ liệu cho trang hiện tại
    $sql = "SELECT p.*, c.name AS category_name 
            FROM procedures p 
            LEFT JOIN procedure_categories c ON p.category_id = c.id " 
            . $whereSql . " 
            ORDER BY p.id ASC 
            LIMIT :limit OFFSET :offset";

    $stmt = $conn->prepare($sql);
    
    // Bind các tham số điều kiện
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    
    $stmt->execute();
    $procedures = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $procedures = [];
}

// Nhúng file Header và Navbar chung của hệ thống
if (file_exists(__DIR__ . '/includes/header.php')) {
    require_once __DIR__ . '/includes/header.php';
    require_once __DIR__ . '/includes/navbar.php';
} elseif (file_exists(__DIR__ . '/../includes/header.php')) {
    require_once __DIR__ . '/../includes/header.php';
    require_once __DIR__ . '/../includes/navbar.php';
}
?>

<!-- Định kiểu giao diện CSS -->
<style>
    body {
        background-color: #f4f6f9;
        color: #333;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
    }

    .proc-wrapper {
        max-width: 1000px;
        margin: 30px auto;
    }

    .proc-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 35px 40px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    }

    .proc-header-title {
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

    /* Giao diện khung tìm kiếm & bộ lọc */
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

    /* Giao diện khung hiển thị thủ tục */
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

    .proc-time-badge {
        font-size: 0.85rem;
        padding: 5px 12px;
        border-radius: 20px;
        background-color: #fff7ed;
        color: #c2410c;
        border: 1px solid #ffedd5;
        font-weight: 700;
    }

    .proc-item-body {
        padding: 20px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 15px;
    }

    @media (max-width: 600px) {
        .info-grid { grid-template-columns: 1fr; }
    }

    .info-box-item {
        background: #f8fafc;
        padding: 12px 15px;
        border-radius: 6px;
        border-left: 3px solid #0d6efd;
    }

    .info-box-item label {
        display: block;
        font-size: 0.8rem;
        color: #64748b;
        text-transform: uppercase;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .info-box-item div {
        font-size: 0.95rem;
        color: #0f172a;
        font-weight: 600;
    }

    /* Giao diện quy trình các bước */
    .process-flow {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
        background: #fafafa;
        padding: 12px;
        border-radius: 6px;
        border: 1px dashed #cbd5e1;
    }

    .step-item {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #334155;
    }

    .step-arrow {
        color: #94a3b8;
        font-weight: bold;
    }

    /* Giao diện Phân trang (Pagination) */
    .pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
        flex-wrap: wrap;
        gap: 15px;
    }

    .pagination-info {
        font-size: 0.9rem;
        color: #64748b;
    }

    .pagination {
        display: flex;
        list-style: none;
        padding: 0;
        margin: 0;
        gap: 5px;
    }

    .pagination li a, .pagination li span {
        display: inline-block;
        padding: 8px 14px;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        color: #334155;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 600;
        transition: all 0.2s;
    }

    .pagination li a:hover {
        background-color: #f1f5f9;
        border-color: #94a3b8;
    }

    .pagination li.active span {
        background-color: #0d6efd;
        color: #ffffff;
        border-color: #0d6efd;
    }

    .pagination li.disabled span {
        color: #cbd5e1;
        border-color: #e2e8f0;
        cursor: not-allowed;
    }
</style>

<div class="container proc-wrapper">
    <div class="proc-card">
        
        <!-- Tiêu đề trang -->
        <div class="proc-header-title">
              Thời Gian & Quy Trình Giải Quyết Thủ Tục
        </div>

        <!-- FORM TÌM KIẾM & BỘ LỌC THEO LĨNH VỰC -->
        <div class="filter-box">
            <form method="GET" action="" class="filter-form">
                <input type="text" name="keyword" class="filter-input" placeholder="Nhập tên thủ tục hoặc quy trình..." value="<?= htmlspecialchars($keyword) ?>">
                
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
                    <a href="processing-time.php" class="btn-reset"> Xóa lọc</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- HIỂN THỊ DANH SÁCH THỦ TỤC -->
        <?php if (!empty($procedures)): ?>
            <?php foreach ($procedures as $proc): ?>
                
                <div class="proc-item-box">
                    <!-- Đầu thẻ thủ tục: Tên thủ tục + Lĩnh vực + Thời gian -->
                    <div class="proc-item-header">
                        <h3 class="proc-item-title">
                             <?= htmlspecialchars($proc['title']) ?>
                            <?php if (!empty($proc['category_name'])): ?>
                                <span class="proc-category-tag"><?= htmlspecialchars($proc['category_name']) ?></span>
                            <?php endif; ?>
                        </h3>
                        <div>
                            <span class="proc-time-badge"> Thời gian: <?= htmlspecialchars($proc['processing_time'] ?? 'N/A') ?></span>
                        </div>
                    </div>

                    <!-- Thân thẻ thủ tục: Cơ quan giải quyết + Lệ phí + Sơ đồ quy trình -->
                    <div class="proc-item-body">
                        <div class="info-grid">
                            <div class="info-box-item">
                                <label>Cơ quan thực hiện</label>
                                <div> UBND Cấp Xã / Bộ phận Một cửa</div>
                            </div>
                            <div class="info-box-item" style="border-left-color: #10b981;">
                                <label>Lệ phí thực hiện</label>
                                <div> <?= htmlspecialchars($proc['fee'] ?? 'Miễn phí') ?></div>
                            </div>
                        </div>

                        <!-- Hiển thị sơ đồ các bước thực hiện -->
                        <div>
                            <label style="font-size: 0.85rem; font-weight: 700; color: #475569;"> Quy trình thực hiện:</label>
                            <div class="process-flow">
                                <?php 
                                    // Tách chuỗi quy trình dạng "Bước 1 -> Bước 2" thành danh sách các bước
                                    $processText = $proc['process'] ?? 'Tiếp nhận → Thẩm định → Trả kết quả';
                                    $steps = preg_split('/(->|→)/u', $processText);
                                    
                                    foreach ($steps as $index => $step):
                                        $step = trim($step);
                                        if (empty($step)) continue;
                                ?>
                                    <?php if ($index > 0): ?>
                                        <span class="step-arrow">➔</span>
                                    <?php endif; ?>
                                    <span class="step-item"><?= htmlspecialchars($step) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endforeach; ?>

            <!-- KHU VỰC PHÂN TRANG -->
            <?php if ($totalPages > 1): ?>
                <?php
                    // Tạo tham số đường dẫn giữ lại từ khóa và bộ lọc khi chuyển trang
                    $queryParams = $_GET;
                    unset($queryParams['page']);
                    $queryString = http_build_query($queryParams);
                    $baseUrl = 'processing-time.php?' . ($queryString ? $queryString . '&' : '');
                ?>
                <div class="pagination-wrapper">
                    <div class="pagination-info">
                        Hiển thị <strong><?= $offset + 1 ?></strong> - <strong><?= min($offset + $limit, $totalRows) ?></strong> trên tổng số <strong><?= $totalRows ?></strong> thủ tục
                    </div>
                    <ul class="pagination">
                        <!-- Nút Trang trước -->
                        <?php if ($page > 1): ?>
                            <li><a href="<?= $baseUrl . 'page=' . ($page - 1) ?>">❮ Trước</a></li>
                        <?php else: ?>
                            <li class="disabled"><span>❮ Trước</span></li>
                        <?php endif; ?>

                        <!-- Các con số trang -->
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php if ($i == $page): ?>
                                <li class="active"><span><?= $i ?></span></li>
                            <?php else: ?>
                                <li><a href="<?= $baseUrl . 'page=' . $i ?>"><?= $i ?></a></li>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <!-- Nút Trang sau -->
                        <?php if ($page < $totalPages): ?>
                            <li><a href="<?= $baseUrl . 'page=' . ($page + 1) ?>">Sau ❯</a></li>
                        <?php else: ?>
                            <li class="disabled"><span>Sau ❯</span></li>
                        <?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <!-- Thông báo khi không tìm thấy kết quả -->
            <div class="alert alert-info" style="padding: 15px; background: #e0f2fe; color: #0369a1; border-radius: 6px;">
                Chưa tìm thấy thủ tục nào phù hợp với yêu cầu tìm kiếm.
            </div>
        <?php endif; ?>

    </div>
</div>

<?php
// Nhúng file Footer chung của hệ thống
if (file_exists(__DIR__ . '/includes/footer.php')) {
    require_once __DIR__ . '/includes/footer.php';
} elseif (file_exists(__DIR__ . '/../includes/footer.php')) {
    require_once __DIR__ . '/../includes/footer.php';
}
?>