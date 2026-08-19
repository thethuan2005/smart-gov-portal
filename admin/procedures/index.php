<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

/* ===========================
   TÌM KIẾM & PHÂN TRANG
=========================== */

$keyword  = trim($_GET['keyword'] ?? '');
$category = $_GET['category'] ?? '';
$status   = $_GET['status'] ?? '';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = $page <= 0 ? 1 : $page;

$limit  = 10;
$offset = ($page - 1) * $limit;

/* ===========================
   LOAD DANH MỤC (cho Select Option)
=========================== */

try {
    $categoryStmt = $conn->query("SELECT id, name AS category_name FROM procedure_categories ORDER BY name ASC");
} catch (Exception $e) {
    $categoryStmt = $conn->query("SELECT id, category_name FROM categories WHERE status=1 ORDER BY category_name ASC");
}

$categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);

/* ===========================
   KIỂM TRA CẤU TRÚC BẢNG DOCUMENTS
=========================== */
$docFkCol = 'procedure_id'; // Mặc định
try {
    $stmtColumnDoc = $conn->prepare("DESCRIBE documents");
    $stmtColumnDoc->execute();
    $docColumns = $stmtColumnDoc->fetchAll(PDO::FETCH_COLUMN);

    if (!in_array('procedure_id', $docColumns)) {
        if (in_array('proc_id', $docColumns)) $docFkCol = 'proc_id';
        elseif (in_array('item_id', $docColumns)) $docFkCol = 'item_id';
        elseif (in_array('object_id', $docColumns)) $docFkCol = 'object_id';
        else $docFkCol = null; // Nếu không có cột khóa ngoại nào
    }
} catch (Exception $e) {
    $docFkCol = null;
}

/* ===========================
   BUILD QUERY LẤY THỦ TỤC
=========================== */

$where  = [];
$params = [];

if ($keyword !== '') {
    $where[]  = "(p.title LIKE ? OR p.name LIKE ?)";
    $params[] = "%" . $keyword . "%";
    $params[] = "%" . $keyword . "%";
}

if ($category !== '') {
    $where[]  = "p.category_id = ?";
    $params[] = $category;
}

if ($status !== '') {
    $where[]  = "p.status = ?";
    $params[] = $status;
}

$whereSql = '';
if (count($where) > 0) {
    $whereSql = " WHERE " . implode(" AND ", $where);
}

/* ===========================
   ĐẾM TỔNG BẢN GHI
=========================== */

$countSql = "
SELECT COUNT(*)
FROM procedures p
LEFT JOIN procedure_categories c ON p.category_id = c.id
" . $whereSql;

$countStmt = $conn->prepare($countSql);
$countStmt->execute($params);
$total = $countStmt->fetchColumn();

$totalPage = ceil($total / $limit);

/* ===========================
   LẤY DỮ LIỆU THỦ TỤC & FILE
=========================== */

if ($docFkCol) {
    $sql = "
    SELECT
        p.*,
        c.name AS category_name,
        d.file_path,
        d.path AS doc_path,
        d.title AS file_title
    FROM procedures p
    LEFT JOIN procedure_categories c ON p.category_id = c.id
    LEFT JOIN (
        SELECT id, {$docFkCol} AS fk_proc_id, 
               " . (in_array('file_path', $docColumns ?? []) ? "file_path" : "'' AS file_path") . ",
               " . (in_array('path', $docColumns ?? []) ? "path" : "'' AS path") . ",
               " . (in_array('title', $docColumns ?? []) ? "title" : "'' AS title") . "
        FROM documents
        WHERE id IN (SELECT MAX(id) FROM documents GROUP BY {$docFkCol})
    ) d ON p.id = d.fk_proc_id
    " . $whereSql . "
    ORDER BY p.id DESC
    LIMIT $offset, $limit
    ";
} else {
    // Nếu bảng documents chưa liên kết được, chỉ lấy thủ tục
    $sql = "
    SELECT
        p.*,
        c.name AS category_name,
        '' AS file_path,
        '' AS doc_path,
        '' AS file_title
    FROM procedures p
    LEFT JOIN procedure_categories c ON p.category_id = c.id
    " . $whereSql . "
    ORDER BY p.id DESC
    LIMIT $offset, $limit
    ";
}

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$procedures = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý thủ tục</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<?php require_once "../includes/sidebar.php"; ?>

<div class="main">

<?php require_once "../includes/header.php"; ?>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Quản lý thủ tục hành chính</h3>
        <p class="text-muted mb-0">Quản lý tất cả thủ tục hành chính</p>
    </div>
    <a href="create.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Thêm mới
    </a>
</div>

