<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$pageTitle = "Quản lý Lãnh đạo UBND";

require_once "../../config/database.php";

try {
    $db = new Database();
    $conn = $db->connect();
} catch (Exception $e) {
    die("Lỗi kết nối CSDL: " . $e->getMessage());
}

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
        }
    }

    try {
        if ($oldPage) {
            $stmt = $conn->prepare("UPDATE leadership_page SET title = :title, introduction = :intro, banner = :banner WHERE id = 1");
            $stmt->execute([':title' => $title, ':intro' => $introduction, ':banner' => $banner]);
        } else {
            $stmt = $conn->prepare("INSERT INTO leadership_page (id, title, introduction, banner) VALUES (1, :title, :intro, :banner)");
            $stmt->execute([':title' => $title, ':intro' => $introduction, ':banner' => $banner]);
        }
        $message = "Cập nhật thông tin trang Lãnh đạo thành công!";
    } catch (PDOException $e) {
        $error = "Lỗi CSDL: " . $e->getMessage();
    }
}

/*=====================================================
=        2. XỬ LÝ THÊM / SỬA THÔNG TIN CÁN BỘ         =
=====================================================*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_save_leader'])) {
    $member_id = $_POST['member_id'] ?? '';
    $full_name = trim($_POST['full_name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $birthday = $_POST['birthday'] ?? null;
    $hometown = trim($_POST['hometown'] ?? '');
    $education = trim($_POST['education'] ?? '');
    $political_level = trim($_POST['political_level'] ?? '');
    $management_level = trim($_POST['management_level'] ?? '');
    $office = trim($_POST['office'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $sort_order = (int)($_POST['sort_order'] ?? 1);
    $status = $_POST['status'] ?? 'active';
    $current_avatar = $_POST['current_avatar'] ?? '';
    $apparatus_id = 1;

    // Xử lý Upload Avatar
    $avatar = $current_avatar;
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $fileName = time() . '_' . basename($_FILES['avatar']['name']);
        
        // Đường dẫn chuẩn trỏ trực tiếp tới thư mục /uploads/apparatus/members
        $uploadDir = dirname(__DIR__, 2) . '/uploads/apparatus/members';
        
        // Tự động khởi tạo thư mục nếu chưa tồn tại
        if (!file_exists($uploadDir)) {
            @mkdir($uploadDir, 0777, true);
        }
        
        $targetPath = $uploadDir . '/' . $fileName;
        
        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $targetPath)) {
            $avatar = $fileName;
        } else {
            $error = "Không thể lưu ảnh đại diện. Vui lòng kiểm tra lại phân quyền thư mục uploads!";
        }
    }

    if (empty($error)) {
        try {
            if (!empty($member_id)) {
                // Sửa thông tin cán bộ
                $stmt = $conn->prepare("UPDATE apparatus_members SET 
                    full_name = :name, position = :pos, birthday = :birthday, hometown = :hometown, 
                    education = :edu, political_level = :pol, management_level = :mgt, office = :office,
                    department = :dept, phone = :phone, email = :email, description = :desc, bio = :bio,
                    avatar = :avatar, sort_order = :sort, status = :status, updated_at = NOW() 
                    WHERE id = :id");
                $stmt->execute([
                    ':name' => $full_name, ':pos' => $position, ':birthday' => $birthday ?: null,
                    ':hometown' => $hometown, ':edu' => $education, ':pol' => $political_level,
                    ':mgt' => $management_level, ':office' => $office, ':dept' => $department,
                    ':phone' => $phone, ':email' => $email, ':desc' => $description, ':bio' => $description,
                    ':avatar' => $avatar, ':sort' => $sort_order, ':status' => $status, ':id' => $member_id
                ]);
                $message = "Cập nhật hồ sơ cán bộ thành công!";
            } else {
                // Thêm mới cán bộ
                $stmt = $conn->prepare("INSERT INTO apparatus_members 
                    (apparatus_id, full_name, position, birthday, hometown, education, political_level, management_level, office, department, phone, email, description, bio, avatar, sort_order, status, created_at) 
                    VALUES (:app_id, :name, :pos, :birthday, :hometown, :edu, :pol, :mgt, :office, :dept, :phone, :email, :desc, :bio, :avatar, :sort, :status, NOW())");
                $stmt->execute([
                    ':app_id' => $apparatus_id, ':name' => $full_name, ':pos' => $position,
                    ':birthday' => $birthday ?: null, ':hometown' => $hometown, ':edu' => $education,
                    ':pol' => $political_level, ':mgt' => $management_level, ':office' => $office,
                    ':dept' => $department, ':phone' => $phone, ':email' => $email,
                    ':desc' => $description, ':bio' => $description, ':avatar' => $avatar,
                    ':sort' => $sort_order, ':status' => $status
                ]);
                $message = "Thêm cán bộ thành công!";
            }
        } catch (PDOException $e) {
            $error = "Lỗi lưu dữ liệu CSDL: " . $e->getMessage();
        }
    }
}

/*=====================================================
=                3. XỬ LÝ XÓA CÁN BỘ                  =
=====================================================*/
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM apparatus_members WHERE id = :id");
    $stmt->execute([':id' => $delete_id]);
    header("Location: index.php?msg=deleted");
    exit();
}

