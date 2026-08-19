<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// 1. Kế thừa kết nối DB (Lùi 2 cấp ra gốc dự án)
require_once __DIR__ . '/../../config/database.php';

$db = new Database();
$conn = $db->connect();

$message = "";
$messageType = "";

/*=========================================
1. LẤY DỮ LIỆU HIỆN TẠI (ID = 1)
==========================================*/
$stmt = $conn->prepare("SELECT * FROM natural_conditions WHERE id = 1 LIMIT 1");
$stmt->execute();
$natural = $stmt->fetch(PDO::FETCH_ASSOC);

// Nếu chưa có record nào thì tự động chèn bản ghi mặc định
if (!$natural) {
    $conn->exec("INSERT INTO natural_conditions (id, title) VALUES (1, 'Điều kiện tự nhiên xã Mỹ Hương')");
    $stmt->execute();
    $natural = $stmt->fetch(PDO::FETCH_ASSOC);
}

/*=========================================
2. XỬ LÝ LƯU CẬP NHẬT (FORM SUBMIT)
==========================================*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $location    = trim($_POST['location'] ?? '');
    $terrain     = trim($_POST['terrain'] ?? '');
    $climate     = trim($_POST['climate'] ?? '');
    $hydrology   = trim($_POST['hydrology'] ?? '');
    $resources   = trim($_POST['resources'] ?? '');
    $environment = trim($_POST['environment'] ?? '');

    $image1 = $natural['image1'];
    $image2 = $natural['image2'];
    $image3 = $natural['image3'];

    // ĐƯỜNG DẪN UPLOAD: Lùi 2 cấp để ra thư mục /uploads gốc
    $uploadDir = __DIR__ . '/../../uploads/natural/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Hàm xử lý upload từng ảnh
    function handleUpload($fileKey, $oldImage, $uploadDir) {
        if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES[$fileKey]['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (in_array($ext, $allowed)) {
                // Xóa ảnh cũ nếu có
                if (!empty($oldImage) && file_exists($uploadDir . $oldImage)) {
                    @unlink($uploadDir . $oldImage);
                }
                $newName = time() . '_' . rand(100, 999) . '_' . $fileKey . '.' . $ext;
                move_uploaded_file($_FILES[$fileKey]['tmp_name'], $uploadDir . $newName);
                return $newName;
            }
        }
        return $oldImage;
    }

    $image1 = handleUpload('image1', $image1, $uploadDir);
    $image2 = handleUpload('image2', $image2, $uploadDir);
    $image3 = handleUpload('image3', $image3, $uploadDir);

    // Cập nhật CSDL
    try {
        $sql = "UPDATE natural_conditions SET 
                    title = :title,
                    location = :location,
                    terrain = :terrain,
                    climate = :climate,
                    hydrology = :hydrology,
                    resources = :resources,
                    environment = :environment,
                    image1 = :image1,
                    image2 = :image2,
                    image3 = :image3,
                    updated_at = NOW()
                WHERE id = 1";

        $updateStmt = $conn->prepare($sql);
        $updateStmt->execute([
            ':title'       => $title,
            ':location'    => $location,
            ':terrain'     => $terrain,
            ':climate'     => $climate,
            ':hydrology'   => $hydrology,
            ':resources'   => $resources,
            ':environment' => $environment,
            ':image1'      => $image1,
            ':image2'      => $image2,
            ':image3'      => $image3
        ]);

        $message = "Cập nhật thông tin Điều kiện tự nhiên thành công!";
        $messageType = "success";

        // Tải lại dữ liệu mới sau khi lưu
        $stmt->execute();
        $natural = $stmt->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $message = "Lỗi khi lưu dữ liệu: " . $e->getMessage();
        $messageType = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Điều kiện tự nhiên - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; color: #333; }
        .main-content { padding: 30px; }
        .card { border: none; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.05); }
        .card-header { background-color: #fff; border-bottom: 1px solid #edf2f7; font-weight: 600; font-size: 1.05rem; }
        .img-preview { width: 100%; height: 160px; object-fit: cover; border-radius: 6px; border: 1px solid #dee2e6; }
    </style>
</head>
<body>

    <!-- Header dùng đường dẫn chuẩn -->
    <?php if(file_exists("../includes/header.php")) require_once "../includes/header.php"; ?>

    <div class="container-fluid">
        <div class="row">
            
            <!-- Sidebar nằm gọn bên trong .row -->
            <?php if(file_exists("../includes/sidebar.php")) require_once "../includes/sidebar.php"; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 main-content">
                
                <!-- Tiêu đề trang -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold text-primary mb-1">
                            <i class="bi bi-tree-fill me-2"></i>Quản lý Điều kiện tự nhiên
                        </h3>
                        <p class="text-muted small mb-0">Cập nhật thông tin địa lý, khí hậu và hình ảnh hiển thị ngoài trang chủ.</p>
                    </div>
                   
                </div>

                <!-- Thông báo -->
                <?php if ($message): ?>
                    <div class="alert alert-<?= $messageType ?> alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-<?= $messageType == 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?> me-2"></i>
                        <?= $message ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row g-4">
                        
                        <!-- CỘT TRÁI: NỘI DUNG VĂN BẢN -->
                        <div class="col-lg-8">
                            <div class="card mb-4">
                                <div class="card-header text-primary">
                                    <i class="bi bi-pencil-square me-2"></i>Thông tin chi tiết
                                </div>
                                <div class="card-body">
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Tiêu đề trang</label>
                                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($natural['title']) ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-geo-alt-fill text-danger me-1"></i> Vị trí địa lý
                                        </label>
                                        <textarea name="location" class="form-control" rows="4"><?= htmlspecialchars($natural['location']) ?></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-image-fill text-primary me-1"></i> Địa hình
                                        </label>
                                        <textarea name="terrain" class="form-control" rows="4"><?= htmlspecialchars($natural['terrain']) ?></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-cloud-sun-fill text-warning me-1"></i> Khí hậu
                                        </label>
                                        <textarea name="climate" class="form-control" rows="4"><?= htmlspecialchars($natural['climate']) ?></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-water text-info me-1"></i> Thủy văn
                                        </label>
                                        <textarea name="hydrology" class="form-control" rows="4"><?= htmlspecialchars($natural['hydrology']) ?></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-tree-fill text-success me-1"></i> Tài nguyên thiên nhiên
                                        </label>
                                        <textarea name="resources" class="form-control" rows="4"><?= htmlspecialchars($natural['resources']) ?></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-globe-asia-australia text-secondary me-1"></i> Môi trường
                                        </label>
                                        <textarea name="environment" class="form-control" rows="4"><?= htmlspecialchars($natural['environment']) ?></textarea>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- CỘT PHẢI: HÌNH ẢNH THƯ VIỆN & NÚT LƯU -->
                        <div class="col-lg-4">
                            
                            <div class="card mb-4">
                                <div class="card-header text-primary">
                                    <i class="bi bi-images me-2"></i>Thư viện ảnh thiên nhiên
                                </div>
                                <div class="card-body">
                                    
                                    <!-- Ảnh 1 -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold small">Hình ảnh 1</label>
                                        <?php if (!empty($natural['image1'])): ?>
                                            <div class="mb-2">
                                                <img src="../../uploads/natural/<?= htmlspecialchars($natural['image1']) ?>" class="img-preview">
                                            </div>
                                        <?php endif; ?>
                                        <input type="file" name="image1" class="form-control form-control-sm" accept="image/*">
                                    </div>

                                    <!-- Ảnh 2 -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold small">Hình ảnh 2</label>
                                        <?php if (!empty($natural['image2'])): ?>
                                            <div class="mb-2">
                                                <img src="../../uploads/natural/<?= htmlspecialchars($natural['image2']) ?>" class="img-preview">
                                            </div>
                                        <?php endif; ?>
                                        <input type="file" name="image2" class="form-control form-control-sm" accept="image/*">
                                    </div>

                                    <!-- Ảnh 3 -->
                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">Hình ảnh 3</label>
                                        <?php if (!empty($natural['image3'])): ?>
                                            <div class="mb-2">
                                                <img src="../../uploads/natural/<?= htmlspecialchars($natural['image3']) ?>" class="img-preview">
                                            </div>
                                        <?php endif; ?>
                                        <input type="file" name="image3" class="form-control form-control-sm" accept="image/*">
                                    </div>

                                </div>
                            </div>

                            <!-- Thao tác Lưu -->
                            <div class="card">
                                <div class="card-body">
                                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                                        <i class="bi bi-floppy-fill me-2"></i>LƯU THAY ĐỔI
                                    </button>
                                </div>
                            </div>

                        </div>

                    </div>
                </form>

            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>