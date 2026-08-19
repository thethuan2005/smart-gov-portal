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

/*====================================
LẤY DỮ LIỆU
====================================*/
$stmt = $conn->prepare("SELECT * FROM about WHERE id=1");
$stmt->execute();
$about = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT * FROM statistics WHERE id=1");
$stmt->execute();
$statistics = $stmt->fetch(PDO::FETCH_ASSOC);

/*====================================
NẾU CHƯA CÓ DỮ LIỆU THÌ TẠO
====================================*/
if (!$about) {
    $conn->exec("INSERT INTO about(id) VALUES(1)");
    $stmt = $conn->prepare("SELECT * FROM about WHERE id=1");
    $stmt->execute();
    $about = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$statistics) {
    $conn->exec("INSERT INTO statistics(id) VALUES(1)");
    $stmt = $conn->prepare("SELECT * FROM statistics WHERE id=1");
    $stmt->execute();
    $statistics = $stmt->fetch(PDO::FETCH_ASSOC);
}

/*====================================
LƯU DỮ LIỆU
====================================*/
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    /*=====================
    ABOUT
    =====================*/
    $title               = trim($_POST['title'] ?? '');
    $breadcrumb          = trim($_POST['breadcrumb'] ?? '');
    $overview            = trim($_POST['overview'] ?? '');
    $history             = trim($_POST['history'] ?? '');
    $mission             = trim($_POST['mission'] ?? '');
    $vision              = trim($_POST['vision'] ?? '');
    $core_values         = trim($_POST['core_values'] ?? '');
    $development        = trim($_POST['development'] ?? '');
    $administrative_code = trim($_POST['administrative_code'] ?? '');
    $established_year   = trim($_POST['established_year'] ?? '');

    /*=====================
    STATISTICS
    =====================*/
    $population      = trim($_POST['population'] ?? '');
    $households      = trim($_POST['households'] ?? '');
    $area            = trim($_POST['area'] ?? '');
    $villages        = trim($_POST['villages'] ?? '');
    $organizations   = trim($_POST['organizations'] ?? '');
    $schools         = trim($_POST['schools'] ?? '');
    $medical_centers = trim($_POST['medical_centers'] ?? '');
    $last_update     = $_POST['last_update'] ?? date("Y-m-d");

    /*=====================
    ẢNH CŨ
    =====================*/
    $banner_image = $about['banner_image'] ?? '';
    $image1       = $about['image1'] ?? '';
    $image2       = $about['image2'] ?? '';
    $image3       = $about['image3'] ?? '';

    /*=====================
    UPLOAD BANNER (Có xóa ảnh cũ)
    =====================*/
    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] == 0) {
        $folder = "../../uploads/banner/";
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }
        
        // Xóa banner cũ
        if (!empty($banner_image) && file_exists($folder . $banner_image)) {
            @unlink($folder . $banner_image);
        }

        $name = time() . "_" . basename($_FILES['banner_image']['name']);
        move_uploaded_file($_FILES['banner_image']['tmp_name'], $folder . $name);
        $banner_image = $name;
    }

    /*=====================
    UPLOAD GALLERY IMAGES
    =====================*/
    $aboutFolder = "../../uploads/about/";
    if (!is_dir($aboutFolder)) {
        mkdir($aboutFolder, 0777, true);
    }

    // Image 1
    if (isset($_FILES['image1']) && $_FILES['image1']['error'] == 0) {
        if (!empty($image1) && file_exists($aboutFolder . $image1)) { @unlink($aboutFolder . $image1); }
        $name = time() . "_1_" . basename($_FILES['image1']['name']);
        move_uploaded_file($_FILES['image1']['tmp_name'], $aboutFolder . $name);
        $image1 = $name;
    }

    // Image 2
    if (isset($_FILES['image2']) && $_FILES['image2']['error'] == 0) {
        if (!empty($image2) && file_exists($aboutFolder . $image2)) { @unlink($aboutFolder . $image2); }
        $name = time() . "_2_" . basename($_FILES['image2']['name']);
        move_uploaded_file($_FILES['image2']['tmp_name'], $aboutFolder . $name);
        $image2 = $name;
    }

    // Image 3
    if (isset($_FILES['image3']) && $_FILES['image3']['error'] == 0) {
        if (!empty($image3) && file_exists($aboutFolder . $image3)) { @unlink($aboutFolder . $image3); }
        $name = time() . "_3_" . basename($_FILES['image3']['name']);
        move_uploaded_file($_FILES['image3']['tmp_name'], $aboutFolder . $name);
        $image3 = $name;
    }

    /*=====================
    UPDATE ABOUT
    =====================*/
    $sql = "UPDATE about SET
            title=?,
            breadcrumb=?,
            banner_image=?,
            overview=?,
            history=?,
            mission=?,
            vision=?,
            core_values=?,
            development=?,
            administrative_code=?,
            established_year=?,
            image1=?,
            image2=?,
            image3=?
            WHERE id=1";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $title,
        $breadcrumb,
        $banner_image,
        $overview,
        $history,
        $mission,
        $vision,
        $core_values,
        $development,
        $administrative_code,
        $established_year,
        $image1,
        $image2,
        $image3
    ]);

    /*=====================
    UPDATE STATISTICS
    =====================*/
    $sql = "UPDATE statistics SET
            population=?,
            households=?,
            area=?,
            villages=?,
            organizations=?,
            schools=?,
            medical_centers=?,
            last_update=?
            WHERE id=1";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $population,
        $households,
        $area,
        $villages,
        $organizations,
        $schools,
        $medical_centers,
        $last_update
    ]);

    // Redirect chính xác về trang hiện tại
    header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý Giới thiệu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/about.css">
