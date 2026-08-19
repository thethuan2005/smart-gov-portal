<?php

$pageTitle = "Kinh tế - Xã hội";

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

/*=====================================================
=            LẤY THÔNG TIN KINH TẾ - XÃ HỘI            =
=====================================================*/

$stmt = $conn->prepare("
    SELECT *
    FROM economy_social
    LIMIT 1
");

$stmt->execute();

$economy = $stmt->fetch(PDO::FETCH_ASSOC);

/*=====================================================
=                 NẾU CHƯA CÓ DỮ LIỆU                  =
=====================================================*/

if (!$economy) {

    $economy = [

        'title' => 'Kinh tế - Xã hội',

        'banner' => '',

        'introduction' => '',

        'agriculture' => '',

        'industry' => '',

        'commerce' => '',

        'services' => '',

        'economy_note' => '',

        'population' => '',

        'education' => '',

        'healthcare' => '',

        'culture' => '',

        'employment' => '',

        'social_security' => '',

        'security' => '',

        'environment' => '',

        'image1' => '',

        'image2' => '',

        'image3' => ''

    ];
}

/*=====================================================
=              LẤY THỐNG KÊ THEO NĂM                  =
=====================================================*/

$stmt = $conn->prepare("
    SELECT *
    FROM economy_statistics
    ORDER BY year ASC
");

$stmt->execute();

$statistics = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*=====================================================
=          CHUẨN BỊ DỮ LIỆU CHO BIỂU ĐỒ               =
=====================================================*/

$years = [];

$incomeData = [];

$agricultureData = [];

$industryData = [];

$commerceData = [];

$servicesData = [];

foreach ($statistics as $row) {

    $years[] = $row['year'];

    $incomeData[] = (float)$row['income'];

    $agricultureData[] = (float)$row['agriculture_percent'];

    $industryData[] = (float)$row['industry_percent'];

    $commerceData[] = (float)$row['commerce_percent'];

    $servicesData[] = (float)$row['services_percent'];
}

/*=====================================================
=       LẤY DỮ LIỆU NĂM MỚI NHẤT MẶC ĐỊNH             =
=====================================================*/

$currentStatistic = [];

if (!empty($statistics)) {

    $currentStatistic = end($statistics);

} else {

    $currentStatistic = [

        'year' => date("Y"),

        'agriculture_percent' => 0,

        'industry_percent' => 0,

        'commerce_percent' => 0,

        'services_percent' => 0,

        'income' => 0,

        'note' => ''

    ];
}

/*=====================================================
=            LẤY THÔNG TIN WEBSITE                    =
=====================================================*/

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

?>
<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title><?= htmlspecialchars($economy['title']) ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="../public/css/economy-social.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>


<!-- Banner -->

<div class="container my-5">

<div class="row">

<div class="col-lg-8">






<!-- KINH TẾ -->

<div class="card mb-4">

<div class="card-header bg-success text-white">

<i class="bi bi-bar-chart-fill"></i>

Kinh tế

</div>

<div class="card-body">

<canvas id="economicChart"></canvas>

</div>

</div>



<div class="card mb-4">

<div class="card-header bg-primary text-white">

<i class="bi bi-graph-up-arrow"></i>

Thu nhập bình quân đầu người

</div>

<div class="card-body">

<canvas id="incomeChart"></canvas>

</div>

</div>



<div class="card mb-4">

<div class="card-header bg-warning">

Nông nghiệp

</div>

<div class="card-body">

<?= nl2br(htmlspecialchars($economy['agriculture'])) ?>

</div>

</div>



<div class="card mb-4">

<div class="card-header bg-secondary text-white">

Công nghiệp

</div>

<div class="card-body">

<?= nl2br(htmlspecialchars($economy['industry'])) ?>

</div>

</div>



<div class="card mb-4">

<div class="card-header bg-info text-white">

Thương mại

</div>

<div class="card-body">

<?= nl2br(htmlspecialchars($economy['commerce'])) ?>

</div>

</div>



<div class="card mb-4">

<div class="card-header bg-dark text-white">

Dịch vụ

</div>

<div class="card-body">

<?= nl2br(htmlspecialchars($economy['services'])) ?>

</div>

</div>



<div class="card mb-5">

<div class="card-header bg-success text-white">

Đánh giá chung

</div>

<div class="card-body">

<?= nl2br(htmlspecialchars($economy['economy_note'])) ?>

</div>

</div>



<!-- XÃ HỘI -->

<h3 class="mb-4">

<i class="bi bi-people-fill"></i>

Xã hội

</h3>
<!-- Dân số -->

<div class="card mb-4">

    <div class="card-header bg-primary text-white">

        <i class="bi bi-people-fill"></i>

        Dân số

    </div>

    <div class="card-body">
<?= nl2br(htmlspecialchars($economy['population'])) ?>  
    </div>

</div>




<!-- Giáo dục -->

<div class="card mb-4">

    <div class="card-header bg-success text-white">

        <i class="bi bi-mortarboard-fill"></i>

        Giáo dục

    </div>
    
<div class="card-body">


       <?= nl2br(htmlspecialchars($economy['education'])) ?>  



</div>
</div>

<!-- Y tế -->

<div class="card mb-4">

    <div class="card-header bg-danger text-white">

        <i class="bi bi-heart-pulse-fill"></i>

        Y tế

    </div>

    <div class="card-body">

        <?= nl2br(htmlspecialchars($economy['healthcare'])) ?>

    </div>

</div>


<!-- Văn hóa -->

<div class="card mb-4">

    <div class="card-header bg-warning">

        <i class="bi bi-music-note-beamed"></i>

        Văn hóa

    </div>

    <div class="card-body">

        <?= nl2br(htmlspecialchars($economy['culture'])) ?>

    </div>

</div>


<!-- Lao động -->

<div class="card mb-4">

    <div class="card-header bg-info text-white">

        <i class="bi bi-briefcase-fill"></i>

        Lao động - Việc làm

    </div>

    <div class="card-body">

        <?= nl2br(htmlspecialchars($economy['employment'])) ?>

    </div>

</div>


<!-- An sinh xã hội -->

<div class="card mb-4">

    <div class="card-header bg-secondary text-white">

        <i class="bi bi-shield-check"></i>

        An sinh xã hội

    </div>

    <div class="card-body">

        <?= nl2br(htmlspecialchars($economy['social_security'])) ?>

    </div>

</div>


<!-- Quốc phòng -->

<div class="card mb-4">

    <div class="card-header bg-dark text-white">

        <i class="bi bi-shield-fill-check"></i>

        Quốc phòng - An ninh

    </div>

    <div class="card-body">

        <?= nl2br(htmlspecialchars($economy['security'])) ?>

    </div>

</div>


<!-- Môi trường -->

<div class="card mb-5">

    <div class="card-header bg-success text-white">

        <i class="bi bi-tree-fill"></i>

        Môi trường

    </div>

    <div class="card-body">

        <?= nl2br(htmlspecialchars($economy['environment'])) ?>

    </div>

</div>

</div>


<!-- Sidebar -->

<div class="col-lg-4">

    <!-- Báo cáo năm mới nhất -->

    <div class="card mb-4 shadow">

        <div class="card-header bg-primary text-white">

            <i class="bi bi-calendar-event"></i>

            Báo cáo mới nhất

        </div>

        <div class="card-body">

            <h3 class="text-center">

                <?= $currentStatistic['year']; ?>

            </h3>

            <hr>

            <p>

                <?= nl2br(htmlspecialchars($currentStatistic['note'])) ?>

            </p>

        </div>

    </div>


    <!-- Thống kê -->

    <div class="card mb-4 shadow">

        <div class="card-header bg-success text-white">

            <i class="bi bi-bar-chart-line-fill"></i>

            Thống kê

        </div>

        <div class="card-body">

            <table class="table">

                <tr>

                    <td>Nông nghiệp</td>

                    <td><strong><?= $currentStatistic['agriculture_percent'] ?>%</strong></td>

                </tr>

                <tr>

                    <td>Công nghiệp</td>

                    <td><strong><?= $currentStatistic['industry_percent'] ?>%</strong></td>

                </tr>

                <tr>

                    <td>Thương mại</td>

                    <td><strong><?= $currentStatistic['commerce_percent'] ?>%</strong></td>

                </tr>

                <tr>

                    <td>Dịch vụ</td>

                    <td><strong><?= $currentStatistic['services_percent'] ?>%</strong></td>

                </tr>

                <tr>

                    <td>Thu nhập</td>

                    <td>

                        <strong>

                            <?= number_format($currentStatistic['income'],1) ?>

                            triệu

                        </strong>

                    </td>

                </tr>

            </table>

        </div>

    </div>
        <!-- Thư viện ảnh -->

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            <i class="bi bi-images"></i>

            Thư viện ảnh

        </div>

        <div class="card-body">

            <?php if(!empty($economy['image1'])): ?>

                <img
                src="../uploads/economy_social/<?= htmlspecialchars($economy['image1']) ?>"
                class="img-fluid rounded mb-3 w-100">

            <?php endif; ?>


            <?php if(!empty($economy['image2'])): ?>

                <img
                src="../uploads/economy_social/<?= htmlspecialchars($economy['image2']) ?>"
                class="img-fluid rounded mb-3 w-100">

            <?php endif; ?>


            <?php if(!empty($economy['image3'])): ?>

                <img
                src="../uploads/economy_social/<?= htmlspecialchars($economy['image3']) ?>"
                class="img-fluid rounded w-100">

            <?php endif; ?>

        </div>

    </div>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

/*======================================
PIE CHART
=======================================*/

const economyChart = document.getElementById("economicChart");

new Chart(economyChart,{

    type:'pie',

    data:{

        labels:[
            'Nông nghiệp',
            'Công nghiệp',
            'Thương mại',
            'Dịch vụ'
        ],

        datasets:[{

            data:[

                <?= $currentStatistic['agriculture_percent']; ?>,

                <?= $currentStatistic['industry_percent']; ?>,

                <?= $currentStatistic['commerce_percent']; ?>,

                <?= $currentStatistic['services_percent']; ?>

            ],

            backgroundColor:[

                '#198754',

                '#fd7e14',

                '#0d6efd',

                '#dc3545'

            ]

        }]

    },

  options:{
    responsive:true,
    maintainAspectRatio:false,
    scales:{
        y:{
            beginAtZero:true
        }
    }
}

});


/*======================================
BAR CHART
=======================================*/

const incomeChart = document.getElementById("incomeChart");

new Chart(incomeChart,{

    type:'bar',

    data:{

        labels:<?= json_encode($years); ?>,

        datasets:[{

            label:'Thu nhập bình quân (triệu đồng)',

            data:<?= json_encode($incomeData); ?>,

            backgroundColor:'#0d6efd',

            borderRadius:8

        }]

    },

    options:{

        responsive:true,

        scales:{

            y:{

                beginAtZero:true

            }

        }

    }

});


</script>

</body>

</html>
