
<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

$setting = $conn->query("SELECT * FROM website_settings LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$stmt = $conn->query("SELECT * FROM website_settings LIMIT 1");
$website = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$setting){
    $setting=[
        'site_name'=>'UBND Xã Mỹ Hương',
        'address'=>'',
        'phone'=>'',
        'email'=>'',
        'google_map'=>''
    ];
}
require_once "../includes/header.php";

require_once "../includes/navbar.php";
?>
<link rel="stylesheet" href="../public/css/contact.css">

<section class="page-banner">
    <div class="container">
        <div class="page-banner-content">
            <h1>Liên hệ UBND Xã Mỹ Hương</h1>
            <p>
                Chúng tôi luôn sẵn sàng tiếp nhận mọi ý kiến đóng góp, phản ánh,
                kiến nghị và hỗ trợ người dân trong quá trình tra cứu thông tin,
                thực hiện thủ tục hành chính và sử dụng các dịch vụ trực tuyến.
            </p>
            <div class="banner-info">
                <div class="info-item">
                    <i class="bi bi-clock-history"></i>
                    <?= htmlspecialchars($website['working_time']) ?>
               </div>

            </div>
        </div>
    </div>
</section>




<section class="contact-section py-5">
    <div class="container">
        <div class="row g-4 align-items-stretch">
<div class="col-lg-5">
    <div class="contact-card shadow">
        <div class="contact-header">
            <div class="contact-icon">
                <i class="bi bi-building"></i>
            </div>
            <div>
                <h3>Thông tin liên hệ</h3>
                <p>
                    Ủy ban nhân dân xã Mỹ Hương
                </p>
            </div>
        </div>
        <div class="contact-item">
            <div class="icon bg-danger-subtle">
                <i class="bi bi-geo-alt-fill text-danger"></i>
            </div>
            <div>
                <span>Địa chỉ</span>
                <h6>
                    <?= htmlspecialchars($setting['address']) ?>
                </h6>
            </div>
        </div>
        <div class="contact-item">
            <div class="icon bg-success-subtle">
                <i class="bi bi-telephone-fill text-success"></i>
            </div>
            <div>
                <span>Điện thoại</span>
                <h6>
                    <?= htmlspecialchars($setting['phone']) ?>
                </h6>
            </div>
        </div>
        <div class="contact-item">
            <div class="icon bg-warning-subtle">
                <i class="bi bi-envelope-fill text-warning"></i>
            </div>
            <div>
                <span>Email</span>
                <h6>
                    <?= htmlspecialchars($setting['email']) ?>
                </h6>
            </div>
        </div>
        <div class="contact-item">
            <div class="icon bg-info-subtle">
                <i class="bi bi-clock-fill text-info"></i>
            </div>
            <div>
                <span>Giờ làm việc</span>
                <h6>
                    <?= nl2br(htmlspecialchars($setting['working_time'])) ?>
                </h6>
            </div>
        </div>
        <div class="contact-item">
            <div class="icon bg-primary-subtle">
                <i class="bi bi-facebook text-primary"></i>
            </div>
            <div>
                <span>Facebook</span>
                <h6>
                    <a href="<?= htmlspecialchars($setting['facebook']) ?>"
                       target="_blank">
                        Trang Facebook UBND
                    </a>
                </h6>
            </div>
        </div>
    </div>
</div>
<div class="col-lg-7">

    <div class="map-card">

        <div class="map-header">

            <div class="map-icon">
                <i class="bi bi-geo-alt-fill"></i>
            </div>
            <div>
                <h3>Vị trí UBND Xã Mỹ Hương</h3>
                <p>
                    Bản đồ chỉ đường đến trụ sở làm việc
                </p>
            </div>
        </div>
        <?php if (!empty($setting['google_map'])): ?>
            <div class="map-wrapper">
                <iframe
                    src="<?= htmlspecialchars($setting['google_map']) ?>"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        <?php else: ?>
            <div class="map-empty">
                <i class="bi bi-map"></i>
                <h5>Chưa cấu hình Google Maps</h5>
                <p>
                    Quản trị viên chưa thêm liên kết bản đồ.
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>
 </div>
    </div>
</section>
<section class="py-5 bg-light">

<div class="container">

<div class="row g-4">

<div class="col-lg-4">

<div class="card border-0 shadow-sm text-center h-100">

<div class="card-body">

<div class="display-6 text-primary mb-3">

<i class="bi bi-telephone-fill"></i>

</div>

<h5>Hotline</h5>

<p class="mb-0">

<?= htmlspecialchars($setting['phone']) ?>

</p>

<a
href="tel:<?= htmlspecialchars($setting['phone']) ?>"
class="btn btn-outline-primary mt-3">

Gọi ngay

</a>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card border-0 shadow-sm text-center h-100">

<div class="card-body">

<div class="display-6 text-success mb-3">

<i class="bi bi-envelope-fill"></i>

</div>

<h5>Email</h5>

<p class="mb-0">

<?= htmlspecialchars($setting['email']) ?>

</p>

<a
href="mailto:<?= htmlspecialchars($setting['email']) ?>"
class="btn btn-outline-success mt-3">

Gửi Email

</a>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card border-0 shadow-sm text-center h-100">

<div class="card-body">

<div class="display-6 text-danger mb-3">

<i class="bi bi-globe2"></i>

</div>

<h5>Website</h5>

<p class="mb-0">

<?= htmlspecialchars($setting['site_name']) ?>

</p>

<a
href="/"
class="btn btn-outline-danger mt-3">

Trang chủ

</a>

</div>

</div>

</div>

</div>

</div>

</section>


<section class="py-5">

<div class="container">

<div class="row">

<div class="col-lg-12">

<div class="card border-0 shadow-sm">

<div class="card-body">

<h4 class="mb-4">

<i class="bi bi-info-circle-fill text-primary"></i>

Lưu ý

</h4>

<div class="row">

<div class="col-md-6">

<ul class="list-group list-group-flush">

<li class="list-group-item">

<i class="bi bi-check-circle-fill text-success"></i>

Tiếp nhận phản ánh trong giờ hành chính.

</li>

<li class="list-group-item">

<i class="bi bi-check-circle-fill text-success"></i>

Thông tin cá nhân được bảo mật.

</li>

<li class="list-group-item">

<i class="bi bi-check-circle-fill text-success"></i>

Các phản ánh sẽ được chuyển đến bộ phận chuyên môn.

</li>

</ul>

</div>

<div class="col-md-6">

<ul class="list-group list-group-flush">

<li class="list-group-item">

<i class="bi bi-clock-fill text-primary"></i>

Thời gian phản hồi dự kiến từ 01–03 ngày làm việc.

</li>

<li class="list-group-item">

<i class="bi bi-envelope-fill text-warning"></i>

Kết quả phản hồi sẽ được gửi qua Email hoặc điện thoại (nếu cung cấp).

</li>

<li class="list-group-item">

<i class="bi bi-shield-lock-fill text-danger"></i>

Không gửi thông tin sai sự thật hoặc nội dung vi phạm pháp luật.

</li>

</ul>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</section>

<?php require_once "../includes/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>



