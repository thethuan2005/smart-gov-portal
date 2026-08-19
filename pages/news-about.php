<?php
// 1. Bật hiển thị lỗi để debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. Nhúng file kết nối CSDL
if (file_exists(__DIR__ . '/config/database.php')) {
    require_once __DIR__ . '/config/database.php';
} elseif (file_exists(__DIR__ . '/../config/database.php')) {
    require_once __DIR__ . '/../config/database.php';
} else {
    die("Lỗi: Không tìm thấy file config/database.php");
}

try {
    $db = new Database();
    $conn = $db->connect();
} catch (Exception $e) {
    die("Lỗi kết nối CSDL: " . $e->getMessage());
}

$pageTitle = "Giới thiệu - UBND Xã Mỹ Hương";

/*==================================================
=            1. LẤY DỮ LIỆU TIN HEADLINES          =
==================================================*/
$headlines = [];
try {
    $headlineSql = "SELECT id, title, image, published_at FROM news WHERE status = 'active' OR status = 1 ORDER BY published_at DESC LIMIT 5";
    $headlineStmt = $conn->prepare($headlineSql);
    $headlineStmt->execute();
    $headlines = $headlineStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $headlines = [];
}

/*==================================================
=        2. LẤY BẢNG 1: site_introductions         =
==================================================*/
$siteIntroductions = [];
try {
    $introSql = "SELECT * FROM site_introductions ORDER BY sort_order ASC";
    $introStmt = $conn->prepare($introSql);
    $introStmt->execute();
    $siteIntroductions = $introStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $siteIntroductions = [];
}

/*==================================================
=        3. LẤY BẢNG 2: apparatus_members          =
==================================================*/
$apparatusMembers = [];
try {
    $memberSql = "SELECT * FROM apparatus_members WHERE status = 'active' ORDER BY sort_order ASC, display_order ASC";
    $memberStmt = $conn->prepare($memberSql);
    $memberStmt->execute();
    $apparatusMembers = $memberStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $apparatusMembers = [];
}

// Nhúng Header & Navbar
if (file_exists(__DIR__ . '/includes/header.php')) {
    require_once __DIR__ . '/includes/header.php';
    require_once __DIR__ . '/includes/navbar.php';
} elseif (file_exists(__DIR__ . '/../includes/header.php')) {
    require_once __DIR__ . '/../includes/header.php';
    require_once __DIR__ . '/../includes/navbar.php';
}
?>

