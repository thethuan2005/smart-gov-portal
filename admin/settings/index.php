<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

/* ==========================
   CẬP NHẬT WEBSITE
========================== */

if($_SERVER['REQUEST_METHOD'] == "POST"){

    $site_name    = trim($_POST['site_name']);
    $email        = trim($_POST['email']);
    $phone        = trim($_POST['phone']);
    $address      = trim($_POST['address']);
    $google_map   = trim($_POST['google_map']);
    $working_time = trim($_POST['working_time']);
    $facebook     = trim($_POST['facebook']);


    // Lấy dữ liệu cũ

    $stmt = $conn->query("SELECT * FROM website_settings WHERE id=1");
    $website = $stmt->fetch(PDO::FETCH_ASSOC);

    /* ======================
        Upload Banner
    ======================= */

    $banner = $website['banner'];

    if(isset($_FILES['banner']) && $_FILES['banner']['error']==0){

        $uploadDir = __DIR__."/../../uploads/banner/";

        if(!is_dir($uploadDir)){
            mkdir($uploadDir,0777,true);
        }

        $ext = strtolower(pathinfo($_FILES['banner']['name'],PATHINFO_EXTENSION));

        $allow = ['jpg','jpeg','png','gif','webp'];

        if(in_array($ext,$allow)){

            $banner = time().'_'.basename($_FILES['banner']['name']);

            move_uploaded_file(
                $_FILES['banner']['tmp_name'],
                $uploadDir.$banner
            );

        }

    }


    /* ======================
        UPDATE DATABASE
    ======================= */

    $sql = "

    UPDATE website_settings SET

        site_name=?,
        banner=?,

        email=?,
        phone=?,
        address=?,
        google_map=?,
        working_time=?,
        facebook=?
 
    WHERE id=1

    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([

        $site_name,
        $banner,
        $email,
        $phone,
        $address,
        $google_map,
        $working_time,
        $facebook,       

    ]);

header("Location: index.php?success=1");
exit;
}

/* ==========================
    LẤY DỮ LIỆU
========================== */

$stmt = $conn->query("SELECT * FROM website_settings WHERE id=1");
$website = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$_SESSION['admin']['id']]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Cài đặt Website</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/admin.css">
<link rel="stylesheet" href="../assets/css/settings.css">


</head>

<body>

<?php require_once "../includes/sidebar.php"; ?>

<div class="main">

<?php require_once "../includes/header.php"; ?>

<div class="content">

<?php if(isset($_GET['success'])): ?>

<div class="alert alert-success alert-dismissible fade show">

<i class="bi bi-check-circle-fill me-2"></i>

Đã cập nhật thông tin website thành công.

<button class="btn-close" data-bs-dismiss="alert"></button>

</div>

<?php endif; ?>

<div class="page-header">

<div>

<h2>

<i class="bi bi-gear-fill text-primary"></i>

Cài đặt Website

</h2>

<p class="text-muted">

Quản lý banner thông tin website.

</p>

</div>

<button

form="websiteForm"

type="submit"

class="btn btn-primary">

<i class="bi bi-floppy-fill me-2"></i>

Lưu thay đổi

</button>
<p class="text-muted">

<!-- Quản lý banner thông tin website. -->

</p>
</div>

<form
id="websiteForm"
method="POST"
enctype="multipart/form-data">

<div class="row g-4">

    <!-- ================= Banner ================= -->

    <div class="col-lg-4">

        <div class="card setting-card h-100">

            <div class="card-header">

                <h5 class="mb-0">
                    <i class="bi bi-image-fill text-primary me-2"></i>
                    Banner Website
                </h5>

            </div>

            <div class="card-body text-center">

                <?php if(!empty($website['banner'])): ?>

                    <img
                        src="/smart-gov-portal/uploads/banner/<?= htmlspecialchars($website['banner']) ?>"
                        id="previewBanner"
                        class="preview-image">

                <?php else: ?>

                    <div
                        class="preview-empty"
                        id="previewBanner">

                        <i class="bi bi-card-image"></i>

                    </div>

                <?php endif; ?>

                <input
                    type="file"
                    name="banner"
                    class="form-control mt-3"
                    accept="image/*"
                    onchange="previewBanner(this)">

                <small class="text-muted">
                    <!-- JPG • PNG • WEBP -->
                </small>

            </div>

        </div>

    </div>

    <!-- ================= Nội dung ================= -->

    <div class="col-lg-8">

        <!-- Website -->

        <div class="card setting-card mb-4">

            <div class="card-header">

                <h5 class="mb-0">

                    <i class="bi bi-globe2 text-warning me-2"></i>

                    Thông tin Website

                </h5>

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Tên Website

                        </label>

                        <input
                            type="text"
                            name="site_name"
                            class="form-control"
                            value="<?= htmlspecialchars($website['site_name']) ?>">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Email

                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?= htmlspecialchars($website['email']) ?>">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">

                            Điện thoại

                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="<?= htmlspecialchars($website['phone']) ?>">

                    </div>

                </div>

            </div>

        </div>

        <!-- Liên hệ -->

        <div class="card setting-card">

            <div class="card-header">

                <h5 class="mb-0">

                    <i class="bi bi-building text-primary me-2"></i>

                    Thông tin liên hệ

                </h5>

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-12 mb-3">

                        <label class="form-label">

                            Địa chỉ

                        </label>

                        <input
                            type="text"
                            name="address"
                            class="form-control"
                            value="<?= htmlspecialchars($website['address']) ?>">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Giờ làm việc

                        </label>

                        <input
                            type="text"
                            name="working_time"
                            class="form-control"
                            value="<?= htmlspecialchars($website['working_time']) ?>">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Facebook

                        </label>

                        <input
                            type="text"
                            name="facebook"
                            class="form-control"
                            value="<?= htmlspecialchars($website['facebook']) ?>">

                    </div>

                    <div class="col-md-12">

                        <label class="form-label">

                            Google Map

                        </label>

                        <textarea
                            rows="6"
                            name="google_map"
                            class="form-control"><?= htmlspecialchars($website['google_map']) ?></textarea>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</form>

</div>

</div>
<script>

function previewBanner(input){

    if(input.files && input.files[0]){

        const reader = new FileReader();

        reader.onload = function(e){

            let img = document.getElementById("previewBanner");

            if(!img){

                const empty = document.querySelector(".preview-empty");

                empty.outerHTML =
                '<img id="previewBanner" class="preview-image">';

                img = document.getElementById("previewBanner");

            }

            img.src = e.target.result;

        }

        reader.readAsDataURL(input.files[0]);

    }

}



</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
