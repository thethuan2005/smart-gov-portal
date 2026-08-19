<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

/*=============================
    KẾT NỐI DATABASE
=============================*/

$db = new Database();
$conn = $db->connect();

/*=============================
    LẤY DỮ LIỆU
=============================*/

$sql = "SELECT * FROM natural_conditions LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->execute();

$natural = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$natural) {

    $conn->exec("
        INSERT INTO natural_conditions
        (
            title,
            banner,
            location,
            terrain,
            climate,
            hydrology,
            resources,
            environment,
            image1,
            image2,
            image3,
            created_at,
            updated_at
        )
        VALUES
        (
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            NOW(),
            NOW()
        )
    ");

    $stmt = $conn->prepare("SELECT * FROM natural_conditions LIMIT 1");
    $stmt->execute();
    $natural = $stmt->fetch(PDO::FETCH_ASSOC);
}

/*=============================
    THƯ MỤC UPLOAD
=============================*/

$bannerPath = "../../uploads/banner/";
$naturalPath = "../../uploads/natural/";

if (!is_dir($bannerPath)) {
    mkdir($bannerPath, 0777, true);
}

if (!is_dir($naturalPath)) {
    mkdir($naturalPath, 0777, true);
}

/*=============================
    LƯU DỮ LIỆU
=============================*/

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $title        = trim($_POST['title']);
    $location     = trim($_POST['location']);
    $terrain      = trim($_POST['terrain']);
    $climate      = trim($_POST['climate']);
    $hydrology    = trim($_POST['hydrology']);
    $resources    = trim($_POST['resources']);
    $environment  = trim($_POST['environment']);

    $banner = $natural['banner'];
    $image1 = $natural['image1'];
    $image2 = $natural['image2'];
    $image3 = $natural['image3'];

    /*=============================
        UPLOAD BANNER
    =============================*/

    if (!empty($_FILES['banner']['name'])) {

        $ext = pathinfo($_FILES['banner']['name'], PATHINFO_EXTENSION);

        $banner = time() . "_banner." . $ext;

        move_uploaded_file(
            $_FILES['banner']['tmp_name'],
            $bannerPath . $banner
        );
    }

    /*=============================
        IMAGE 1
    =============================*/

    if (!empty($_FILES['image1']['name'])) {

        $ext = pathinfo($_FILES['image1']['name'], PATHINFO_EXTENSION);

        $image1 = time() . "_1." . $ext;

        move_uploaded_file(
            $_FILES['image1']['tmp_name'],
            $naturalPath . $image1
        );
    }

    /*=============================
        IMAGE 2
    =============================*/

    if (!empty($_FILES['image2']['name'])) {

        $ext = pathinfo($_FILES['image2']['name'], PATHINFO_EXTENSION);

        $image2 = time() . "_2." . $ext;

        move_uploaded_file(
            $_FILES['image2']['tmp_name'],
            $naturalPath . $image2
        );
    }

    /*=============================
        IMAGE 3
    =============================*/

    if (!empty($_FILES['image3']['name'])) {

        $ext = pathinfo($_FILES['image3']['name'], PATHINFO_EXTENSION);

        $image3 = time() . "_3." . $ext;

        move_uploaded_file(
            $_FILES['image3']['tmp_name'],
            $naturalPath . $image3
        );
    }

    /*=============================
        UPDATE DATABASE
    =============================*/

    $sql = "
        UPDATE natural_conditions
        SET
            title       = ?,
            banner      = ?,
            location    = ?,
            terrain     = ?,
            climate     = ?,
            hydrology   = ?,
            resources   = ?,
            environment = ?,
            image1      = ?,
            image2      = ?,
            image3      = ?,
            updated_at  = NOW()
        WHERE id = ?
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $title,
        $banner,
        $location,
        $terrain,
        $climate,
        $hydrology,
        $resources,
        $environment,
        $image1,
        $image2,
        $image3,
        $natural['id']
    ]);

    /*=============================
        LOAD LẠI DỮ LIỆU
    =============================*/

    $stmt = $conn->prepare("SELECT * FROM natural_conditions WHERE id=?");
    $stmt->execute([$natural['id']]);
    $natural = $stmt->fetch(PDO::FETCH_ASSOC);

    $success = "Cập nhật dữ liệu thành công.";
}


