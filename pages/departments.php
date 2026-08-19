<?php

$pageTitle = "Kinh tế - Xã hội";

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

/*
|--------------------------------------------------------------------------
| Lấy danh sách phòng ban
|--------------------------------------------------------------------------
*/

$sqlDepartments = "
SELECT
    department,
    COUNT(*) AS total_members
FROM apparatus_members
WHERE status='active'
GROUP BY department
ORDER BY department ASC
";

$stmtDepartments = $conn->prepare($sqlDepartments);
$stmtDepartments->execute();
$departments = $stmtDepartments->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Tổng cán bộ
|--------------------------------------------------------------------------
*/

$totalMembers = $conn->query("
SELECT COUNT(*)
FROM apparatus_members
WHERE status='active'
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| Tổng đơn vị
|--------------------------------------------------------------------------
*/

$totalDepartments = count($departments);

/*
|--------------------------------------------------------------------------
| Chủ tịch UBND
|--------------------------------------------------------------------------
*/

$sqlLeader = "
SELECT *
FROM apparatus_members
WHERE status='active'
AND position LIKE '%Chủ tịch%'
LIMIT 1
";

$stmtLeader = $conn->prepare($sqlLeader);
$stmtLeader->execute();
$leader = $stmtLeader->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Các đơn vị trực thuộc</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="../public/css/departments.css">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>


<div class="department-banner">

    <div class="container">

        <h1>
            <i class="fas fa-building"></i>
            Các đơn vị trực thuộc
        </h1>

        <p>
            Danh sách các phòng ban, đơn vị chuyên môn trực thuộc
            UBND xã Mỹ Hương.
        </p>

    </div>

</div>

<div class="container my-4">

<div class="row">

<div class="col-lg-8">

<div class="page-card">

<h3>

<i class="fas fa-circle-info"></i>

Giới thiệu

</h3>

<p>

Các đơn vị trực thuộc UBND xã Mỹ Hương có nhiệm vụ tham mưu,
quản lý và tổ chức thực hiện các lĩnh vực chuyên môn,
đáp ứng nhu cầu phục vụ người dân và doanh nghiệp.

</p>

</div>

<div class="row stats-row">

<div class="col-md-4">

<div class="stat-card">

<i class="fas fa-building"></i>

<h2>

<?= $totalDepartments ?>

</h2>

<p>

Đơn vị

</p>

</div>

</div>

<div class="col-md-4">

<div class="stat-card">

<i class="fas fa-users"></i>

<h2>

<?= $totalMembers ?>

</h2>

<p>

Cán bộ

</p>

</div>

</div>

<div class="col-md-4">

<div class="stat-card">

<i class="fas fa-user-tie"></i>

<h2>

<?= $leader ? 1 : 0 ?>

</h2>

<p>

Lãnh đạo

</p>

</div>

</div>

</div>

<!-- DANH SÁCH PHÒNG BAN BẮT ĐẦU -->
 <div class="row mt-4">

<?php foreach ($departments as $dept): ?>

<?php

$sql = "
SELECT *
FROM apparatus_members
WHERE department = ?
AND status='active'
ORDER BY display_order ASC,id ASC
LIMIT 1
";

$stmt = $conn->prepare($sql);
$stmt->execute([$dept['department']]);

$manager = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<div class="col-lg-6 col-md-6 mb-4">

<div class="department-card">

<div class="department-header">

<div class="department-icon">

<i class="fas fa-building"></i>

</div>

<div>

<h4>

<?= htmlspecialchars($dept['department']) ?>

</h4>

<span>

<?= $dept['total_members'] ?>

cán bộ

</span>

</div>

</div>

<div class="department-body">

<?php if(!empty($manager['avatar'])): ?>

<img
src="uploads/apparatus/<?= htmlspecialchars($manager['avatar']) ?>"
class="manager-avatar">

<?php else: ?>

<img
src="assets/images/default-avatar.png"
class="manager-avatar">

<?php endif; ?>

<div class="manager-info">

<h5>

<?= htmlspecialchars($manager['full_name']) ?>

</h5>

<p class="position">

<?= htmlspecialchars($manager['position']) ?>

</p>

<p>

<i class="fas fa-phone"></i>

<?= htmlspecialchars($manager['phone']) ?>

</p>

<p>

<i class="fas fa-envelope"></i>

<?= htmlspecialchars($manager['email']) ?>

</p>

</div>

</div>

<div class="department-footer">

<a
href="department-detail.php?department=<?= urlencode($dept['department']) ?>"
class="btn btn-primary btn-sm">

<i class="fas fa-eye"></i>

Xem chi tiết

</a>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

</div>



<!-- ===========================
SIDEBAR
=========================== -->

<div class="col-lg-4">

<div class="sidebar-card">

<h4>

<i class="fas fa-address-card"></i>

Thông tin

</h4>

<ul>

<li>

<i class="fas fa-building"></i>

<?= $totalDepartments ?>

đơn vị

</li>

<li>

<i class="fas fa-users"></i>

<?= $totalMembers ?>

cán bộ

</li>

<li>

<i class="fas fa-user-tie"></i>

UBND xã Mỹ Hương

</li>

</ul>

</div>



<div class="sidebar-card">

<h4>

<i class="fas fa-phone"></i>

Liên hệ

</h4>

<p>

<i class="fas fa-map-marker-alt"></i>

UBND xã Mỹ Hương

</p>

<p>

<i class="fas fa-phone"></i>

0292 xxxx xxx

</p>

<p>

<i class="fas fa-envelope"></i>

ubnd@myhuong.gov.vn

</p>

</div>



<div class="sidebar-card">

<h4>

<i class="fas fa-clock"></i>

Giờ làm việc

</h4>

<p>

Thứ Hai - Thứ Sáu

</p>

<p>

Sáng

07:00 - 11:30

</p>

<p>

Chiều

13:00 - 17:00

</p>

</div>

</div>

</div>

</div>


<?php include "../includes/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
