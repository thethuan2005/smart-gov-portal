<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pageTitle = "Chi tiết đơn vị";

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

/*=========================================
LẤY TÊN ĐƠN VỊ
=========================================*/

$department = trim($_GET['department'] ?? '');

if ($department == '') {
    die("Không tìm thấy đơn vị.");
}

/*=========================================
THÔNG TIN WEBSITE
=========================================*/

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

/*=========================================
LẤY DANH SÁCH CÁN BỘ
=========================================*/

$stmt = $conn->prepare("
SELECT *
FROM apparatus_members
WHERE department=?
AND status='active'
ORDER BY display_order ASC,id ASC
");

$stmt->execute([$department]);

$members = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($members) == 0) {
    die("Đơn vị không tồn tại.");
}

/*=========================================
NGƯỜI PHỤ TRÁCH
=========================================*/

$leader = $members[0];

$totalMember = count($members);

?>
<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1">

<title>

<?= htmlspecialchars($department) ?>

</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
rel="stylesheet">

<link
rel="stylesheet"
href="/smart-gov-portal/public/css/department-detail.css">

</head>

<body>

<?php include "../includes/header.php"; ?>

<?php include "../includes/navbar.php"; ?>



<!-- ==========================================
Banner
========================================== -->

<section class="department-banner">

<div class="container">

<h1>

<i class="bi bi-building"></i>

<?= htmlspecialchars($department) ?>

</h1>

<p>

Thông tin chi tiết về đơn vị trực thuộc
UBND xã Mỹ Hương.

</p>

</div>

</section>



<div class="container my-5">

<div class="row">

<div class="col-lg-9">

<!-- ===============================
Giới thiệu
=============================== -->

<div class="card shadow border-0 mb-4">

<div class="card-header bg-primary text-white">

<i class="bi bi-info-circle-fill"></i>

Giới thiệu

</div>

<div class="card-body">

<p>

Đơn vị

<strong>

<?= htmlspecialchars($department) ?>

</strong>

là bộ phận chuyên môn thuộc UBND xã,
thực hiện chức năng tham mưu và giải quyết
các nhiệm vụ theo quy định.

</p>

</div>

</div>



<!-- ===============================
Thống kê
=============================== -->

<div class="row mb-4">

<div class="col-md-4">

<div class="stat-card">

<h2>

<?= $totalMember ?>

</h2>

<p>

Cán bộ

</p>

</div>

</div>

<div class="col-md-4">

<div class="stat-card">

<h2>

1

</h2>

<p>

Người phụ trách

</p>

</div>

</div>

<div class="col-md-4">

<div class="stat-card">

<h2>

<?= htmlspecialchars($department) ?>

</h2>

<p>

Đơn vị

</p>

</div>

</div>

</div>
<!-- =====================================================
NGƯỜI PHỤ TRÁCH ĐƠN VỊ
====================================================== -->

<div class="card shadow border-0 mb-5">

    <div class="card-header bg-success text-white">

        <i class="bi bi-person-badge-fill"></i>

        Người phụ trách đơn vị

    </div>

    <div class="card-body">

        <div class="row align-items-center">

            <div class="col-lg-4 text-center">

                <?php if(!empty($leader['avatar'])): ?>

                    <img
                    src="../uploads/apparatus/<?= htmlspecialchars($leader['avatar']) ?>"
                    class="leader-avatar">

                <?php else: ?>

                    <img
                    src="https://via.placeholder.com/220"
                    class="leader-avatar">

                <?php endif; ?>

            </div>

            <div class="col-lg-8">

                <h2 class="fw-bold">

                    <?= htmlspecialchars($leader['full_name']) ?>

                </h2>

                <h5 class="text-primary mb-4">

                    <?= htmlspecialchars($leader['position']) ?>

                </h5>

                <table class="table table-borderless leader-info">

                    <tr>

                        <td class="label">

                            Điện thoại

                        </td>

                        <td>

                            <?= htmlspecialchars($leader['phone']) ?>

                        </td>

                    </tr>

                    <tr>

                        <td class="label">

                            Email

                        </td>

                        <td>

                            <?= htmlspecialchars($leader['email']) ?>

                        </td>

                    </tr>

                    <tr>

                        <td class="label">

                            Trình độ

                        </td>

                        <td>

                            <?= htmlspecialchars($leader['education']) ?>

                        </td>

                    </tr>

                    <tr>

                        <td class="label">

                            Quê quán

                        </td>

                        <td>

                            <?= htmlspecialchars($leader['hometown']) ?>

                        </td>

                    </tr>

                    <tr>

                        <td class="label">

                            Đơn vị

                        </td>

                        <td>

                            <?= htmlspecialchars($leader['department']) ?>

                        </td>

                    </tr>

                </table>

                <hr>

                <p>

                    <?= nl2br(htmlspecialchars($leader['description'])) ?>

                </p>

            </div>

        </div>

    </div>

