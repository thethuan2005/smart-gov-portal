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

$message = "";
$error = "";

/*=====================================================
=          1. XỬ LÝ LƯU BANNER & GIỚI THIỆU           =
=====================================================*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_update_page'])) {
    $title = trim($_POST['title'] ?? 'Lãnh đạo UBND');
    $introduction = trim($_POST['introduction'] ?? '');

    // Lấy thông tin banner cũ
    $stmt = $conn->prepare("SELECT banner FROM leadership_page LIMIT 1");
    $stmt->execute();
    $oldPage = $stmt->fetch(PDO::FETCH_ASSOC);
    $banner = $oldPage['banner'] ?? '';

    // Upload Banner mới (nếu có)
    if (isset($_FILES['banner']) && $_FILES['banner']['error'] === UPLOAD_ERR_OK) {
        $fileName = time() . '_banner_' . basename($_FILES['banner']['name']);
        $uploadDir = dirname(__DIR__, 2) . '/uploads/leadership';
        
        if (!file_exists($uploadDir)) {
            @mkdir($uploadDir, 0777, true);
        }
        
        if (move_uploaded_file($_FILES['banner']['tmp_name'], $uploadDir . '/' . $fileName)) {
            $banner = $fileName;
        } else {
            $error = "Không thể tải lên ảnh Banner. Vui lòng kiểm tra lại phân quyền thư mục uploads!";
        }
    }

    if (empty($error)) {
        try {
            if ($oldPage) {
                $stmt = $conn->prepare("UPDATE leadership_page SET title = :title, introduction = :intro, banner = :banner WHERE id = 1");
                $stmt->execute([':title' => $title, ':intro' => $introduction, ':banner' => $banner]);
            } else {
                $stmt = $conn->prepare("INSERT INTO leadership_page (id, title, introduction, banner) VALUES (1, :title, :intro, :banner)");
                $stmt->execute([':title' => $title, ':intro' => $introduction, ':banner' => $banner]);
            }
            $message = "Cập nhật thông tin trang thành công!";
        } catch (PDOException $e) {
            $error = "Lỗi CSDL: " . $e->getMessage();
        }
    }
}

/*=====================================================
=             2. XỬ LÝ XÓA THÀNH VIÊN                  =
=====================================================*/
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    try {
        $stmt = $conn->prepare("DELETE FROM apparatus_members WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php?msg=deleted");
        exit;
    } catch (Exception $e) {
        $error = "Không thể xóa cán bộ này.";
    }
}

if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    $message = "Xóa cán bộ thành công!";
}

/*=====================================================
=          3. XỬ LÝ TÌM KIẾM & LẤY DỮ LIỆU             =
=====================================================*/
$search = trim($_GET['search'] ?? '');
$where = "";
$params = [];

if (!empty($search)) {
    $where = "WHERE full_name LIKE ? OR position LIKE ? OR department LIKE ?";
    $params = ["%$search%", "%$search%", "%$search%"];
}

// Lấy danh sách cán bộ
$members = [];
try {
    $sql = "SELECT * FROM apparatus_members $where ORDER BY sort_order ASC, id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = "Lỗi CSDL: " . $e->getMessage();
}

// Lấy dữ liệu Cấu hình Banner & Giới thiệu
$stmtPage = $conn->prepare("SELECT * FROM leadership_page LIMIT 1");
$stmtPage->execute();
$pageData = $stmtPage->fetch(PDO::FETCH_ASSOC) ?: ['title' => 'Lãnh đạo UBND', 'introduction' => '', 'banner' => ''];

