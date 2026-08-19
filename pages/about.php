<?php
$pageTitle = "Giới thiệu chung";

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

/*
|--------------------------------------------------------------------------
| 1. LẤY CÀI ĐẶT WEBSITE
|--------------------------------------------------------------------------
*/
$stmt = $conn->query("SELECT * FROM website_settings LIMIT 1");
$setting = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

/*
|--------------------------------------------------------------------------
| 2. LẤY NỘI DUNG GIỚI THIỆU
|--------------------------------------------------------------------------
*/
$stmt = $conn->query("SELECT * FROM about WHERE id = 1 LIMIT 1");
$about = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

/*
|--------------------------------------------------------------------------
| 3. LẤY THỐNG KÊ ĐỊA PHƯƠNG
|--------------------------------------------------------------------------
*/
$stmt = $conn->query("SELECT * FROM statistics WHERE id = 1 LIMIT 1");
$statistics = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

require_once "../includes/header.php";
require_once "../includes/navbar.php";

// Xử lý đường dẫn ảnh Banner
$bannerUrl = "../public/images/default-banner.jpg"; // Ảnh mặc định nếu chưa upload
if (!empty($about['banner_image']) && file_exists("../uploads/banner/" . $about['banner_image'])) {
    $bannerUrl = "../uploads/banner/" . $about['banner_image'];
}
?>

<link rel="stylesheet" href="../public/css/about.css">

<!-- BANNER TRANG GIỚI THIỆU -->
<section class="page-banner position-relative text-white text-center py-5" 
         style="background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)), url('<?= htmlspecialchars($bannerUrl) ?>') center/cover no-repeat; min-height: 220px;">
    <div class="container h-100 d-flex flex-column justify-content-center align-items-center">
        <h1 class="fw-bold mb-2">
            <?= htmlspecialchars($about['title'] ?? 'Giới thiệu chung') ?>
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0 text-white-50 small">
                <li class="breadcrumb-item"><a href="../index.php" class="text-white text-decoration-none">Trang chủ</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Giới thiệu</li>
            </ol>
        </nav>
    </div>
</section>