if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    $message = "Đã xóa cán bộ thành công!";
}

/*=====================================================
=            4. LẤY DỮ LIỆU HIỂN THỊ                   =
=====================================================*/
$stmtPage = $conn->prepare("SELECT * FROM leadership_page LIMIT 1");
$stmtPage->execute();
$pageData = $stmtPage->fetch(PDO::FETCH_ASSOC) ?: ['title' => 'Lãnh đạo UBND', 'introduction' => '', 'banner' => ''];

$stmtMembers = $conn->prepare("SELECT * FROM apparatus_members ORDER BY sort_order ASC, id ASC");
$stmtMembers->execute();
$leaders = $stmtMembers->fetchAll(PDO::FETCH_ASSOC);

function getAvatarUrl($fileName) {
    if (!empty($fileName)) {
        if (file_exists("../../uploads/apparatus/members/" . $fileName)) {
            return "../../uploads/apparatus/members/" . $fileName;
        } elseif (file_exists("../../uploads/avatar/" . $fileName)) {
            return "../../uploads/avatar/" . $fileName;
        }
    }
    return "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='50' height='50' viewBox='0 0 24 24' fill='%23ccc'><path d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z'/></svg>";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .main-content { padding: 25px; }
        .avatar-thumb { width: 45px; height: 55px; object-fit: cover; border-radius: 4px; }
        .nav-tabs .nav-link { color: #495057; font-weight: 600; }
        .nav-tabs .nav-link.active { color: #0d6efd; border-bottom: 3px solid #0d6efd; }
    </style>
</head>
<body>

<?php if (file_exists("../includes/header.php")) include "../includes/header.php"; ?>

<div class="d-flex">
    <?php if (file_exists("../includes/sidebar.php")) include "../includes/sidebar.php"; ?>

    <div class="main-content flex-grow-1">
        
        <!-- Header Admin -->
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
            <h3 class="fw-bold text-dark mb-0">
                <i class="bi bi-person-badge-fill me-2 text-primary"></i>Quản lý Lãnh đạo UBND
            </h3>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" onclick="openAddModal()">
                    <i class="bi bi-person-plus-fill me-1"></i> Thêm Cán Bộ / Lãnh Đạo
                </button>
                <a href="../logout.php" class="btn btn-outline-danger" onclick="return confirm('Xác nhận đăng xuất khỏi hệ thống?');">
                    <i class="bi bi-box-arrow-right me-1"></i> Exit
                </a>
            </div>
        </div>

        <!-- Thông báo thành công / thất bại -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-success alert-dismissible fade show"><?= $message ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <!-- NAV TABS -->
        <ul class="nav nav-tabs mb-4" id="leadershipTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="list-tab" data-bs-toggle="tab" data-bs-target="#list-pane">
                    <i class="bi bi-people-fill me-1"></i> Danh sách Lãnh đạo & Cán bộ (<?= count($leaders) ?>)
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="page-tab" data-bs-toggle="tab" data-bs-target="#page-pane">
                    <i class="bi bi-sliders me-1"></i> Cấu hình Banner & Giới thiệu Trang
                </button>
            </li>
        </ul>

        <div class="tab-content" id="leadershipTabContent">
            
            <!-- TAB 1: DANH SÁCH CÁN BỘ -->
            <div class="tab-pane fade show active" id="list-pane">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3" style="width: 50px;">STT</th>
                                        <th>Chân dung</th>
                                        <th>Họ và tên</th>
                                        <th>Chức vụ</th>
                                        <th>Trình độ</th>
                                        <th>Cơ quan / Phòng</th>
                                        <th>SĐT / Email</th>
                                        <th>Thứ tự</th>
                                        <th>Trạng thái</th>
                                        <th class="text-end pe-3">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($leaders) > 0): ?>
                                        <?php foreach ($leaders as $idx => $item): ?>
                                            <tr>
                                                <td class="ps-3 fw-bold text-secondary"><?= $idx + 1 ?></td>
                                                <td><img src="<?= getAvatarUrl($item['avatar']) ?>" class="avatar-thumb border shadow-sm"></td>
                                                <td class="fw-bold text-dark">
                                                    <?= htmlspecialchars($item['full_name']) ?>
                                                    <?php if(!empty($item['birthday'])): ?>
                                                        <div class="small text-muted fw-normal"><i class="bi bi-cake2 me-1"></i><?= date('d/m/Y', strtotime($item['birthday'])) ?></div>
                                                    <?php endif; ?>
                                                </td>
                                                <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= htmlspecialchars($item['position']) ?></span></td>
                                                <td class="small">
                                                    <div><strong>Học vấn:</strong> <?= htmlspecialchars($item['education'] ?? '---') ?></div>
                                                    <div class="text-muted"><strong>Lý luận:</strong> <?= htmlspecialchars($item['political_level'] ?? '---') ?></div>
                                                </td>
                                                <td class="small">
                                                    <div><?= htmlspecialchars($item['office'] ?? '') ?></div>
                                                    <div class="text-muted"><?= htmlspecialchars($item['department'] ?? '---') ?></div>
                                                </td>
                                                <td class="small">
                                                    <div><i class="bi bi-telephone text-success me-1"></i><?= htmlspecialchars($item['phone'] ?? '---') ?></div>
                                                    <div><i class="bi bi-envelope text-primary me-1"></i><?= htmlspecialchars($item['email'] ?? '---') ?></div>
                                                </td>
                                                <td><span class="badge bg-light text-dark border"><?= $item['sort_order'] ?></span></td>
                                                <td>
                                                    <?php if ($item['status'] === 'active'): ?>
                                                        <span class="badge bg-success">Hiển thị</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Ẩn</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end pe-3">
                                                    <button class="btn btn-outline-primary btn-sm me-1" onclick='openEditModal(<?= json_encode($item) ?>)' title="Chỉnh sửa">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    <a href="?delete_id=<?= $item['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa cán bộ này?');" title="Xóa">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="10" class="text-center py-4 text-muted">Chưa có dữ liệu Lãnh đạo.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: CẤU HÌNH BANNER / TRANG -->
            <div class="tab-pane fade" id="page-pane">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="action_update_page" value="1">

                            <div class="mb-3">
                                <label class="form-label fw-bold">Tiêu đề trang Lãnh đạo</label>
                                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($pageData['title']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Ảnh Banner trang Lãnh đạo</label>
                                <input type="file" name="banner" class="form-control" accept="image/*">
                                <?php if (!empty($pageData['banner'])): ?>
                                    <small class="text-muted d-block mt-1">Banner hiện tại: <?= htmlspecialchars($pageData['banner']) ?></small>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Đoạn giới thiệu chung</label>
                                <textarea name="introduction" class="form-control" rows="5" placeholder="Nhập văn bản giới thiệu về tập thể Lãnh đạo UBND..."><?= htmlspecialchars($pageData['introduction']) ?></textarea>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Lưu thay đổi</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<!-- MODAL THÊM / SỬA CÁN BỘ -->
<div class="modal fade" id="leaderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action_save_leader" value="1">
                <input type="hidden" name="member_id" id="modal_member_id" value="">
                <input type="hidden" name="current_avatar" id="modal_current_avatar" value="">
                
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="modalTitle"><i class="bi bi-person-plus-fill me-2"></i>Thêm Lãnh đạo / Cán bộ</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" id="modal_full_name" class="form-control" required placeholder="VD: Nguyễn Văn A">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Chức vụ <span class="text-danger">*</span></label>
                            <input type="text" name="position" id="modal_position" class="form-control" required placeholder="VD: Chủ tịch UBND xã / Phó Chủ tịch UBND xã">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Ngày sinh</label>
                            <input type="date" name="birthday" id="modal_birthday" class="form-control">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Quê quán</label>
                            <input type="text" name="hometown" id="modal_hometown" class="form-control" placeholder="VD: Sóc Trăng">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Trình độ Chuyên môn</label>
                            <input type="text" name="education" id="modal_education" class="form-control" placeholder="VD: Đại học Hành chính...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Lý luận chính trị</label>
                            <input type="text" name="political_level" id="modal_political_level" class="form-control" placeholder="VD: Cao cấp, Trung cấp...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Quản lý nhà nước</label>
                            <input type="text" name="management_level" id="modal_management_level" class="form-control" placeholder="VD: Chuyên viên chính...">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Cơ quan / Đơn vị</label>
                            <input type="text" name="office" id="modal_office" class="form-control" placeholder="VD: UBND xã Mỹ Hương">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Phòng ban / Lĩnh vực</label>
                            <input type="text" name="department" id="modal_department" class="form-control" placeholder="VD: Lãnh đạo UBND, Văn phòng...">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Số điện thoại</label>
                            <input type="text" name="phone" id="modal_phone" class="form-control" placeholder="02963xxxxxx">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" id="modal_email" class="form-control" placeholder="chutich@myhuong.gov.vn">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Ảnh chân dung</label>
                            <input type="file" name="avatar" class="form-control" accept="image/*">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Thứ tự hiển thị (1 là ưu tiên cao nhất)</label>
                            <input type="number" name="sort_order" id="modal_sort_order" class="form-control" value="1" min="1">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Trạng thái</label>
                            <select name="status" id="modal_status" class="form-select">
                                <option value="active">Hiển thị (Active)</option>
                                <option value="inactive">Ẩn (Inactive)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Nhiệm vụ phụ trách / Tiểu sử</label>
                            <textarea name="description" id="modal_description" class="form-control" rows="3" placeholder="Mô tả nhiệm vụ công tác..."></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Lưu hồ sơ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const leaderModal = new bootstrap.Modal(document.getElementById('leaderModal'));

    function openAddModal() {
        document.getElementById('modalTitle').innerHTML = '<i class="bi bi-person-plus-fill me-2"></i>Thêm Lãnh đạo / Cán bộ mới';
        document.getElementById('modal_member_id').value = '';
        document.getElementById('modal_current_avatar').value = '';
        document.getElementById('modal_full_name').value = '';
        document.getElementById('modal_position').value = '';
        document.getElementById('modal_birthday').value = '';
        document.getElementById('modal_hometown').value = '';
        document.getElementById('modal_education').value = '';
        document.getElementById('modal_political_level').value = '';
        document.getElementById('modal_management_level').value = '';
        document.getElementById('modal_office').value = 'UBND xã Mỹ Hương';
        document.getElementById('modal_department').value = '';
        document.getElementById('modal_phone').value = '';
        document.getElementById('modal_email').value = '';
        document.getElementById('modal_sort_order').value = '1';
        document.getElementById('modal_status').value = 'active';
        document.getElementById('modal_description').value = '';
        leaderModal.show();
    }

    function openEditModal(data) {
        document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil-square me-2"></i>Chỉnh sửa hồ sơ Lãnh đạo';
        document.getElementById('modal_member_id').value = data.id;
        document.getElementById('modal_current_avatar').value = data.avatar || '';
        document.getElementById('modal_full_name').value = data.full_name || '';
        document.getElementById('modal_position').value = data.position || '';
        document.getElementById('modal_birthday').value = data.birthday || '';
        document.getElementById('modal_hometown').value = data.hometown || '';
        document.getElementById('modal_education').value = data.education || '';
        document.getElementById('modal_political_level').value = data.political_level || '';
        document.getElementById('modal_management_level').value = data.management_level || '';
        document.getElementById('modal_office').value = data.office || '';
        document.getElementById('modal_department').value = data.department || '';
        document.getElementById('modal_phone').value = data.phone || '';
        document.getElementById('modal_email').value = data.email || '';
        document.getElementById('modal_sort_order').value = data.sort_order || 1;
        document.getElementById('modal_status').value = data.status || 'active';
        document.getElementById('modal_description').value = data.description || data.bio || '';
        leaderModal.show();
    }
</script>
</body>
</html>