// Xác định tab active dựa trên tham số URL hoặc thao tác POST
$activeTab = (isset($_POST['action_update_page']) || (isset($_GET['tab']) && $_GET['tab'] === 'settings')) ? 'settings' : 'members';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Bộ Máy Tổ Chức - Admin</title>
    
    <!-- Google Fonts & Bootstrap 5 -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #334155;
        }
        .card-custom {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05);
        }
        .avatar-img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
        }
        .avatar-placeholder {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background-color: #e2e8f0;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        .banner-preview {
            max-height: 180px;
            width: auto;
            object-fit: cover;
            border-radius: 8px;
        }
        .nav-tabs .nav-link {
            color: #64748b;
            font-weight: 600;
            border: none;
            border-bottom: 2px solid transparent;
        }
        .nav-tabs .nav-link.active {
            color: #0d6efd;
            border-bottom: 2px solid #0d6efd;
            background: transparent;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <?php 
    if (file_exists("../includes/sidebar.php")) {
        require "../includes/sidebar.php"; 
    }
    ?>

    <div class="main w-100" style="min-height: 100vh;">
        <?php 
        if (file_exists("../includes/header.php")) {
            require "../includes/header.php"; 
        }
        ?>

        <div class="content p-4">
            
            <!-- Header Page -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Quản Lý Bộ Máy Tổ Chức</h4>
                    <p class="text-muted small mb-0">Danh sách cán bộ, chức danh và cấu hình giới thiệu trang.</p>
                </div>
                <a href="create.php" class="btn btn-primary fw-semibold px-3">
                    <i class="bi bi-plus-lg me-1"></i> Thêm Cán Bộ
                </a>
            </div>

            <!-- Thông báo thành công / thất bại -->
            <?php if (!empty($message)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-1"></i> <?= $message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-1"></i> <?= $error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- NAV TABS -->
            <ul class="nav nav-tabs mb-4" id="apparatusTab" role="tablist">
                <li class="nav-item">
                    <button class="nav-link <?= $activeTab === 'members' ? 'active' : '' ?>" id="members-tab" data-bs-toggle="tab" data-bs-target="#members-pane" type="button" role="tab">
                        <i class="bi bi-people-fill me-1"></i> Danh sách Cán bộ (<?= count($members) ?>)
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link <?= $activeTab === 'settings' ? 'active' : '' ?>" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings-pane" type="button" role="tab">
                        <i class="bi bi-sliders me-1"></i> Cấu hình Banner & Giới thiệu
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="apparatusTabContent">
                
                <!-- TAB 1: DANH SÁCH CÁN BỘ -->
                <div class="tab-pane fade <?= $activeTab === 'members' ? 'show active' : '' ?>" id="members-pane" role="tabpanel">
                    <div class="card-custom">
                        <!-- Thanh Tìm Kiếm -->
                        <div class="p-3 border-bottom bg-light rounded-top-4">
                            <form method="GET" class="row g-2 align-items-center">
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Tìm theo tên, chức vụ, phòng ban..." value="<?= htmlspecialchars($search) ?>">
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
                                        <th width="70" class="text-center">STT</th>
                                        <th width="80">Ảnh</th>
                                        <th>Họ Và Tên</th>
                                        <th>Chức Vụ</th>
                                        <th>Phòng Ban / Đơn Vị</th>
                                        <th width="120" class="text-center">Trạng Thái</th>
                                        <th width="140" class="text-center">Thao Tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($members) > 0): ?>
                                        <?php foreach ($members as $index => $m): ?>
                                            <tr>
                                                <td class="text-center fw-semibold text-muted"><?= $index + 1 ?></td>
                                                <td>
                                                    <?php if (!empty($m['avatar']) && file_exists("../../uploads/avatar/" . $m['avatar'])): ?>
                                                        <img src="../../uploads/avatar/<?= htmlspecialchars($m['avatar']) ?>" class="avatar-img">
                                                    <?php else: ?>
                                                        <div class="avatar-placeholder">
                                                            <?= mb_substr($m['full_name'] ?? 'U', 0, 1, 'UTF-8') ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <strong class="text-dark d-block"><?= htmlspecialchars($m['full_name']) ?></strong>
                                                    <?php if(!empty($m['email'])): ?>
                                                        <small class="text-muted"><i class="bi bi-envelope"></i> <?= htmlspecialchars($m['email']) ?></small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="fw-medium text-primary"><?= htmlspecialchars($m['position'] ?? 'Chưa cập nhật') ?></span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($m['department'] ?? 'Cơ quan xã') ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <?php if (($m['status'] ?? '') === 'active' || ($m['status'] ?? 1) == 1): ?>
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Hoạt động</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Tạm ẩn</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <a href="edit.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Chỉnh sửa">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <a href="index.php?action=delete&id=<?= $m['id'] ?>" 
                                                       class="btn btn-sm btn-outline-danger" 
                                                       onclick="return confirm('Bạn có chắc chắn muốn xóa cán bộ này?');" 
                                                       title="Xóa">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">
                                                <i class="bi bi-inbox display-6 d-block mb-2 text-secondary"></i>
                                                Chưa có dữ liệu thành viên bộ máy.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: CẤU HÌNH BANNER & GIỚI THIỆU -->
                <div class="tab-pane fade <?= $activeTab === 'settings' ? 'show active' : '' ?>" id="settings-pane" role="tabpanel">
                    <div class="card-custom p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-image text-primary me-2"></i>Nội Dung Trang Lãnh Đạo / Bộ Máy</h5>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="action_update_page" value="1">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Tiêu đề trang <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($pageData['title']) ?>" required placeholder="VD: Lãnh đạo UBND xã Mỹ Hương">
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Ảnh Banner trang</label>
                                <input type="file" name="banner" class="form-control" accept="image/*">
                                <?php if (!empty($pageData['banner']) && file_exists("../../uploads/leadership/" . $pageData['banner'])): ?>
                                    <div class="mt-2">
                                        <p class="small text-muted mb-1">Banner hiện tại:</p>
                                        <img src="../../uploads/leadership/<?= htmlspecialchars($pageData['banner']) ?>" class="banner-preview border shadow-sm">
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Đoạn giới thiệu chung</label>
                                <textarea name="introduction" class="form-control" rows="5" placeholder="Nhập nội dung giới thiệu về tập thể Lãnh đạo / Bộ máy tổ chức..."><?= htmlspecialchars($pageData['introduction']) ?></textarea>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="bi bi-save me-1"></i> Lưu thay đổi</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>