<?php

$pageTitle = "Điều kiện tự nhiên";

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

/*=========================================
LẤY THÔNG TIN ĐIỀU KIỆN TỰ NHIÊN
==========================================*/

$stmt = $conn->prepare("
SELECT *
FROM natural_conditions
WHERE id=1
");

$stmt->execute();

$natural = $stmt->fetch(PDO::FETCH_ASSOC);


/*=========================================
NẾU CHƯA CÓ DỮ LIỆU
==========================================*/

if(!$natural){

    $natural = [

        'title' => 'Điều kiện tự nhiên',

        'banner' => '',

        'location' => '',

        'terrain' => '',

        'climate' => '',

        'hydrology' => '',

        'resources' => '',

        'environment' => '',

        'image1' => '',

        'image2' => '',

        'image3' => ''

    ];

}


/*=========================================
LẤY CÀI ĐẶT WEBSITE
==========================================*/

$stmt = $conn->prepare("
SELECT *
FROM website_settings
LIMIT 1
");

$stmt->execute();

$settings = $stmt->fetch(PDO::FETCH_ASSOC);


/*=========================================
GIÁ TRỊ MẶC ĐỊNH
==========================================*/

$site_name = $settings['site_name'] ?? 'UBND Xã Mỹ Hương';

$logo = $settings['logo'] ?? '';

$phone = $settings['phone'] ?? '';

$email = $settings['email'] ?? '';

$address = $settings['address'] ?? '';

$stmt = $conn->query("SELECT * FROM natural_conditions LIMIT 1");
$natural = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($natural['title']) ?> - <?= htmlspecialchars($site_name) ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/natural.css">

</head>

<body>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>
<!-- Banner -->

<div class="container my-5">

<div class="row">

<!-- Nội dung -->

<div class="col-lg-8">

<!-- Vị trí -->

<div class="card natural-card mb-4">

<div class="card-header">

<i class="bi bi-geo-alt-fill"></i>

Vị trí địa lý

</div>

<div class="card-body">

<?= nl2br(htmlspecialchars($natural['location'])) ?>

</div>

</div>

<!-- Địa hình -->

<div class="card natural-card mb-4">

<div class="card-header">

<i class="bi bi-image-fill"></i>

Địa hình

</div>

<div class="card-body">

<?= nl2br(htmlspecialchars($natural['terrain'])) ?>

</div>

</div>

<!-- Khí hậu -->

<div class="card natural-card mb-4">

<div class="card-header">

<i class="bi bi-cloud-sun-fill"></i>

Khí hậu

</div>

<div class="card-body">

<?= nl2br(htmlspecialchars($natural['climate'])) ?>

</div>

</div>

<!-- Thủy văn -->

<div class="card natural-card mb-4">

<div class="card-header">

<i class="bi bi-water"></i>

Thủy văn

</div>

<div class="card-body">

<?= nl2br(htmlspecialchars($natural['hydrology'])) ?>

</div>

</div>

<!-- Tài nguyên -->

<div class="card natural-card mb-4">

<div class="card-header">

<i class="bi bi-tree-fill"></i>

Tài nguyên thiên nhiên

</div>

<div class="card-body">

<?= nl2br(htmlspecialchars($natural['resources'])) ?>

</div>

</div>

<!-- Môi trường -->

<div class="card natural-card">

<div class="card-header">

<i class="bi bi-globe-asia-australia"></i>

Môi trường

</div>

<div class="card-body">

<?= nl2br(htmlspecialchars($natural['environment'])) ?>

</div>

</div>

</div>
<div class="col-lg-4">

<!-- Thời tiết -->

<div class="card weather-card mb-4">

<div class="card-header">

🌤 Thời tiết hiện tại

</div>

<div class="card-body">

<div id="weather">

Đang tải...

</div>

</div>

</div>

<!-- Đồng hồ -->

<div class="card weather-card mb-4">

<div class="card-header">

🕒 Thời gian

</div>

<div class="card-body">

<h2 id="clock">

00:00:00

</h2>

<p id="today">

Đang tải...

</p>

</div>

</div>

<!-- Thư viện ảnh -->

<div class="card weather-card">

<div class="card-header">

📷 Hình ảnh thiên nhiên

</div>

<div class="card-body">

<?php if($natural['image1']!=''): ?>

<img
src="../uploads/natural/<?= htmlspecialchars($natural['image1']) ?>"
class="gallery-image mb-3">

<?php endif; ?>

<?php if($natural['image2']!=''): ?>

<img
src="../uploads/natural/<?= htmlspecialchars($natural['image2']) ?>"
class="gallery-image mb-3">

<?php endif; ?>

<?php if($natural['image3']!=''): ?>

<img
src="../uploads/natural/<?= htmlspecialchars($natural['image3']) ?>"
class="gallery-image">

<?php endif; ?>

</div>

</div>

</div>

</div>

</div>
<?php include "../includes/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function updateClock(){

    const now = new Date();

    const days = [
        "Chủ nhật",
        "Thứ Hai",
        "Thứ Ba",
        "Thứ Tư",
        "Thứ Năm",
        "Thứ Sáu",
        "Thứ Bảy"
    ];

    let h = String(now.getHours()).padStart(2,'0');

    let m = String(now.getMinutes()).padStart(2,'0');

    let s = String(now.getSeconds()).padStart(2,'0');

    document.getElementById("clock").innerHTML =
        h + ":" + m + ":" + s;

    document.getElementById("today").innerHTML =

        days[now.getDay()] +

        ", "

        + now.getDate().toString().padStart(2,'0')

        + "/"

        + (now.getMonth()+1).toString().padStart(2,'0')

        + "/"

        + now.getFullYear();

}

updateClock();

setInterval(updateClock,1000);

fetch("https://api.open-meteo.com/v1/forecast?latitude=10.0452&longitude=105.7469&current=temperature_2m,relative_humidity_2m,wind_speed_10m,wind_direction_10m,weather_code")

.then(response=>response.json())

.then(data=>{

    const c=data.current;

    let html="";

    html+="<h2>"+c.temperature_2m+"°C</h2>";

    html+="<p><strong>Nhiệt độ hiện tại</strong></p>";

    html+="<hr>";

    html+="<p>💧 Độ ẩm: "+c.relative_humidity_2m+"%</p>";

    html+="<p>🌬 Tốc độ gió: "+c.wind_speed_10m+" km/h</p>";

    html+="<p>🧭 Hướng gió: "+c.wind_direction_10m+"°</p>";

    html+="<p>🕒 Cập nhật: "+c.time+"</p>";

    document.getElementById("weather").innerHTML=html;

});
</script>

</body>

</html>