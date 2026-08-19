<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Kết nối CSDL (Lùi 2 cấp thư mục ra gốc dự án)
require_once __DIR__ . '/../../config/database.php';

$db = new Database();
$conn = $db->connect();

$message = "";
$messageType = "";

/*=========================================
1. LẤY NỘI DUNG CHUNG KINH TẾ - XÃ HỘI (ID = 1)
==========================================*/
$stmt = $conn->prepare("SELECT * FROM economy_social WHERE id = 1 LIMIT 1");
$stmt->execute();
$economy = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$economy) {
    $conn->exec("INSERT INTO economy_social (id, title) VALUES (1, 'Kinh tế - Xã hội')");
    $stmt->execute();
    $economy = $stmt->fetch(PDO::FETCH_ASSOC);
}

/*=========================================
2. XỬ LÝ THÊM / SỬA / XÓA THỐNG KÊ THEO NĂM
==========================================*/
// Xóa số liệu thống kê
if (isset($_GET['action']) && $_GET['action'] === 'delete_stat' && !empty($_GET['stat_id'])) {
    $stat_id = (int)$_GET['stat_id'];
    $delStmt = $conn->prepare("DELETE FROM economy_statistics WHERE id = :id");
    if ($delStmt->execute([':id' => $stat_id])) {
        $message = "Đã xóa bản ghi thống kê thành công!";
        $messageType = "success";
    }
}

// Thêm mới hoặc Cập nhật số liệu thống kê năm
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_statistic'])) {
    $stat_id = (int)($_POST['stat_id'] ?? 0);
    $year = (int)$_POST['year'];
    $agri = (float)$_POST['agriculture_percent'];
    $ind = (float)$_POST['industry_percent'];
    $com = (float)$_POST['commerce_percent'];
    $serv = (float)$_POST['services_percent'];
    $income = (float)$_POST['income'];
    $note = trim($_POST['note'] ?? '');

    try {
        if ($stat_id > 0) {
            $sqlStat = "UPDATE economy_statistics SET 
                        year = :year, agriculture_percent = :agri, industry_percent = :ind, 
                        commerce_percent = :com, services_percent = :serv, income = :income, note = :note 
                        WHERE id = :id";
            $stmtStat = $conn->prepare($sqlStat);
            $stmtStat->execute([
                ':year' => $year, ':agri' => $agri, ':ind' => $ind, 
                ':com' => $com, ':serv' => $serv, ':income' => $income, 
                ':note' => $note, ':id' => $stat_id
            ]);
            $message = "Đã cập nhật thống kê năm $year thành công!";
        } else {
            $sqlStat = "INSERT INTO economy_statistics (year, agriculture_percent, industry_percent, commerce_percent, services_percent, income, note, created_at) 
                        VALUES (:year, :agri, :ind, :com, :serv, :income, :note, NOW())";
            $stmtStat = $conn->prepare($sqlStat);
            $stmtStat->execute([
                ':year' => $year, ':agri' => $agri, ':ind' => $ind, 
                ':com' => $com, ':serv' => $serv, ':income' => $income, ':note' => $note
            ]);
            $message = "Đã thêm mới thống kê năm $year thành công!";
        }
        $messageType = "success";
    } catch (PDOException $e) {
        $message = "Lỗi thao tác thống kê: " . $e->getMessage();
        $messageType = "danger";
    }
}

