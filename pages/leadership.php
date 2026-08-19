<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pageTitle = "Lãnh đạo UBND";

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

/*====================================================
LẤY THÔNG TIN TRANG
====================================================*/

$stmt = $conn->prepare("
    SELECT *
    FROM leadership_page
    LIMIT 1
");
$stmt->execute();
$page = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$page) {
    $page = [
        'title' => 'Lãnh đạo UBND',
        'banner' => '',
        'introduction' => ''
    ];
}

/*====================================================
LẤY TOÀN BỘ CÁN BỘ DÙNG ĐỂ THỐNG KÊ & TÌM LÃNH ĐẠO
====================================================*/

$stmtAll = $conn->prepare("
    SELECT *
    FROM apparatus_members
    WHERE status='active'
    ORDER BY sort_order ASC, id ASC
");
$stmtAll->execute();
$allLeaders = $stmtAll->fetchAll(PDO::FETCH_ASSOC);

/*====================================================
PHÂN LOẠI LÃNH ĐẠO BẰNG CODE (LINH HOẠT HƠN)
====================================================*/

$president = null;
$vicePresidents = [];

foreach ($allLeaders as $m) {
    // Tìm Chủ tịch (có chữ Chủ tịch nhưng không có chữ Phó)
    if (stripos($m['position'], 'Chủ tịch') !== false && stripos($m['position'], 'Phó') === false && !$president) {
        $president = $m;
    }
    // Tìm Phó Chủ tịch
    elseif (stripos($m['position'], 'Phó Chủ tịch') !== false) {
        $vicePresidents[] = $m;
    }
}

/*====================================================
THỐNG KÊ TOÀN BỘ
====================================================*/

$totalLeader = count($allLeaders);
$totalVice = count($vicePresidents);
$totalPresident = $president ? 1 : 0;

/*====================================================
PHẦN XỬ LÝ PHÂN TRANG (PAGINATION) BẢNG DANH SÁCH
====================================================*/

$limit = 10; // Số lượng cán bộ hiển thị trên 1 trang
$currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;

$offset = ($currentPage - 1) * $limit;
$totalPages = ceil($totalLeader / $limit);

// Lấy danh sách cán bộ giới hạn theo từng trang
$stmtPaged = $conn->prepare("
    SELECT *
    FROM apparatus_members
    WHERE status='active'
    ORDER BY sort_order ASC, id ASC
    LIMIT :limit OFFSET :offset
");
$stmtPaged->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmtPaged->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmtPaged->execute();
$pagedLeaders = $stmtPaged->fetchAll(PDO::FETCH_ASSOC);

/*====================================================
WEBSITE SETTINGS & GIỜ LÀM VIỆC
====================================================*/

$stmt = $conn->prepare("
    SELECT *
    FROM website_settings
    LIMIT 1
");
$stmt->execute();
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

$site_name = $settings['site_name'] ?? 'UBND Xã Mỹ Hương';
$logo = $settings['logo'] ?? '';
$phone = $settings['phone'] ?? '';
$email = $settings['email'] ?? '';
$address = $settings['address'] ?? '';

// Lấy giờ làm việc từ DB (nếu trống sẽ dùng giá trị mặc định)
$working_hours = $settings['working_hours'] ?? "Thứ 2 - Thứ 6\nSáng: 07:00 - 11:00\nChiều: 13:00 - 17:00\nNghỉ Thứ 7, Chủ Nhật và ngày lễ.";

/*====================================================
HÀM LẤY ĐƯỜNG DẪN ẢNH CHUẨN
====================================================*/
function getAvatarPath($avatarName) {
    if (!empty($avatarName)) {
        if (file_exists("../uploads/avatar/" . $avatarName)) {
            return "../uploads/avatar/" . $avatarName;
        } elseif (file_exists("../uploads/apparatus/members/" . $avatarName)) {
            return "../uploads/apparatus/members/" . $avatarName;
        } elseif (file_exists("../uploads/apparatus/" . $avatarName)) {
            return "../uploads/apparatus/" . $avatarName;
        }
    }
    // Dùng Avatar SVG mặc định
    return "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='160' height='160' viewBox='0 0 24 24' fill='%23cbd5e1'><path d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z'/></svg>";
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page['title']) ?> - <?= htmlspecialchars($site_name) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="/smart-gov-portal/public/css/leadership.css">
<style>
    .leader-avatar-lg {
        width: 200px;
        height: 240px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }
    .leader-avatar-md {
        width: 140px;
        height: 140px;
        object-fit: cover;
        border-radius: 50%;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
</style>
</head>
<body>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>

<!-- BANNER -->
<section class="leadership-banner">
    <?php if(!empty($page['banner']) && file_exists("../uploads/leadership/" . $page['banner'])): ?>
        <img src="../uploads/leadership/<?= htmlspecialchars($page['banner']) ?>" class="banner-image">
    <?php else: ?>
        <div class="banner-default bg-primary text-white py-5 text-center">
            <div class="container-fluid px-4">
                <h1><?= htmlspecialchars($page['title']) ?></h1>
                <p><?= nl2br(htmlspecialchars($page['introduction'])) ?></p>
            </div>
        </div>
    <?php endif; ?>
</section>

<div class="container my-5">
<div class="row">

<div class="col-lg-9">

    <!-- GIỚI THIỆU -->
    <div class="card shadow border-0 mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            <i class="bi bi-info-circle-fill me-2"></i><?= htmlspecialchars($page['title']) ?>
        </div>
        <div class="card-body">
            <?php if(!empty($page['introduction'])): ?>
                <?= nl2br(htmlspecialchars($page['introduction'])) ?>
            <?php else: ?>
                <p class="mb-0">
                    Lãnh đạo UBND xã Mỹ Hương là tập thể cán bộ lãnh đạo, quản lý, điều hành các hoạt động của chính quyền địa phương nhằm phục vụ nhân dân và phát triển kinh tế - xã hội.
                </p>
            <?php endif; ?>
        </div>
    </div>

    <!-- THỐNG KÊ -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-center shadow border-0 p-3">
                <h1 class="text-success fw-bold"><?= $totalPresident ?></h1>
                <p class="text-muted mb-0">Chủ tịch</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center shadow border-0 p-3">
                <h1 class="text-primary fw-bold"><?= $totalVice ?></h1>
                <p class="text-muted mb-0">Phó Chủ tịch</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center shadow border-0 p-3">
                <h1 class="text-dark fw-bold"><?= $totalLeader ?></h1>
                <p class="text-muted mb-0">Tổng cán bộ</p>
            </div>
        </div>
    </div>

    <!-- CHỦ TỊCH UBND -->
    <?php if($president): ?>
    <div class="card shadow border-0 mb-5">
        <div class="card-header bg-success text-white fw-bold">
            <i class="bi bi-award-fill me-2"></i>Chủ tịch UBND
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-lg-4 text-center mb-3 mb-lg-0">
                    <img src="<?= getAvatarPath($president['avatar']) ?>" class="leader-avatar-lg" alt="<?= htmlspecialchars($president['full_name']) ?>">
                </div>
                <div class="col-lg-8">
                    <h2 class="fw-bold mb-1"><?= htmlspecialchars($president['full_name']) ?></h2>
                    <h5 class="text-primary mb-3"><?= htmlspecialchars($president['position']) ?></h5>

                    <table class="table table-borderless table-sm leader-info">
                        <?php if(!empty($president['birthday'])): ?>
                        <tr><td width="160"><strong>Ngày sinh:</strong></td><td><?= htmlspecialchars($president['birthday']) ?></td></tr>
                        <?php endif; ?>
                        <?php if(!empty($president['hometown'])): ?>
                        <tr><td><strong>Quê quán:</strong></td><td><?= htmlspecialchars($president['hometown']) ?></td></tr>
                        <?php endif; ?>
                        <?php if(!empty($president['education'])): ?>
                        <tr><td><strong>Trình độ:</strong></td><td><?= htmlspecialchars($president['education']) ?></td></tr>
                        <?php endif; ?>
                        <?php if(!empty($president['department'])): ?>
                        <tr><td><strong>Phòng ban:</strong></td><td><?= htmlspecialchars($president['department']) ?></td></tr>
                        <?php endif; ?>
                        <?php if(!empty($president['phone'])): ?>
                        <tr><td><strong>Điện thoại:</strong></td><td><?= htmlspecialchars($president['phone']) ?></td></tr>
                        <?php endif; ?>
                        <?php if(!empty($president['email'])): ?>
                        <tr><td><strong>Email:</strong></td><td><?= htmlspecialchars($president['email']) ?></td></tr>
                        <?php endif; ?>
                    </table>

                    <?php 
                    $desc = $president['bio'] ?? $president['description'] ?? '';
                    if(!empty($desc)): 
                    ?>
                        <hr>
                        <h6><strong>Nhiệm vụ phụ trách:</strong></h6>
                        <p class="text-muted small mb-0"><?= nl2br(htmlspecialchars($desc)) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- PHÓ CHỦ TỊCH UBND -->
    <?php if(!empty($vicePresidents)): ?>
    <div class="card shadow border-0 mb-5">
        <div class="card-header bg-primary text-white fw-bold">
            <i class="bi bi-people-fill me-2"></i>Phó Chủ tịch UBND
        </div>
        <div class="card-body">
            <div class="row">
            <?php foreach($vicePresidents as $item): ?>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 shadow-sm border rounded-3">
                        <div class="card-body text-center pb-0">
                            <img src="<?= getAvatarPath($item['avatar']) ?>" class="leader-avatar-md mb-3" alt="<?= htmlspecialchars($item['full_name']) ?>">
                            <h4 class="fw-bold mb-1"><?= htmlspecialchars($item['full_name']) ?></h4>
                            <span class="badge bg-success mb-3"><?= htmlspecialchars($item['position']) ?></span>
                        </div>
                        <div class="card-body pt-0">
                            <table class="table table-sm table-borderless small mb-2">
                                <?php if(!empty($item['birthday'])): ?><tr><th>Ngày sinh</th><td><?= htmlspecialchars($item['birthday']) ?></td></tr><?php endif; ?>
                                <?php if(!empty($item['hometown'])): ?><tr><th>Quê quán</th><td><?= htmlspecialchars($item['hometown']) ?></td></tr><?php endif; ?>
                                <?php if(!empty($item['phone'])): ?><tr><th>Điện thoại</th><td><?= htmlspecialchars($item['phone']) ?></td></tr><?php endif; ?>
                                <?php if(!empty($item['email'])): ?><tr><th>Email</th><td><?= htmlspecialchars($item['email']) ?></td></tr><?php endif; ?>
                                <?php if(!empty($item['department'])): ?><tr><th>Phòng ban</th><td><?= htmlspecialchars($item['department']) ?></td></tr><?php endif; ?>
                            </table>
                            <?php 
                            $vDesc = $item['bio'] ?? $item['description'] ?? '';
                            if(!empty($vDesc)): 
                            ?>
                                <hr class="my-2">
                                <p class="small text-muted mb-0"><?= nl2br(htmlspecialchars($vDesc)) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- DANH SÁCH LÃNH ĐẠO (ĐÃ CÓ PHÂN TRANG) -->
    <div class="card shadow border-0 mb-5">
        <div class="card-header bg-dark text-white fw-bold">
            <i class="bi bi-table me-2"></i>Danh sách cán bộ / công chức
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th width="60">STT</th>
                            <th>Họ và tên</th>
                            <th>Chức vụ</th>
                            <th>Đơn vị / Phòng ban</th>
                            <th>Điện thoại</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    // Tính STT chuẩn theo vị trí trang
                    $stt = $offset + 1;
                    foreach($pagedLeaders as $leader):
                    ?>
                    <tr>
                        <td><?= $stt++ ?></td>
                        <td><strong><?= htmlspecialchars($leader['full_name']) ?></strong></td>
                        <td><span class="badge bg-primary"><?= htmlspecialchars($leader['position']) ?></span></td>
                        <td><?= htmlspecialchars($leader['department'] ?? '') ?></td>
                        <td><?= htmlspecialchars($leader['phone'] ?? '') ?></td>
                        <td><?= htmlspecialchars($leader['email'] ?? '') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- THANH PHÂN TRANG (PAGINATION) -->
            <?php if ($totalPages > 1): ?>
            <nav aria-label="Page navigation" class="mt-4">
                <ul class="pagination justify-content-center mb-0">
                    <!-- Nút Trang trước -->
                    <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $currentPage - 1 ?>">
                            <i class="bi bi-chevron-left"></i> Trước
                        </a>
                    </li>

                    <!-- Các nút số trang -->
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= ($currentPage == $i) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <!-- Nút Trang sau -->
                    <li class="page-item <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $currentPage + 1 ?>">
                            Sau <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
            <?php endif; ?>

        </div>
    </div>

</div>

<!-- SIDEBAR -->
<div class="col-lg-3">
    <div class="sidebar">

        <!-- Thông tin đơn vị -->
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-success text-white fw-bold">
                <i class="bi bi-building me-2"></i>Thông tin đơn vị
            </div>
            <div class="card-body text-center">
                <?php if(!empty($logo) && file_exists("../uploads/logo/" . $logo)): ?>
                    <img src="../uploads/logo/<?= htmlspecialchars($logo) ?>" class="img-fluid mb-3" style="max-height:120px;">
                <?php endif; ?>
                <h5 class="fw-bold mb-0"><?= htmlspecialchars($site_name) ?></h5>
            </div>
        </div>

        <!-- Liên hệ -->
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-primary text-white fw-bold">
                <i class="bi bi-telephone-fill me-2"></i>Thông tin liên hệ
            </div>
            <div class="card-body small">
                <?php if(!empty($address)): ?><p class="mb-2"><i class="bi bi-geo-alt-fill text-danger me-2"></i><?= htmlspecialchars($address) ?></p><?php endif; ?>
                <?php if(!empty($phone)): ?><p class="mb-2"><i class="bi bi-telephone-fill text-success me-2"></i><?= htmlspecialchars($phone) ?></p><?php endif; ?>
                <?php if(!empty($email)): ?><p class="mb-0"><i class="bi bi-envelope-fill text-primary me-2"></i><?= htmlspecialchars($email) ?></p><?php endif; ?>
            </div>
        </div>

<!-- Thống kê -->
<div class="card shadow border-0 mb-4">
    <div class="card-header bg-warning fw-bold">
        <i class="bi bi-bar-chart-fill me-2"></i>Thống kê
    </div>
    <ul class="list-group list-group-flush small">
        <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
            <span class="text-nowrap fw-semibold">Chủ tịch</span>
            <span class="badge bg-primary rounded-pill fs-6"><?= $totalPresident ?></span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
            <span class="text-nowrap fw-semibold">Phó Chủ tịch</span>
            <span class="badge bg-primary rounded-pill fs-6"><?= $totalVice ?></span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
            <span class="text-nowrap fw-semibold">Tổng cán bộ</span>
            <span class="badge bg-success rounded-pill fs-6"><?= $totalLeader ?></span>
        </li>
    </ul>
</div>

        <!-- Giờ làm việc (Lấy từ DB) -->
        <div class="card shadow border-0">
            <div class="card-header bg-danger text-white fw-bold">
                <i class="bi bi-clock-history me-2"></i>Giờ làm việc
            </div>
            <div class="card-body small">
                <?= nl2br(htmlspecialchars($working_hours)) ?>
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