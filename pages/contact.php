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
        'address'=>'Ấp Xẻo Gừa, xã Mỹ Hương, huyện Mỹ Tú, tỉnh Sóc Trăng',
        'phone'=>'',
        'email'=>'',
        'google_map'=>'',
        'working_time'=>'Thứ 2 - Thứ 6: 07:30 - 17:00'
    ];
}

// XỬ LÝ LINK GOOGLE MAPS EMBED CHUẨN MẶC ĐỊNH
$default_map = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3927.844783478546!2d105.8153403!3d9.7214695!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31a04d5b7a0f3d45%3A0x63351d38243a41b2!2zVUJORCBYw6MgTeG7uSBIxrDGoW5n!5e0!3m2!1svi!2s!4v1700000000000!5m2!1svi!2s";

// Nếu trong DB có link embed thì dùng, nếu chứa link dạng share thường (không có embed) hoặc rỗng thì dùng link chuẩn mặc định
$map_url = !empty($setting['google_map']) && strpos($setting['google_map'], 'embed') !== false 
    ? $setting['google_map'] 
    : $default_map;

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
                    <?= htmlspecialchars($website['working_time'] ?? 'Thứ 2 - Thứ 6: 07:30 - 17:00') ?>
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
                            <p>Ủy ban nhân dân xã Mỹ Hương</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="icon bg-danger-subtle">
                            <i class="bi bi-geo-alt-fill text-danger"></i>
                        </div>
                        <div>
                            <span>Địa chỉ</span>
                            <h6><?= htmlspecialchars($setting['address'] ?? 'Ấp Xẻo Gừa, xã Mỹ Hương, huyện Mỹ Tú, tỉnh Sóc Trăng') ?></h6>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="icon bg-success-subtle">
                            <i class="bi bi-telephone-fill text-success"></i>
                        </div>
                        <div>
                            <span>Điện thoại</span>
                            <h6><?= htmlspecialchars($setting['phone'] ?? 'Chưa cập nhật') ?></h6>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="icon bg-warning-subtle">
                            <i class="bi bi-envelope-fill text-warning"></i>
                        </div>
                        <div>
                            <span>Email</span>
                            <h6><?= htmlspecialchars($setting['email'] ?? 'Chưa cập nhật') ?></h6>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="icon bg-info-subtle">
                            <i class="bi bi-clock-fill text-info"></i>
                        </div>
                        <div>
                            <span>Giờ làm việc</span>
                            <h6><?= nl2br(htmlspecialchars($setting['working_time'] ?? 'Giờ hành chính')) ?></h6>
                        </div>
                    </div>
                    <?php if(!empty($setting['facebook'])): ?>
                    <div class="contact-item">
                        <div class="icon bg-primary-subtle">
                            <i class="bi bi-facebook text-primary"></i>
                        </div>
                        <div>
                            <span>Facebook</span>
                            <h6>
                                <a href="<?= htmlspecialchars($setting['facebook']) ?>" target="_blank">
                                    Trang Facebook UBND
                                </a>
                            </h6>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="map-card shadow-sm h-100 p-3 bg-white rounded-3">
                    <div class="map-header mb-3">
                        <div class="map-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div>
                            <h3>Vị trí UBND Xã Mỹ Hương</h3>
                            <p>Bản đồ chỉ đường đến trụ sở làm việc</p>
                        </div>
                    </div>
                    
                    <div class="map-wrapper" style="width: 100%; height: 400px; border-radius: 12px; overflow: hidden;">
                        <iframe
                            src="<?= htmlspecialchars($map_url) ?>"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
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
                        <p class="mb-0"><?= htmlspecialchars($setting['phone'] ?? 'Đang cập nhật') ?></p>
                        <a href="tel:<?= htmlspecialchars($setting['phone'] ?? '') ?>" class="btn btn-outline-primary mt-3">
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
                        <p class="mb-0"><?= htmlspecialchars($setting['email'] ?? 'Đang cập nhật') ?></p>
                        <a href="mailto:<?= htmlspecialchars($setting['email'] ?? '') ?>" class="btn btn-outline-success mt-3">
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
                        <p class="mb-0"><?= htmlspecialchars($setting['site_name'] ?? 'UBND Xã Mỹ Hương') ?></p>
                        <a href="/smart-gov-portal/pages/home.php" class="btn btn-outline-danger mt-3">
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
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        Tiếp nhận phản ánh trong giờ hành chính.
                                    </li>
                                    <li class="list-group-item">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        Thông tin cá nhân được bảo mật.
                                    </li>
                                    <li class="list-group-item">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        Các phản ánh sẽ được chuyển đến bộ phận chuyên môn.
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <i class="bi bi-clock-fill text-primary me-2"></i>
                                        Thời gian phản hồi dự kiến từ 01–03 ngày làm việc.
                                    </li>
                                    <li class="list-group-item">
                                        <i class="bi bi-envelope-fill text-warning me-2"></i>
                                        Kết quả phản hồi sẽ được gửi qua Email hoặc điện thoại (nếu cung cấp).
                                    </li>
                                    <li class="list-group-item">
                                        <i class="bi bi-shield-lock-fill text-danger me-2"></i>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>