/*=========================================
3. XỬ LÝ LƯU NỘI DUNG CHUNG (FORM CHÍNH)
==========================================*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_economy_content'])) {
    $title           = trim($_POST['title'] ?? '');
    $agriculture     = trim($_POST['agriculture'] ?? '');
    $industry        = trim($_POST['industry'] ?? '');
    $commerce        = trim($_POST['commerce'] ?? '');
    $services        = trim($_POST['services'] ?? '');
    $economy_note    = trim($_POST['economy_note'] ?? '');
    $population      = trim($_POST['population'] ?? '');
    $education       = trim($_POST['education'] ?? '');
    $healthcare      = trim($_POST['healthcare'] ?? '');
    $culture         = trim($_POST['culture'] ?? '');
    $employment      = trim($_POST['employment'] ?? '');
    $social_security = trim($_POST['social_security'] ?? '');
    $security        = trim($_POST['security'] ?? '');
    $environment     = trim($_POST['environment'] ?? '');

    $image1 = $economy['image1'];
    $image2 = $economy['image2'];
    $image3 = $economy['image3'];

    $uploadDir = __DIR__ . '/../../uploads/economy_social/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    function handleUpload($fileKey, $oldImage, $uploadDir) {
        if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES[$fileKey]['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (in_array($ext, $allowed)) {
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

    try {
        $sql = "UPDATE economy_social SET 
                    title = :title, agriculture = :agriculture, industry = :industry,
                    commerce = :commerce, services = :services, economy_note = :economy_note,
                    population = :population, education = :education, healthcare = :healthcare,
                    culture = :culture, employment = :employment, social_security = :social_security,
                    security = :security, environment = :environment,
                    image1 = :image1, image2 = :image2, image3 = :image3
                WHERE id = 1";

        $updateStmt = $conn->prepare($sql);
        $updateStmt->execute([
            ':title'           => $title,
            ':agriculture'     => $agriculture,
            ':industry'        => $industry,
            ':commerce'        => $commerce,
            ':services'        => $services,
            ':economy_note'    => $economy_note,
            ':population'      => $population,
            ':education'       => $education,
            ':healthcare'      => $healthcare,
            ':culture'         => $culture,
            ':employment'      => $employment,
            ':social_security' => $social_security,
            ':security'        => $security,
            ':environment'     => $environment,
            ':image1'          => $image1,
            ':image2'          => $image2,
            ':image3'          => $image3
        ]);

        $message = "Đã lưu cập nhật nội dung Kinh tế - Xã hội!";
        $messageType = "success";

        $stmt->execute();
        $economy = $stmt->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $message = "Lỗi khi lưu dữ liệu: " . $e->getMessage();
        $messageType = "danger";
    }
}

// Lấy danh sách số liệu thống kê
$stmtStats = $conn->prepare("SELECT * FROM economy_statistics ORDER BY year DESC");
$stmtStats->execute();
$statistics = $stmtStats->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Kinh tế - Xã hội - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; color: #333; }
        .main-content { padding: 30px; }
        .card { border: none; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.05); }
        .card-header { font-weight: 600; font-size: 1rem; }
        .img-preview { width: 100%; height: 140px; object-fit: cover; border-radius: 6px; border: 1px solid #dee2e6; }
        .nav-tabs .nav-link { color: #495057; font-weight: 600; }
        .nav-tabs .nav-link.active { color: #0d6efd; border-bottom: 3px solid #0d6efd; }
    </style>
</head>
<body>

    <?php if(file_exists("../includes/header.php")) require_once "../includes/header.php"; ?>

    <div class="container-fluid">
        <div class="row">
            
            <?php if(file_exists("../includes/sidebar.php")) require_once "../includes/sidebar.php"; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 main-content">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold text-primary mb-1">
                            <i class="bi bi-bar-chart-line-fill me-2"></i>Quản lý Kinh tế - Xã hội
                        </h3>
                        <p class="text-muted small mb-0">Cập nhật thông tin chi tiết, báo cáo đánh giá và dữ liệu biểu đồ thống kê theo năm.</p>
                    </div>
                    <a href="../../economy_social.php" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-eye-fill me-1"></i> Xem trang ngoài
                    </a>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-<?= $messageType ?> alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-<?= $messageType == 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?> me-2"></i>
                        <?= $message ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Tab chuyển đổi Quản lý Nội dung vs Số liệu Thống kê -->
                <ul class="nav nav-tabs mb-4" id="economyTab" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" id="content-tab" data-bs-toggle="tab" data-bs-target="#content-pane" type="button">
                            <i class="bi bi-file-text-fill me-1"></i> Nội dung báo cáo & Dữ liệu
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="stat-tab" data-bs-toggle="tab" data-bs-target="#stat-pane" type="button">
                            <i class="bi bi-pie-chart-fill me-1"></i> Quản lý Số liệu Thống kê theo năm
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="economyTabContent">
                    
                    <!-- TAB 1: CẬP NHẬT NỘI DUNG CHÍNH -->
                    <div class="tab-pane fade show active" id="content-pane" role="tabpanel">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="submit_economy_content" value="1">
                            <div class="row g-4">
                                
                                <div class="col-lg-8">
                                    <!-- Khối Kinh Tế -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-success text-white">
                                            <i class="bi bi-graph-up me-2"></i>Lĩnh vực Kinh tế
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Tiêu đề trang</label>
                                                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($economy['title']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Nông nghiệp</label>
                                                <textarea name="agriculture" class="form-control" rows="3"><?= htmlspecialchars($economy['agriculture']) ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Công nghiệp</label>
                                                <textarea name="industry" class="form-control" rows="3"><?= htmlspecialchars($economy['industry']) ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Thương mại</label>
                                                <textarea name="commerce" class="form-control" rows="3"><?= htmlspecialchars($economy['commerce']) ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Dịch vụ</label>
                                                <textarea name="services" class="form-control" rows="3"><?= htmlspecialchars($economy['services']) ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold text-success">Đánh giá chung Kinh tế</label>
                                                <textarea name="economy_note" class="form-control" rows="3"><?= htmlspecialchars($economy['economy_note']) ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Khối Xã Hội -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-primary text-white">
                                            <i class="bi bi-people-fill me-2"></i>Lĩnh vực Xã hội
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Dân số</label>
                                                <textarea name="population" class="form-control" rows="3"><?= htmlspecialchars($economy['population']) ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Giáo dục</label>
                                                <textarea name="education" class="form-control" rows="3"><?= htmlspecialchars($economy['education']) ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Y tế</label>
                                                <textarea name="healthcare" class="form-control" rows="3"><?= htmlspecialchars($economy['healthcare']) ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Văn hóa</label>
                                                <textarea name="culture" class="form-control" rows="3"><?= htmlspecialchars($economy['culture']) ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Lao động - Việc làm</label>
                                                <textarea name="employment" class="form-control" rows="3"><?= htmlspecialchars($economy['employment']) ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">An sinh xã hội</label>
                                                <textarea name="social_security" class="form-control" rows="3"><?= htmlspecialchars($economy['social_security']) ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Quốc phòng - An ninh</label>
                                                <textarea name="security" class="form-control" rows="3"><?= htmlspecialchars($economy['security']) ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Môi trường</label>
                                                <textarea name="environment" class="form-control" rows="3"><?= htmlspecialchars($economy['environment']) ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Cột Phải: Thư viện ảnh & Thao tác -->
                                <div class="col-lg-4">
                                    <div class="card mb-4">
                                        <div class="card-header bg-dark text-white">
                                            <i class="bi bi-images me-2"></i>Thư viện ảnh minh họa
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Ảnh 1</label>
                                                <?php if (!empty($economy['image1'])): ?>
                                                    <img src="../../uploads/economy_social/<?= htmlspecialchars($economy['image1']) ?>" class="img-preview mb-2">
                                                <?php endif; ?>
                                                <input type="file" name="image1" class="form-control form-control-sm" accept="image/*">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Ảnh 2</label>
                                                <?php if (!empty($economy['image2'])): ?>
                                                    <img src="../../uploads/economy_social/<?= htmlspecialchars($economy['image2']) ?>" class="img-preview mb-2">
                                                <?php endif; ?>
                                                <input type="file" name="image2" class="form-control form-control-sm" accept="image/*">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Ảnh 3</label>
                                                <?php if (!empty($economy['image3'])): ?>
                                                    <img src="../../uploads/economy_social/<?= htmlspecialchars($economy['image3']) ?>" class="img-preview mb-2">
                                                <?php endif; ?>
                                                <input type="file" name="image3" class="form-control form-control-sm" accept="image/*">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card sticky-top" style="top: 20px;">
                                        <div class="card-body">
                                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                                                <i class="bi bi-floppy-fill me-2"></i>LƯU CẬP NHẬT
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>

                    <!-- TAB 2: QUẢN LÝ SỐ LIỆU THỐNG KÊ (BIỂU ĐỒ) -->
                    <div class="tab-pane fade" id="stat-pane" role="tabpanel">
                        <div class="row">
                            <!-- Form nhập liệu Thống kê -->
                            <div class="col-lg-4">
                                <div class="card mb-4">
                                    <div class="card-header bg-info text-white">
                                        <i class="bi bi-plus-circle-fill me-1"></i> Nhập/Sửa số liệu theo năm
                                    </div>
                                    <div class="card-body">
                                        <form action="" method="POST" id="formStatistic">
                                            <input type="hidden" name="submit_statistic" value="1">
                                            <input type="hidden" name="stat_id" id="stat_id" value="0">

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Năm thống kê</label>
                                                <input type="number" name="year" id="stat_year" class="form-control" value="<?= date('Y') ?>" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small">Nông nghiệp (%)</label>
                                                <input type="number" step="0.01" name="agriculture_percent" id="stat_agri" class="form-control form-control-sm" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small">Công nghiệp (%)</label>
                                                <input type="number" step="0.01" name="industry_percent" id="stat_ind" class="form-control form-control-sm" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small">Thương mại (%)</label>
                                                <input type="number" step="0.01" name="commerce_percent" id="stat_com" class="form-control form-control-sm" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small">Dịch vụ (%)</label>
                                                <input type="number" step="0.01" name="services_percent" id="stat_serv" class="form-control form-control-sm" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold text-primary">Thu nhập bình quân (Triệu VNĐ)</label>
                                                <input type="number" step="0.1" name="income" id="stat_income" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small">Báo cáo / Ghi chú năm</label>
                                                <textarea name="note" id="stat_note" class="form-control" rows="3"></textarea>
                                            </div>

                                            <div class="d-flex gap-2">
                                                <button type="submit" class="btn btn-success flex-grow-1">
                                                    <i class="bi bi-save me-1"></i> Lưu số liệu
                                                </button>
                                                <button type="button" onclick="resetStatForm()" class="btn btn-secondary">Hủy</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Bảng Danh sách thống kê -->
                            <div class="col-lg-8">
                                <div class="card">
                                    <div class="card-header bg-dark text-white">
                                        <i class="bi bi-table me-2"></i>Lịch sử số liệu các năm
                                    </div>
                                    <div class="card-body p-0 table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Năm</th>
                                                    <th>Nông nghiệp</th>
                                                    <th>Công nghiệp</th>
                                                    <th>Thương mại</th>
                                                    <th>Dịch vụ</th>
                                                    <th>Thu nhập</th>
                                                    <th text-end>Thao tác</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($statistics as $s): ?>
                                                    <tr>
                                                        <td><strong class="text-primary"><?= $s['year'] ?></strong></td>
                                                        <td><?= $s['agriculture_percent'] ?>%</td>
                                                        <td><?= $s['industry_percent'] ?>%</td>
                                                        <td><?= $s['commerce_percent'] ?>%</td>
                                                        <td><?= $s['services_percent'] ?>%</td>
                                                        <td class="fw-bold"><?= number_format($s['income'], 1) ?> tr</td>
                                                        <td>
                                                            <button class="btn btn-warning btn-sm me-1" onclick='editStat(<?= json_encode($s) ?>)'>
                                                                <i class="bi bi-pencil-square"></i>
                                                            </button>
                                                            <a href="?action=delete_stat&stat_id=<?= $s['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa số liệu năm <?= $s['year'] ?>?')">
                                                                <i class="bi bi-trash"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                                <?php if (empty($statistics)): ?>
                                                    <tr><td colspan="7" class="text-center py-3 text-muted">Chưa có số liệu thống kê nào</td></tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editStat(data) {
            document.getElementById('stat_id').value = data.id;
            document.getElementById('stat_year').value = data.year;
            document.getElementById('stat_agri').value = data.agriculture_percent;
            document.getElementById('stat_ind').value = data.industry_percent;
            document.getElementById('stat_com').value = data.commerce_percent;
            document.getElementById('stat_serv').value = data.services_percent;
            document.getElementById('stat_income').value = data.income;
            document.getElementById('stat_note').value = data.note;
        }

        function resetStatForm() {
            document.getElementById('stat_id').value = 0;
            document.getElementById('formStatistic').reset();
        }
    </script>
</body>
</html>