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

// Xử lý Xóa bài viết
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    try {
        // Lấy ảnh cũ để xóa nếu có
        $stmtImage = $conn->prepare("SELECT image FROM news WHERE id = ?");
        $stmtImage->execute([$id]);
        $img = $stmtImage->fetchColumn();
        if ($img && file_exists("../../uploads/news/" . $img)) {
            unlink("../../uploads/news/" . $img);
        }

        $stmt = $conn->prepare("DELETE FROM news WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php?msg=deleted");
        exit;
    } catch (Exception $e) {
        $error = "Không thể xóa bài viết này.";
    }
}

// Xử lý Tìm kiếm & Phân trang
$search = trim($_GET['search'] ?? '');
$where = "";
$params = [];

if (!empty($search)) {
    $where = "WHERE title LIKE ? OR summary LIKE ?";
    $params = ["%$search%", "%$search%"];
}

$newsList = [];
try {
    $sql = "SELECT * FROM news $where ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $newsList = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = "Lỗi kết nối CSDL: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Tin Tức - Admin</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #334155; }
        .card-custom {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05);
        }
        .news-thumb {
            width: 60px;
            height: 45px;
            border-radius: 6px;
            object-fit: cover;
        }
        .news-thumb-placeholder {
            width: 60px;
            height: 45px;
            border-radius: 6px;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <?php if (file_exists("../includes/sidebar.php")) require "../includes/sidebar.php"; ?>

    <div class="main w-100" style="min-height: 100vh;">
        <?php if (file_exists("../includes/header.php")) require "../includes/header.php"; ?>

        <div class="content p-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Quản Lý Tin Tức & Bài Viết</h4>
                    <p class="text-muted small mb-0">Danh sách toàn bộ bài viết đã và đang đăng tải trên hệ thống.</p>
                </div>
                <a href="create.php" class="btn btn-primary fw-semibold px-3">
                    <i class="bi bi-plus-lg me-1"></i> Thêm Bài Viết Mới
                </a>
            </div>

            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-1"></i> Đã xóa bài viết thành công!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'saved'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-1"></i> Cập nhật bài viết thành công!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card-custom">
                <!-- Thanh tìm kiếm -->
                <div class="p-3 border-bottom bg-light rounded-top-4">
                    <form method="GET" class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Tìm kiếm tiêu đề bài viết..." value="<?= htmlspecialchars($search) ?>">
                            </div>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-secondary fw-medium">Tìm kiếm</button>
                            <?php if(!empty($search)): ?>
                                <a href="index.php" class="btn btn-link text-decoration-none">Xóa bộ lọc</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light fs-7">
                            <tr>
                                <th width="60" class="text-center">STT</th>
                                <th width="80">Hình Ảnh</th>
                                <th>Tiêu Đề Bài Viết</th>
                                <th width="120" class="text-center">Lượt Xem</th>
                                <th width="120" class="text-center">Ngày Đăng</th>
                                <th width="120" class="text-center">Trạng Thái</th>
                                <th width="130" class="text-center">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($newsList) > 0): ?>
                                <?php foreach ($newsList as $index => $news): ?>
                                    <tr>
                                        <td class="text-center fw-semibold text-muted"><?= $index + 1 ?></td>
                                        <td>
                                            <?php if (!empty($news['image']) && file_exists("../../uploads/news/" . $news['image'])): ?>
                                                <img src="../../uploads/news/<?= htmlspecialchars($news['image']) ?>" class="news-thumb">
                                            <?php else: ?>
                                                <div class="news-thumb-placeholder"><i class="bi bi-image"></i></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark text-truncate" style="max-width: 400px;" title="<?= htmlspecialchars($news['title']) ?>">
                                                <?= htmlspecialchars($news['title']) ?>
                                            </div>
                                            <?php if (!empty($news['summary'])): ?>
                                                <small class="text-muted text-truncate d-block" style="max-width: 400px;">
                                                    <?= htmlspecialchars($news['summary']) ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center fw-medium text-muted">
                                            <i class="bi bi-eye me-1"></i><?= number_format($news['views'] ?? 0) ?>
                                        </td>
                                        <td class="text-center text-muted fs-7">
                                            <?= date("d/m/Y", strtotime($news['created_at'])) ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if (($news['status'] ?? 1) == 1 || ($news['status'] ?? '') === 'active'): ?>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">Hiển thị</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Ẩn</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <a href="edit.php?id=<?= $news['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Sửa">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="index.php?action=delete&id=<?= $news['id'] ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Bạn có chắc chắn muốn xóa tin tức này không?');" 
                                               title="Xóa">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-newspaper display-6 d-block mb-2 text-secondary"></i>
                                        Chưa có bài viết tin tức nào.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>