</div>



<!-- =====================================================
DANH SÁCH CÁN BỘ
====================================================== -->

<div class="card shadow border-0 mb-5">

    <div class="card-header bg-primary text-white">

        <i class="bi bi-people-fill"></i>

        Danh sách cán bộ

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-primary">

                    <tr>

                        <th width="60">

                            STT

                        </th>

                        <th width="90">

                            Ảnh

                        </th>

                        <th>

                            Họ và tên

                        </th>

                        <th>

                            Chức vụ

                        </th>

                        <th>

                            Điện thoại

                        </th>

                        <th>

                            Email

                        </th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $stt = 1;

                foreach($members as $member):

                ?>

                <tr>

                    <td>

                        <?= $stt++ ?>

                    </td>

                    <td>

                        <?php if(!empty($member['avatar'])): ?>

                            <img
                            src="../uploads/apparatus/<?= htmlspecialchars($member['avatar']) ?>"
                            class="table-avatar">

                        <?php else: ?>

                            <img
                            src="https://via.placeholder.com/60"
                            class="table-avatar">

                        <?php endif; ?>

                    </td>

                    <td>

                        <strong>

                            <?= htmlspecialchars($member['full_name']) ?>

                        </strong>

                    </td>

                    <td>

                        <?= htmlspecialchars($member['position']) ?>

                    </td>

                    <td>

                        <?= htmlspecialchars($member['phone']) ?>

                    </td>

                    <td>

                        <?= htmlspecialchars($member['email']) ?>

                    </td>

                </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
</div>

<!-- ==========================================
SIDEBAR
========================================== -->

<div class="col-lg-3">

<div class="sidebar">

<!-- Đơn vị -->

<div class="card shadow border-0 mb-4">

<div class="card-header bg-success text-white">

<i class="bi bi-building"></i>

Đơn vị

</div>

<div class="card-body text-center">

<?php if(!empty($logo)): ?>

<img
src="../uploads/logo/<?= htmlspecialchars($logo) ?>"
class="sidebar-logo mb-3">

<?php endif; ?>

<h5>

<?= htmlspecialchars($department) ?>

</h5>

<p class="text-muted">

<?= htmlspecialchars($site_name) ?>

</p>

</div>

</div>



<!-- Thông tin liên hệ -->

<div class="card shadow border-0 mb-4">

<div class="card-header bg-primary text-white">

<i class="bi bi-telephone-fill"></i>

Thông tin liên hệ

</div>

<div class="card-body">

<p>

<i class="bi bi-geo-alt-fill"></i>

<?= htmlspecialchars($address) ?>

</p>

<p>

<i class="bi bi-telephone-fill"></i>

<?= htmlspecialchars($phone) ?>

</p>

<p>

<i class="bi bi-envelope-fill"></i>

<?= htmlspecialchars($email) ?>

</p>

</div>

</div>



<!-- Thống kê -->

<div class="card shadow border-0 mb-4">

<div class="card-header bg-warning">

<i class="bi bi-bar-chart-fill"></i>

Thống kê

</div>

<div class="card-body">

<table class="table table-borderless">

<tr>

<td>

Đơn vị

</td>

<td class="text-end">

1

</td>

</tr>

<tr>

<td>

Cán bộ

</td>

<td class="text-end">

<?= $totalMember ?>

</td>

</tr>

<tr>

<td>

Người phụ trách

</td>

<td class="text-end">

1

</td>

</tr>

</table>

</div>

</div>



<!-- Quay lại -->

<div class="card shadow border-0">

<div class="card-body text-center">

<a
href="departments.php"
class="btn btn-outline-primary w-100">

<i class="bi bi-arrow-left-circle"></i>

Quay lại danh sách

</a>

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