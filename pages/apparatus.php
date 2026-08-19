<?php

$pageTitle = "Bộ máy tổ chức";

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

/*=====================================================
=          LẤY THÔNG TIN BỘ MÁY TỔ CHỨC               =
=====================================================*/

$stmt = $conn->prepare("
    SELECT *
    FROM apparatus
    LIMIT 1
");

$stmt->execute();
$apparatus = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$apparatus){
    $apparatus=[
        'title'=>'Bộ máy tổ chức',
        'banner'=>'',
        'introduction'=>'',
        'organizational_chart'=>''
    ];
}

/*=====================================================
=          LẤY DANH SÁCH CÁN BỘ                       =
=====================================================*/

$stmt=$conn->prepare("
SELECT *
FROM apparatus_members
WHERE status='active'
ORDER BY sort_order ASC, id ASC
");

$stmt->execute();
$members=$stmt->fetchAll(PDO::FETCH_ASSOC);

/*=====================================================
=            PHÂN LOẠI CÁN BỘ                         =
=====================================================*/

$president=[];
$vicePresidents=[];
$officials=[];

foreach($members as $member){
    if(stripos($member['position'],'Chủ tịch')!==false && stripos($member['position'],'Phó')===false){
        $president=$member;
    }
    elseif(stripos($member['position'],'Phó Chủ tịch')!==false){
        $vicePresidents[]=$member;
    }
    else{
        $officials[]=$member;
    }
}

/*=====================================================
=            THỐNG KÊ NHANH                           =
=====================================================*/

$totalMembers=count($members);
$totalVice=count($vicePresidents);
$departments=[];

foreach($members as $m){
    if(!empty($m['department'])){
        $departments[]=$m['department'];
    }
}
$totalDepartments=count(array_unique($departments));

/*=====================================================
=            THÔNG TIN WEBSITE                        =
=====================================================*/

$stmt=$conn->prepare("SELECT * FROM website_settings LIMIT 1");
$stmt->execute();
$settings=$stmt->fetch(PDO::FETCH_ASSOC);

$site_name=$settings['site_name'] ?? 'UBND Xã Mỹ Hương';
$logo=$settings['logo'] ?? '';
$phone=$settings['phone'] ?? '';
$email=$settings['email'] ?? '';
$address=$settings['address'] ?? '';

/*=====================================================
=            HÀM HIỂN THỊ ẢNH AN TOÀN                =
=====================================================*/
function getAvatarPath($avatarName) {
    if (!empty($avatarName)) {
        // Tự động quét các thư mục lưu trữ ảnh đại diện phổ biến
        if (file_exists("../uploads/avatar/" . $avatarName)) {
            return "../uploads/avatar/" . $avatarName;
        } elseif (file_exists("../uploads/apparatus/members/" . $avatarName)) {
            return "../uploads/apparatus/members/" . $avatarName;
        } elseif (file_exists("../uploads/news/" . $avatarName)) {
            return "../uploads/news/" . $avatarName;
        }
    }
    // Ảnh mặc định SVG / PNG nếu không tìm thấy ảnh gốc
    return "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 24 24' fill='%23cbd5e1'><path d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z'/></svg>";
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($apparatus['title']) ?> - <?= htmlspecialchars($site_name) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="/smart-gov-portal/public/css/apparatus.css">
<style>
    .leader-avatar, .leader-avatar-sm, .staff-avatar {
        width: 130px;
        height: 130px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .leader-avatar-sm { width: 100px; height: 100px; }
    .staff-avatar { width: 90px; height: 90px; }
</style>
</head>
<body>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>

<!-- BANNER -->
<section class="apparatus-banner">
    <?php if(!empty($apparatus['banner'])): ?>
        <img src="../uploads/apparatus/banner/<?= htmlspecialchars($apparatus['banner']) ?>" class="banner-image">
    <?php else: ?>
        <div class="banner-default bg-primary text-white py-5 text-center">
            <div class="container">
                <h1><?= htmlspecialchars($apparatus['title']) ?></h1>
                <p class="lead opacity-75">Giới thiệu cơ cấu tổ chức, lãnh đạo và đội ngũ cán bộ, công chức UBND Xã Mỹ Hương.</p>
            </div>
        </div>
    <?php endif; ?>
</section>

<!-- NỘI DUNG -->
<div class="container my-5">
<div class="row">

<!-- LEFT CONTENT -->
<div class="col-lg-9">

    <!-- GIỚI THIỆU -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            <i class="bi bi-building me-2"></i>Giới thiệu
        </div>
        <div class="card-body">
            <?= nl2br(htmlspecialchars($apparatus['introduction'] ?? 'Chưa có thông tin giới thiệu.')) ?>
        </div>
    </div>

    <!-- THỐNG KÊ -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <h2 class="text-primary fw-bold mb-0"><?= $totalMembers ?></h2>
                <span class="text-muted small">Cán bộ</span>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <h2 class="text-success fw-bold mb-0"><?= $totalDepartments ?></h2>
                <span class="text-muted small">Bộ phận</span>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <h2 class="text-warning fw-bold mb-0">1</h2>
                <span class="text-muted small">Chủ tịch</span>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <h2 class="text-danger fw-bold mb-0"><?= $totalVice ?></h2>
                <span class="text-muted small">Phó Chủ tịch</span>
            </div>
        </div>
    </div>

    <!-- CHỦ TỊCH UBND -->
    <div class="card shadow border-0 mb-5">
        <div class="card-header bg-success text-white fw-bold">
            <i class="bi bi-award-fill me-2"></i>Chủ tịch UBND Xã
        </div>
        <div class="card-body">
            <?php if(!empty($president)): ?>
                <div class="row align-items-center">
                    <div class="col-lg-3 text-center mb-3 mb-lg-0">
                        <img src="<?= getAvatarPath($president['avatar']) ?>" class="leader-avatar" alt="<?= htmlspecialchars($president['full_name']) ?>">
                    </div>
                    <div class="col-lg-9">
                        <h3 class="fw-bold mb-1"><?= htmlspecialchars($president['full_name']) ?></h3>
                        <h5 class="text-primary mb-3"><?= htmlspecialchars($president['position']) ?></h5>
                        <p class="text-muted mb-3"><?= nl2br(htmlspecialchars($president['bio'] ?? $president['description'] ?? '')) ?></p>
                        <div class="leader-contact">
                            <?php if(!empty($president['phone'])): ?><p class="mb-1"><i class="bi bi-telephone-fill text-success me-2"></i><?= htmlspecialchars($president['phone']) ?></p><?php endif; ?>
                            <?php if(!empty($president['email'])): ?><p class="mb-0"><i class="bi bi-envelope-fill text-primary me-2"></i><?= htmlspecialchars($president['email']) ?></p><?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning mb-0">Chưa có dữ liệu Chủ tịch UBND.</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- PHÓ CHỦ TỊCH UBND -->
    <div class="card shadow border-0 mb-5">
        <div class="card-header bg-info text-white fw-bold">
            <i class="bi bi-people-fill me-2"></i>Phó Chủ tịch UBND Xã
        </div>
        <div class="card-body">
            <?php if(count($vicePresidents) > 0): ?>
                <div class="row">
                    <?php foreach($vicePresidents as $leader): ?>
                        <div class="col-lg-6 mb-4">
                            <div class="border rounded-4 p-3 h-100 text-center">
                                <img src="<?= getAvatarPath($leader['avatar']) ?>" class="leader-avatar-sm mb-3">
                                <h4><?= htmlspecialchars($leader['full_name']) ?></h4>
                                <span class="badge bg-primary mb-3"><?= htmlspecialchars($leader['position']) ?></span>
                                <p class="text-muted small"><?= nl2br(htmlspecialchars($leader['bio'] ?? $leader['description'] ?? '')) ?></p>
                                <hr>
                                <p class="small mb-1"><i class="bi bi-telephone-fill text-success me-2"></i><?= htmlspecialchars($leader['phone']) ?></p>
                                <p class="small mb-0"><i class="bi bi-envelope-fill text-danger me-2"></i><?= htmlspecialchars($leader['email']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-warning mb-0">Chưa có dữ liệu Phó Chủ tịch.</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- CÔNG CHỨC CHUYÊN MÔN -->
    <div class="card shadow border-0 mb-5">
        <div class="card-header bg-success text-white fw-bold">
            <i class="bi bi-person-workspace me-2"></i>Công chức chuyên môn
        </div>
        <div class="card-body">
            <?php if(count($officials) > 0): ?>
                <div class="row">
                    <?php foreach($officials as $staff): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="border rounded-4 p-3 h-100 text-center">
                                <img src="<?= getAvatarPath($staff['avatar']) ?>" class="staff-avatar mb-3">
                                <h5 class="fw-bold mb-1"><?= htmlspecialchars($staff['full_name']) ?></h5>
                                <p class="text-primary small mb-1"><?= htmlspecialchars($staff['position']) ?></p>
                                <span class="badge bg-secondary-subtle text-secondary small mb-3"><?= htmlspecialchars($staff['department']) ?></span>
                                <hr class="my-2">
                                <p class="small mb-1"><i class="bi bi-telephone me-1 text-success"></i><?= htmlspecialchars($staff['phone']) ?></p>
                                <p class="small mb-0"><i class="bi bi-envelope me-1 text-primary"></i><?= htmlspecialchars($staff['email']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-secondary mb-0">Chưa có dữ liệu công chức chuyên môn.</div>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- SIDEBAR -->
<div class="col-lg-3">
    <div class="sidebar">
        <!-- Thông tin liên hệ -->
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-primary text-white fw-bold"><i class="bi bi-building me-2"></i>Thông tin liên hệ</div>
            <div class="card-body">
                <?php if(!empty($logo)): ?>
                    <div class="text-center mb-3"><img src="../uploads/logo/<?= htmlspecialchars($logo) ?>" class="sidebar-logo mw-100"></div>
                <?php endif; ?>
                <h6 class="fw-bold text-center mb-3"><?= htmlspecialchars($site_name) ?></h6>
                <hr>
                <p class="small mb-2"><i class="bi bi-geo-alt-fill text-danger me-2"></i><?= htmlspecialchars($address) ?></p>
                <p class="small mb-2"><i class="bi bi-telephone-fill text-success me-2"></i><?= htmlspecialchars($phone) ?></p>
                <p class="small mb-0"><i class="bi bi-envelope-fill text-primary me-2"></i><?= htmlspecialchars($email) ?></p>
            </div>
        </div>

        <!-- Giờ làm việc -->
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-warning fw-bold"><i class="bi bi-clock-history me-2"></i>Giờ làm việc</div>
            <div class="card-body small">
                <p class="fw-bold mb-1">Thứ Hai - Thứ Sáu</p>
                <p class="mb-1">Sáng: 07:00 - 11:00</p>
                <p class="mb-2">Chiều: 13:00 - 17:00</p>
                <hr>
                <p class="mb-0 text-muted">Nghỉ Thứ Bảy, Chủ Nhật và các ngày Lễ theo quy định.</p>
            </div>
        </div>
    </div>
</div>

</div>
</div>

<?php include "../includes/footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>