<?php if (isset($_GET['success'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?php
    switch ($_GET['success']) {
        case "add":
            echo "Thêm thủ tục thành công.";
            break;
        case "update":
            echo "Cập nhật thủ tục thành công.";
            break;
        case "delete":
            echo "Xóa thủ tục thành công.";
            break;
    }
    ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- FORM TÌM KIẾM -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tên thủ tục</label>
                    <input type="text" name="keyword" class="form-control" placeholder="Nhập tên thủ tục..." value="<?= htmlspecialchars($keyword) ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Danh mục</label>
                    <select name="category" class="form-select">
                        <option value="">Tất cả danh mục</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id']; ?>" <?= $category == $cat['id'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($cat['category_name'] ?? ''); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="1" <?= $status === '1' ? 'selected' : ''; ?>>Hiển thị</option>
                        <option value="0" <?= $status === '0' ? 'selected' : ''; ?>>Ẩn</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-search me-1"></i> Tìm kiếm
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i> Làm mới
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- BẢNG DỮ LIỆU -->
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead class="table-primary text-center">
                    <tr>
                        <th width="60">ID</th>
                        <th class="text-start">Tên thủ tục</th>
                        <th width="160">Danh mục</th>
                        <th width="130">File đính kèm</th>
                        <th width="130">Thời gian</th>
                        <th width="120">Lệ phí</th>
                        <th width="110">Trạng thái</th>
                        <th width="150">Cập nhật</th>
                        <th width="180">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (count($procedures) > 0): ?>
                    <?php foreach ($procedures as $row): ?>
                    <?php 
                        $filePath = !empty($row['file_path']) ? $row['file_path'] : ($row['doc_path'] ?? '');
                    ?>
                    <tr>
                        <td class="text-center"><?= $row['id']; ?></td>
                        <td>
                            <strong><?= htmlspecialchars($row['title'] ?? $row['name'] ?? ''); ?></strong>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border">
                                <?= htmlspecialchars($row['category_name'] ?? 'Chưa phân loại'); ?>
                            </span>
                        </td>
                        
                        <!-- CỘT FILE ĐÍNH KÈM -->
                        <td class="text-center">
                            <?php if (!empty($filePath)): ?>
                                <a href="../../<?= htmlspecialchars($filePath); ?>" 
                                   target="_blank" 
                                   class="btn btn-sm btn-outline-primary" 
                                   title="<?= htmlspecialchars($row['file_title'] ?? 'Tải / Xem File'); ?>">
                                    <i class="bi bi-file-earmark-arrow-down me-1"></i> File
                                </a>
                            <?php else: ?>
                                <span class="text-muted small"><em>Không có</em></span>
                            <?php endif; ?>
                        </td>

                        <td class="text-center"><?= htmlspecialchars($row['processing_time'] ?? $row['time'] ?? '-'); ?></td>
                        <td class="text-center"><?= htmlspecialchars($row['fee'] ?? 'Miễn phí'); ?></td>
                        <td class="text-center">
                            <?php if (($row['status'] ?? 1) == 1): ?>
                                <span class="badge bg-success">Hiển thị</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Ẩn</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center small">
                            <?= !empty($row['updated_at']) ? date("d/m/Y H:i", strtotime($row['updated_at'])) : "-" ?>
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="show.php?id=<?= $row['id']; ?>" class="btn btn-info btn-sm text-white" title="Xem chi tiết">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm text-white" title="Sửa">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" title="Xóa" onclick="return confirm('Bạn có chắc muốn xóa thủ tục này?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="bi bi-folder-x display-5 text-secondary"></i>
                            <p class="mt-3 mb-0 text-muted">Không có dữ liệu thủ tục nào.</p>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- PHÂN TRANG -->
<?php if ($totalPage > 1): ?>
<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <li class="page-item <?= $page == 1 ? 'disabled' : ''; ?>">
            <a class="page-link" href="?page=<?= $page - 1 ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>&status=<?= $status ?>">
                <i class="bi bi-chevron-left"></i>
            </a>
        </li>

        <?php for ($i = 1; $i <= $totalPage; $i++): ?>
        <li class="page-item <?= $page == $i ? 'active' : ''; ?>">
            <a class="page-link" href="?page=<?= $i ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>&status=<?= $status ?>">
                <?= $i ?>
            </a>
        </li>
        <?php endfor; ?>

        <li class="page-item <?= $page == $totalPage ? 'disabled' : ''; ?>">
            <a class="page-link" href="?page=<?= $page + 1 ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>&status=<?= $status ?>">
                <i class="bi bi-chevron-right"></i>
            </a>
        </li>
    </ul>
</nav>
<?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const table = document.querySelector("table");
    if (table) {
        table.querySelectorAll("tbody tr").forEach(function(row) {
            row.addEventListener("mouseenter", function() {
                this.classList.add("table-active");
            });
            row.addEventListener("mouseleave", function() {
                this.classList.remove("table-active");
            });
        });
    }
});
</script>

</body>

</html>