if(!empty($_FILES['image1']['name'])){

    $ext = pathinfo($_FILES['image1']['name'], PATHINFO_EXTENSION);

    $fileName = time()."_1.".$ext;

    move_uploaded_file(
        $_FILES['image1']['tmp_name'],
        "../../uploads/natural/".$fileName
    );

    $stmt = $conn->prepare("
        UPDATE natural_conditions
        SET image1=?
        WHERE id=1
    ");

    $stmt->execute([$fileName]);
}


if(!empty($_FILES['image2']['name'])){

    $ext = pathinfo($_FILES['image2']['name'], PATHINFO_EXTENSION);

    $fileName = time()."_2.".$ext;

    move_uploaded_file(
        $_FILES['image2']['tmp_name'],
        "../../uploads/natural/".$fileName
    );

    $stmt = $conn->prepare("
        UPDATE natural_conditions
        SET image2=?
        WHERE id=1
    ");

    $stmt->execute([$fileName]);
}


if(!empty($_FILES['image3']['name'])){

    $ext = pathinfo($_FILES['image3']['name'], PATHINFO_EXTENSION);

    $fileName = time()."_3.".$ext;

    move_uploaded_file(
        $_FILES['image3']['tmp_name'],
        "../../uploads/natural/".$fileName
    );

    $stmt = $conn->prepare("
        UPDATE natural_conditions
        SET image3=?
        WHERE id=1
    ");

    $stmt->execute([$fileName]);
}





?>
<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quản lý Điều kiện tự nhiên</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../../assets/css/admin.css">

</head>

<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-primary mb-1">
                🌿 Quản lý Điều kiện tự nhiên
            </h2>

            <p class="text-muted mb-0">
                Chỉnh sửa toàn bộ nội dung hiển thị trên trang Điều kiện tự nhiên.
            </p>

        </div>

        <button
            type="submit"
            form="naturalForm"
            class="btn btn-primary px-4">

            💾 Lưu thay đổi

        </button>

    </div>

    <?php if(isset($success)): ?>

        <div class="alert alert-success">

            <?= $success ?>

        </div>

    <?php endif; ?>

    <form
        id="naturalForm"
        method="POST"
        enctype="multipart/form-data">

        <!-- Banner -->

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-primary text-white">

                Banner

            </div>

            <div class="card-body">

                <?php if(!empty($natural['banner'])): ?>

                    <img
                        src="../../uploads/banner/<?= htmlspecialchars($natural['banner']) ?>"
                        class="img-fluid rounded mb-3"
                        style="width:100%;max-height:300px;object-fit:cover;">

                <?php else: ?>

                    <div
                        class="border rounded d-flex align-items-center justify-content-center mb-3"
                        style="height:220px;background:#f8f9fa;">

                        Chưa có Banner

                    </div>

                <?php endif; ?>

                <label class="form-label">

                    Chọn Banner mới

                </label>

                <input
                    type="file"
                    class="form-control"
                    name="banner">

            </div>

        </div>

        <!-- Thông tin chung -->

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-primary text-white">

                Thông tin chung

            </div>

            <div class="card-body">

                <div class="mb-3">

                    <label class="form-label">

                        Tiêu đề

                    </label>

                    <input
                        type="text"
                        class="form-control"
                        name="title"
                        value="<?= htmlspecialchars($natural['title']) ?>">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Địa điểm

                    </label>

                    <textarea
                        class="form-control"
                        rows="4"
                        name="location"><?= htmlspecialchars($natural['location']) ?></textarea>

                </div>

            </div>

        </div>

        <!-- Địa hình -->

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-success text-white">

                🏞 Địa hình

            </div>

            <div class="card-body">

                <textarea
                    class="form-control"
                    rows="6"
                    name="terrain"><?= htmlspecialchars($natural['terrain']) ?></textarea>

            </div>

        </div>
                <!-- Khí hậu -->

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-info text-white">

                🌤 Khí hậu

            </div>

            <div class="card-body">

                <textarea
                    class="form-control"
                    rows="6"
                    name="climate"><?= htmlspecialchars($natural['climate']) ?></textarea>

            </div>

        </div>

        <!-- Thủy văn -->

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-primary text-white">

                🌊 Thủy văn

            </div>

            <div class="card-body">

                <textarea
                    class="form-control"
                    rows="6"
                    name="hydrology"><?= htmlspecialchars($natural['hydrology']) ?></textarea>

            </div>

        </div>

        <!-- Tài nguyên -->

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-success text-white">

                🌱 Tài nguyên thiên nhiên

            </div>

            <div class="card-body">

                <textarea
                    class="form-control"
                    rows="6"
                    name="resources"><?= htmlspecialchars($natural['resources']) ?></textarea>

            </div>

        </div>

        <!-- Môi trường -->

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-dark text-white">

                🌳 Môi trường

            </div>

            <div class="card-body">

                <textarea
                    class="form-control"
                    rows="6"
                    name="environment"><?= htmlspecialchars($natural['environment']) ?></textarea>

            </div>

        </div>

        <!-- Hình ảnh minh họa -->

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-warning">

                🖼 Hình ảnh minh họa

            </div>

            <div class="card-body">

                <div class="row">

                    <!-- Image 1 -->

                    <div class="col-md-4">

                        <label class="form-label fw-bold">

                            Ảnh 1

                        </label>

                        <?php if(!empty($natural['image1'])): ?>

                            <img
                                src="../../uploads/natural/<?= htmlspecialchars($natural['image1']) ?>"
                                class="img-fluid rounded shadow-sm mb-3"
                                style="height:180px;width:100%;object-fit:cover;">

                        <?php else: ?>

                            <div
                                class="border rounded d-flex align-items-center justify-content-center mb-3"
                                style="height:180px;background:#f8f9fa;">

                                Chưa có ảnh

                            </div>

                        <?php endif; ?>

                        <input
                            type="file"
                            name="image1"
                            class="form-control">

                    </div>

                    <!-- Image 2 -->

                    <div class="col-md-4">

                        <label class="form-label fw-bold">

                            Ảnh 2

                        </label>

                        <?php if(!empty($natural['image2'])): ?>

                            <img
                                src="../../uploads/natural/<?= htmlspecialchars($natural['image2']) ?>"
                                class="img-fluid rounded shadow-sm mb-3"
                                style="height:180px;width:100%;object-fit:cover;">

                        <?php else: ?>

                            <div
                                class="border rounded d-flex align-items-center justify-content-center mb-3"
                                style="height:180px;background:#f8f9fa;">

                                Chưa có ảnh

                            </div>

                        <?php endif; ?>

                        <input
                            type="file"
                            name="image2"
                            class="form-control">

                    </div>

                    <!-- Image 3 -->

                    <div class="col-md-4">

                        <label class="form-label fw-bold">

                            Ảnh 3

                        </label>

                        <?php if(!empty($natural['image3'])): ?>

                            <img
                                src="../../uploads/natural/<?= htmlspecialchars($natural['image3']) ?>"
                                class="img-fluid rounded shadow-sm mb-3"
                                style="height:180px;width:100%;object-fit:cover;">

                        <?php else: ?>

                            <div
                                class="border rounded d-flex align-items-center justify-content-center mb-3"
                                style="height:180px;background:#f8f9fa;">

                                Chưa có ảnh

                            </div>

                        <?php endif; ?>

                        <input
                            type="file"
                            name="image3"
                            class="form-control">

                    </div>

                </div>

            </div>

        </div>
                <!-- Action -->

        <div class="card shadow-sm border-0">

            <div class="card-body text-center">

                <button
                    type="submit"
                    class="btn btn-success btn-lg px-5">

                    <i class="fas fa-save"></i>

                    Lưu thay đổi

                </button>

            </div>

        </div>

    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

function previewImage(input, id){

    if(input.files && input.files[0]){

        const reader = new FileReader();

        reader.onload = function(e){

            document.getElementById(id).src = e.target.result;

        }

        reader.readAsDataURL(input.files[0]);

    }

}

</script>

</body>

</html>