<!-- NỘI DUNG CHÍNH GIỚI THIỆU -->
<section class="about-page py-5">
    <div class="container">
        <div class="row g-4">

            <!-- CỘT TRÁI: NỘI DUNG BÁO CÁO -->
            <div class="col-lg-8">
                
                <!-- Tổng quan -->
                <?php if (!empty($about['overview'])): ?>
                <div class="content-card mb-4">
                    <h2 class="card-title text-primary fw-bold mb-3">
                        <i class="bi bi-info-circle-fill me-2"></i>Tổng quan
                    </h2>
                    <p class="lh-base">
                        <?= nl2br(htmlspecialchars($about['overview'])) ?>
                    </p>

                    <!-- Thư viện Ảnh minh họa (nếu có) -->
                    <?php if (!empty($about['image1'])): ?>
                        <div class="my-3">
                            <img src="../uploads/about/<?= htmlspecialchars($about['image1']) ?>" 
                                 class="img-fluid rounded shadow-sm w-100" 
                                 style="max-height: 420px; object-fit: cover;" 
                                 alt="Ảnh minh họa">
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Lịch sử hình thành -->
                <?php if (!empty($about['history'])): ?>
                <div class="content-card mb-4">
                    <h2 class="card-title text-primary fw-bold mb-3">
                        <i class="bi bi-journal-bookmark-fill me-2"></i>Lịch sử hình thành
                    </h2>
                    <p class="lh-base">
                        <?= nl2br(htmlspecialchars($about['history'])) ?>
                    </p>
                </div>
                <?php endif; ?>

                <!-- Sứ mệnh -->
                <?php if (!empty($about['mission'])): ?>
                <div class="content-card mb-4">
                    <h2 class="card-title text-primary fw-bold mb-3">
                        <i class="bi bi-flag-fill me-2"></i>Sứ mệnh
                    </h2>
                    <p class="lh-base">
                        <?= nl2br(htmlspecialchars($about['mission'])) ?>
                    </p>
                </div>
                <?php endif; ?>

                <!-- Tầm nhìn -->
                <?php if (!empty($about['vision'])): ?>
                <div class="content-card mb-4">
                    <h2 class="card-title text-primary fw-bold mb-3">
                        <i class="bi bi-eye-fill me-2"></i>Tầm nhìn
                    </h2>
                    <p class="lh-base">
                        <?= nl2br(htmlspecialchars($about['vision'])) ?>
                    </p>
                </div>
                <?php endif; ?>

                <!-- Giá trị cốt lõi -->
                <?php if (!empty($about['core_values'])): ?>
                <div class="content-card mb-4">
                    <h2 class="card-title text-primary fw-bold mb-3">
                        <i class="bi bi-gem me-2"></i>Giá trị cốt lõi
                    </h2>
                    <p class="lh-base">
                        <?= nl2br(htmlspecialchars($about['core_values'])) ?>
                    </p>
                </div>
                <?php endif; ?>

                <!-- Định hướng phát triển -->
                <?php if (!empty($about['development'])): ?>
                <div class="content-card mb-4">
                    <h2 class="card-title text-primary fw-bold mb-3">
                        <i class="bi bi-graph-up-arrow me-2"></i>Định hướng phát triển
                    </h2>
                    <p class="lh-base">
                        <?= nl2br(htmlspecialchars($about['development'])) ?>
                    </p>
                </div>
                <?php endif; ?>

            </div>

            <!-- CỘT PHẢI: SIDEBAR THÔNG TIN NHANH -->
            <div class="col-lg-4">

                <!-- 1. Thông tin hành chính & Số liệu -->
                <div class="sidebar-card card border-0 shadow-sm p-3 mb-4">
                    <h3 class="card-title h5 border-bottom pb-2 text-primary fw-bold">
                        <i class="bi bi-bar-chart-line-fill me-2"></i>Thông tin nhanh
                    </h3>
                    <ul class="list-group list-group-flush info-list">
                        <?php if (!empty($about['administrative_code'])): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Mã hành chính:</span>
                            <strong><?= htmlspecialchars($about['administrative_code']) ?></strong>
                        </li>
                        <?php endif; ?>

                        <?php if (!empty($about['established_year'])): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Năm thành lập:</span>
                            <strong><?= htmlspecialchars($about['established_year']) ?></strong>
                        </li>
                        <?php endif; ?>

                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Dân số:</span>
                            <strong><?= htmlspecialchars($statistics['population'] ?? 'N/A') ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Diện tích:</span>
                            <strong><?= htmlspecialchars($statistics['area'] ?? 'N/A') ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Số hộ dân:</span>
                            <strong><?= htmlspecialchars($statistics['households'] ?? 'N/A') ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Số ấp / khu vực:</span>
                            <strong><?= htmlspecialchars($statistics['villages'] ?? 'N/A') ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Trường học:</span>
                            <strong><?= htmlspecialchars($statistics['schools'] ?? 'N/A') ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Trạm y tế:</span>
                            <strong><?= htmlspecialchars($statistics['medical_centers'] ?? 'N/A') ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Ngày cập nhật:</span>
                            <strong class="text-success">
                                <?= !empty($statistics['last_update']) ? date("d/m/Y", strtotime($statistics['last_update'])) : 'N/A' ?>
                            </strong>
                        </li>
                    </ul>
                </div>

                <!-- 2. Thông tin liên hệ -->
                <div class="sidebar-card card border-0 shadow-sm p-3 mb-4">
                    <h3 class="card-title h5 border-bottom pb-2 text-primary fw-bold">
                        <i class="bi bi-headset me-2"></i>Thông tin liên hệ
                    </h3>
                    <div class="contact-list mt-2">
                        <?php if (!empty($setting['site_name'])): ?>
                        <div class="contact-item d-flex align-items-start mb-2">
                            <i class="bi bi-building text-primary me-2 mt-1"></i>
                            <div><strong><?= htmlspecialchars($setting['site_name']) ?></strong></div>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($setting['address'])): ?>
                        <div class="contact-item d-flex align-items-start mb-2">
                            <i class="bi bi-geo-alt-fill text-danger me-2 mt-1"></i>
                            <div><?= htmlspecialchars($setting['address']) ?></div>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($setting['phone'])): ?>
                        <div class="contact-item d-flex align-items-center mb-2">
                            <i class="bi bi-telephone-fill text-success me-2"></i>
                            <div><?= htmlspecialchars($setting['phone']) ?></div>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($setting['email'])): ?>
                        <div class="contact-item d-flex align-items-center mb-2">
                            <i class="bi bi-envelope-fill text-warning me-2"></i>
                            <div><?= htmlspecialchars($setting['email']) ?></div>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($setting['working_time'])): ?>
                        <div class="contact-item d-flex align-items-center mb-2">
                            <i class="bi bi-clock-fill text-info me-2"></i>
                            <div><?= htmlspecialchars($setting['working_time']) ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- 3. Bản đồ Google Maps -->
                <?php if (!empty($setting['google_map'])): ?>
                <div class="sidebar-card card border-0 shadow-sm p-3 mb-4">
                    <h3 class="card-title h5 border-bottom pb-2 text-primary fw-bold">
                        <i class="bi bi-map-fill me-2"></i>Vị trí trụ sở
                    </h3>
                    <div class="mt-2">
                        <iframe src="<?= htmlspecialchars($setting['google_map']) ?>" 
                                width="100%" 
                                height="240" 
                                style="border:0; border-radius:8px" 
                                loading="lazy" 
                                allowfullscreen>
                        </iframe>
                    </div>
                </div>
                <?php endif; ?>

                <!-- 4. Liên kết Facebook -->
                <?php if (!empty($setting['facebook'])): ?>
                <div class="sidebar-card card border-0 shadow-sm p-3 text-center">
                    <h3 class="card-title h5 border-bottom pb-2 text-primary fw-bold">
                        <i class="bi bi-share-fill me-2"></i>Kết nối truyền thông
                    </h3>
                    <a href="<?= htmlspecialchars($setting['facebook']) ?>" target="_blank" class="btn btn-primary w-100 mt-2 fw-bold">
                        <i class="bi bi-facebook me-2"></i>Fanpage Facebook
                    </a>
                </div>
                <?php endif; ?>

            </div>

        </div>
    </div>
</section>

<?php require_once "../includes/footer.php"; ?>