</head>

<body>

<?php if (file_exists("../includes/sidebar.php")) require_once "../includes/sidebar.php"; ?>

<div class="main">

<?php if (file_exists("../includes/header.php")) require_once "../includes/header.php"; ?>

<div class="content p-4">

    <?php if (isset($_GET["success"])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            Cập nhật dữ liệu thành công.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-primary">
                    <i class="bi bi-building-fill me-2"></i>Quản lý Giới thiệu
                </h2>
                <p class="text-muted mb-0">Quản lý nội dung trang giới thiệu địa phương.</p>
            </div>

            <button type="submit" class="btn btn-primary px-4 py-2">
                <i class="bi bi-floppy-fill me-1"></i> Lưu dữ liệu
            </button>
        </div>

        <!-- THÔNG TIN CHUNG -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-info-circle me-1"></i> Thông tin chung
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Tiêu đề trang</label>
                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($about['title'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Ảnh Banner</label>
                    <?php if (!empty($about['banner_image'])): ?>
                        <div class="mb-2">
                            <img src="../../uploads/banner/<?= htmlspecialchars($about['banner_image']) ?>" class="img-fluid rounded border" style="max-height: 200px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="banner_image" class="form-control" accept="image/*">
                </div>
            </div>
        </div>

        <!-- NỘI DUNG GIỚI THIỆU -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-file-earmark-text me-1"></i> Nội dung giới thiệu
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Tổng quan</label>
                    <textarea name="overview" rows="4" class="form-control"><?= htmlspecialchars($about['overview'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Lịch sử hình thành</label>
                    <textarea name="history" rows="4" class="form-control"><?= htmlspecialchars($about['history'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Sứ mệnh</label>
                    <textarea name="mission" rows="3" class="form-control"><?= htmlspecialchars($about['mission'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Tầm nhìn</label>
                    <textarea name="vision" rows="3" class="form-control"><?= htmlspecialchars($about['vision'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Giá trị cốt lõi</label>
                    <textarea name="core_values" rows="3" class="form-control"><?= htmlspecialchars($about['core_values'] ?? '') ?></textarea>
                </div>

                <div class="mb-0">
                    <label class="form-label fw-bold">Định hướng phát triển</label>
                    <textarea name="development" rows="4" class="form-control"><?= htmlspecialchars($about['development'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <!-- THÔNG TIN HÀNH CHÍNH -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-card-list me-1"></i> Thông tin hành chính
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Mã hành chính</label>
                        <input type="text" name="administrative_code" class="form-control" value="<?= htmlspecialchars($about['administrative_code'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Năm thành lập</label>
                        <input type="text" name="established_year" class="form-control" value="<?= htmlspecialchars($about['established_year'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- THỐNG KÊ ĐỊA PHƯƠNG -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-bar-chart-fill me-1"></i> Thống kê địa phương
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Dân số</label>
                        <input type="text" name="population" class="form-control" value="<?= htmlspecialchars($statistics['population'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Số hộ dân</label>
                        <input type="text" name="households" class="form-control" value="<?= htmlspecialchars($statistics['households'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Diện tích</label>
                        <input type="text" name="area" class="form-control" value="<?= htmlspecialchars($statistics['area'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Số ấp</label>
                        <input type="text" name="villages" class="form-control" value="<?= htmlspecialchars($statistics['villages'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Đơn vị trực thuộc</label>
                        <input type="text" name="organizations" class="form-control" value="<?= htmlspecialchars($statistics['organizations'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Trường học</label>
                        <input type="text" name="schools" class="form-control" value="<?= htmlspecialchars($statistics['schools'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Cơ sở y tế</label>
                        <input type="text" name="medical_centers" class="form-control" value="<?= htmlspecialchars($statistics['medical_centers'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Ngày cập nhật</label>
                        <input type="date" name="last_update" class="form-control" required value="<?= htmlspecialchars($statistics['last_update'] ?? date('Y-m-d')) ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- THƯ VIỆN ẢNH (MỞ LẠI VÀ CHUẨN HÓA) -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-images me-1"></i> Thư viện ảnh minh họa
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Ảnh 1</label>
                        <?php if (!empty($about['image1'])): ?>
                            <img src="../../uploads/about/<?= htmlspecialchars($about['image1']) ?>" class="img-fluid rounded border mb-2 d-block" style="height: 120px; width: 100%; object-fit: cover;">
                        <?php endif; ?>
                        <input type="file" name="image1" class="form-control form-control-sm" accept="image/*">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Ảnh 2</label>
                        <?php if (!empty($about['image2'])): ?>
                            <img src="../../uploads/about/<?= htmlspecialchars($about['image2']) ?>" class="img-fluid rounded border mb-2 d-block" style="height: 120px; width: 100%; object-fit: cover;">
                        <?php endif; ?>
                        <input type="file" name="image2" class="form-control form-control-sm" accept="image/*">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Ảnh 3</label>
                        <?php if (!empty($about['image3'])): ?>
                            <img src="../../uploads/about/<?= htmlspecialchars($about['image3']) ?>" class="img-fluid rounded border mb-2 d-block" style="height: 120px; width: 100%; object-fit: cover;">
                        <?php endif; ?>
                        <input type="file" name="image3" class="form-control form-control-sm" accept="image/*">
                    </div>
                </div>
            </div>
        </div>

    </form>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>