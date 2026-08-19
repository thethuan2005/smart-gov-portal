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

// Lấy tab hiện tại (mặc định là news)
$tab = $_GET['tab'] ?? 'news';
if (!in_array($tab, ['news', 'procedure'])) {
    $tab = 'news';
}

// Cấu hình tên bảng & giao diện theo tab
if ($tab === 'procedure') {
    $tableName     = 'procedure_categories';
    $pageTitleText = 'Lĩnh vực Thủ tục';
    $pageSubTitle  = 'Quản lý các nhóm / lĩnh vực thủ tục hành chính';
    $iconClass     = 'bi-file-earmark-text text-success';
} else {
    $tableName     = 'news_categories';
    $pageTitleText = 'Danh mục Tin tức';
    $pageSubTitle  = 'Quản lý các chuyên mục tin tức truyền thông của hệ thống';
    $iconClass     = 'bi-newspaper text-primary';
}

/* ====================================================
   PHÂN TRANG & TÌM KIẾM
==================================================== */
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$keyword = trim($_GET['keyword'] ?? '');

if ($keyword != '') {
    $stmtCount = $conn->prepare("SELECT COUNT(*) FROM {$tableName} WHERE name LIKE ? OR category_name LIKE ?");
    $stmtCount->execute(["%$keyword%", "%$keyword%"]);
    $total = $stmtCount->fetchColumn();

    $stmt = $conn->prepare("
        SELECT * FROM {$tableName} 
        WHERE name LIKE :kw OR category_name LIKE :kw 
        ORDER BY id DESC LIMIT :offset, :limit
    ");
    $stmt->bindValue(':kw', "%$keyword%", PDO::PARAM_STR);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
} else {
    $total = $conn->query("SELECT COUNT(*) FROM {$tableName}")->fetchColumn();

    $stmt = $conn->prepare("SELECT * FROM {$tableName} ORDER BY id DESC LIMIT :offset, :limit");
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
}

$totalPage = ceil($total / $limit);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý <?= $pageTitleText ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<?php require_once "../includes/sidebar.php"; ?>

<div class="main">
    <?php require_once "../includes/header.php"; ?>

    <div class="content">

        <!-- THÔNG BÁO -->
        <?php if (isset($_GET['success'])): ?>
            <?php if ($_GET['success'] == "add"): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
                    <i class="bi bi-check-circle-fill me-2"></i>Thêm thành công!
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['success'] == "edit"): ?>
                <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm">
                    <i class="bi bi-pencil-square me-2"></i>Cập nhật thành công!
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['success'] == "delete"): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
                    <i class="bi bi-trash-fill me-2"></i>Xóa thành công!
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- HEADER -->
        <div class="page-header mb-3 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="page-title mb-1"><i class="bi <?= $iconClass ?> me-2"></i><?= $pageTitleText ?></h2>
                <p class="page-subtitle text-muted mb-0"><?= $pageSubTitle ?></p>
            </div>
            <a href="create.php?tab=<?= $tab ?>" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-circle me-1"></i>Thêm mới
            </a>
        </div>

        <!-- TABS -->
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link <?= $tab === 'news' ? 'active fw-bold' : '' ?>" href="?tab=news">
                    <i class="bi bi-newspaper me-1"></i>Danh mục Tin tức
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tab === 'procedure' ? 'active fw-bold' : '' ?>" href="?tab=procedure">
                    <i class="bi bi-file-earmark-text me-1"></i>Lĩnh vực Thủ tục
                </a>
            </li>
        </ul>

        <!-- TÌM KIẾM -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <form method="GET">
                    <input type="hidden" name="tab" value="<?= $tab ?>">
                    <div class="row g-3">
                        <div class="col-lg-10">
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                                <input type="text" name="keyword" class="form-control" placeholder="Nhập từ khóa tìm kiếm..." value="<?= htmlspecialchars($keyword) ?>">
                            </div>
                        </div>
                        <div class="col-lg-2 d-grid">
                            <button class="btn btn-primary"><i class="bi bi-search me-1"></i>Tìm kiếm</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- BẢNG DỮ LIỆU -->
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="bi bi-table me-2"></i>Danh sách <?= $pageTitleText ?></h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="80">ID</th>
                            <th>TÊN HIỂN THỊ</th>
                            <th>SLUG</th>
                            <th width="140" class="text-center">TRẠNG THÁI</th>
                            <th width="170" class="text-center">THAO TÁC</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $row): ?>
                        <tr>
                            <td><strong>#<?= $row['id']; ?></strong></td>
                            <td><strong><?= htmlspecialchars($row['name'] ?? $row['category_name'] ?? ''); ?></strong></td>
                            <td><code><?= htmlspecialchars($row['slug'] ?? ''); ?></code></td>
                            <td class="text-center">
                                <?php if (!empty($row['status'])): ?>
                                    <span class="badge rounded-pill bg-success">Hiển thị</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-secondary">Ẩn</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="edit.php?id=<?= $row['id']; ?>&tab=<?= $tab ?>" class="btn btn-outline-warning btn-sm" title="Sửa">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="delete.php?id=<?= $row['id']; ?>&tab=<?= $tab ?>" class="btn btn-outline-danger btn-sm" title="Xóa" onclick="return confirm('Bạn có chắc chắn muốn xóa bản ghi này?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                        <?php if (empty($categories)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-folder-x display-4 d-block mb-3"></i>
                                <h5>Không tìm thấy dữ liệu</h5>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- PHÂN TRANG -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <p class="text-muted mb-0">Hiển thị <strong><?= count($categories) ?></strong> mục</p>
            <?php if ($totalPage > 1): ?>
            <nav>
                <ul class="pagination mb-0">
                    <?php for ($i = 1; $i <= $totalPage; $i++): ?>
                    <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                        <a class="page-link" href="?tab=<?= $tab ?>&page=<?= $i ?>&keyword=<?= urlencode($keyword) ?>"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php endif; ?>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>