<!-- ================= STYLES CAO CẤP ================= -->
<style>
    body {
        background-color: #f4f6f9;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
    }

    /* Thanh Headlines trượt mượt */
    .headlines-wrapper {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border-bottom: 2px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        padding: 8px 0;
        margin-bottom: 25px;
    }
    .badge-headlines { 
        background: linear-gradient(45deg, #d93025, #ff5252);
        color: #fff; font-weight: 700; font-size: 0.75rem; 
        padding: 7px 15px; border-radius: 20px;
        white-space: nowrap; display: inline-flex; align-items: center; gap: 6px;
        box-shadow: 0 3px 8px rgba(217, 48, 37, 0.3);
    }
    .pulse-dot {
        width: 8px; height: 8px; background-color: #fff; border-radius: 50%;
        animation: pulseAnimation 1.2s infinite;
    }
    @keyframes pulseAnimation {
        0% { transform: scale(0.95); opacity: 0.7; }
        50% { transform: scale(1.3); opacity: 1; }
        100% { transform: scale(0.95); opacity: 0.7; }
    }
    .marquee-wrapper { overflow: hidden; white-space: nowrap; width: 100%; }
    .marquee-content {
        display: inline-flex; align-items: center; gap: 30px;
        animation: marqueeAnimation 25s linear infinite;
        will-change: transform;
    }
    .marquee-wrapper:hover .marquee-content { animation-play-state: paused; }
    @keyframes marqueeAnimation {
        0% { transform: translateX(100%); }
        100% { transform: translateX(-100%); }
    }
    .headline-item {
        display: flex; align-items: center; gap: 10px; flex-shrink: 0;
        background: #fff; padding: 5px 12px; border-radius: 6px; border: 1px solid #edf2f7;
    }
    .headline-img { width: 55px; height: 38px; object-fit: cover; border-radius: 4px; }
    .headline-title {
        font-size: 0.825rem; font-weight: 700; color: #2d3748; text-decoration: none;
        max-width: 260px; white-space: normal; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }

    /* Bố cục Trang Giới thiệu */
    .about-card { 
        background: #fff; border-radius: 16px; padding: 35px; 
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04); position: relative; overflow: hidden;
    }
    .about-card::before {
        content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 5px;
        background: linear-gradient(90deg, #0d6efd, #0dcaf0, #d93025);
    }
    .about-main-title {
        font-size: 1.75rem; font-weight: 800; color: #1a202c;
        position: relative; padding-bottom: 12px; margin-bottom: 25px;
    }
    .about-main-title::after {
        content: ''; position: absolute; bottom: 0; left: 0; width: 60px; height: 4px;
        background-color: #0d6efd; border-radius: 2px;
    }

    /* Style khối thông tin từ site_introductions */
    .intro-block {
        background: #f8fafc; border-left: 4px solid #0d6efd; border-radius: 8px;
        padding: 18px 22px; margin-bottom: 20px; transition: all 0.3s ease;
    }
    .intro-block:hover {
        background: #ffffff; transform: translateX(5px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06); border-left-color: #d93025;
    }
    .intro-title { 
        font-size: 0.95rem; font-weight: 800; text-transform: uppercase; 
        color: #0d6efd; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;
    }
    .intro-content { font-size: 0.925rem; line-height: 1.6; color: #4a5568; }

    /* Style khối Cán bộ từ apparatus_members */
    .member-card {
        background: #fff; border: 1px solid #e2e8f0; border-radius: 12px;
        padding: 18px; height: 100%; transition: all 0.3s ease;
        display: flex; gap: 15px;
    }
    .member-card:hover {
        border-color: #0d6efd; transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(13, 110, 253, 0.1);
    }
    .member-avatar {
        width: 75px; height: 95px; object-fit: cover; border-radius: 8px;
        background-color: #f1f5f9; flex-shrink: 0; border: 1px solid #e2e8f0;
    }
    .member-name { font-weight: 700; color: #1e293b; font-size: 1rem; margin-bottom: 2px; }
    .member-pos { color: #d93025; font-weight: 700; font-size: 0.85rem; margin-bottom: 6px; }
    .member-info { font-size: 0.825rem; color: #64748b; margin-bottom: 3px; display: flex; align-items: center; gap: 6px; }
    .member-desc { font-size: 0.8rem; color: #475569; margin-top: 8px; padding-top: 8px; border-top: 1px dashed #e2e8f0; }
</style>

<!-- ================= 1. THANH HEADLINES CHẠY CHỮ ================= -->
<?php if (!empty($headlines)): ?>
<div class="headlines-wrapper">
    <div class="container">
        <div class="d-flex align-items-center">
            <div class="pe-3 bg-transparent" style="z-index: 10;">
                <span class="badge-headlines">
                    <span class="pulse-dot"></span> HEADLINES
                </span>
            </div>
            <div class="marquee-wrapper">
                <div class="marquee-content">
                    <?php foreach ($headlines as $hl): ?>
                        <div class="headline-item">
                            <?php if (!empty($hl['image'])): ?>
                                <img src="<?= htmlspecialchars($hl['image']) ?>" class="headline-img" alt="Headline">
                            <?php endif; ?>
                            <div>
                                <div class="text-muted" style="font-size: 0.7rem;">
                                    <i class="bi bi-clock me-1"></i><?= date('d/m/Y', strtotime($hl['published_at'])) ?>
                                </div>
                                <a href="news-detail.php?id=<?= $hl['id'] ?>" class="headline-title">
                                    <?= htmlspecialchars($hl['title']) ?>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ================= 2. NỘI DUNG CHÍNH (CONTAINER) ================= -->
<div class="container pb-5">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        </br>
        </br>
    </nav>

    <div class="about-card">
        <h1 class="about-main-title">GIỚI THIỆU UBND XÃ MỸ HƯƠNG</h1>

        <!-- A. DỮ LIỆU TỪ BẢNG 1: site_introductions -->
        <?php if (!empty($siteIntroductions)): ?>
            <div class="mb-5">
                <?php foreach ($siteIntroductions as $intro): ?>
                    <div class="intro-block">
                        <div class="intro-title">
                            <i class="bi bi-info-circle-fill"></i>
                            <?= htmlspecialchars($intro['title']) ?>
                        </div>
                        <div class="intro-content">
                            <?= $intro['content'] ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- B. DỮ LIỆU TỪ BẢNG 2: apparatus_members (DANH SÁCH CÁN BỘ) -->
        <div class="pt-2">
            <h4 class="fw-bold text-dark mb-4 pb-2 border-bottom">
                <i class="bi bi-people-fill text-danger me-2"></i>BỘ MÁY CÁN BỘ - CÔNG CHỨC XÃ
            </h4>

            <?php if (!empty($apparatusMembers)): ?>
                <div class="row g-3">
                    <?php foreach ($apparatusMembers as $member): ?>
                        <div class="col-md-6 col-lg-6">
                            <div class="member-card">
                                <!-- Ảnh đại diện (Kiểm tra xem có ảnh không, nếu không lấy ảnh mặc định) -->
                                <img src="<?= !empty($member['avatar']) ? htmlspecialchars($member['avatar']) : 'https://ui-avatars.com/api/?name=' . urlencode($member['full_name']) . '&background=0D6EFD&color=fff' ?>" 
                                     class="member-avatar" 
                                     alt="<?= htmlspecialchars($member['full_name']) ?>">

                                <div class="flex-grow-1">
                                    <div class="member-name"><?= htmlspecialchars($member['full_name']) ?></div>
                                    <div class="member-pos"><?= htmlspecialchars($member['position']) ?></div>

                                    <div class="member-info">
                                        <i class="bi bi-building text-primary"></i> 
                                        Phòng/Ban: <strong><?= htmlspecialchars($member['department']) ?></strong>
                                    </div>

                                    <?php if(!empty($member['phone'])): ?>
                                        <div class="member-info">
                                            <i class="bi bi-telephone text-success"></i> <?= htmlspecialchars($member['phone']) ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if(!empty($member['email'])): ?>
                                        <div class="member-info">
                                            <i class="bi bi-envelope text-danger"></i> <?= htmlspecialchars($member['email']) ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if(!empty($member['description'])): ?>
                                        <div class="member-desc">
                                            <i class="bi bi-card-text me-1"></i><?= htmlspecialchars($member['description']) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-warning border-0 shadow-sm">Chưa có dữ liệu danh sách cán bộ.</div>
            <?php endif; ?>
        </div>

    </div>

</div>

<?php
// Nhúng Footer
if (file_exists(__DIR__ . '/includes/footer.php')) {
    require_once __DIR__ . '/includes/footer.php';
} elseif (file_exists(__DIR__ . '/../includes/footer.php')) {
    require_once __DIR__ . '/../includes/footer.php';
}
?>