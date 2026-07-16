<?php

$pageTitle = "Trang chủ";

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

/*
|--------------------------------------------------------------------------
| Thông tin website
|--------------------------------------------------------------------------
*/

$stmt = $conn->query("
SELECT *
FROM website_settings
LIMIT 1
");

$website = $stmt->fetch(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Banner
|--------------------------------------------------------------------------
*/

$banner = "../assets/images/hero-government.png";

if(!empty($website['banner'])){

    $banner = "../uploads/banner/".$website['banner'];

}

/*
|--------------------------------------------------------------------------
| Tin tức mới nhất
|--------------------------------------------------------------------------
*/

$news = $conn->query("
SELECT *
FROM news
WHERE status=1
ORDER BY created_at DESC
LIMIT 6
")->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Thủ tục mới nhất
|--------------------------------------------------------------------------
*/

$procedures = $conn->query("
SELECT
p.*,
c.category_name
FROM procedures p

LEFT JOIN categories c
ON c.id=p.category_id

WHERE p.status=1

ORDER BY p.created_at DESC

LIMIT 6
")->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Thống kê
|--------------------------------------------------------------------------
*/

$totalNews = $conn->query("
SELECT COUNT(*)
FROM news
WHERE status=1
")->fetchColumn();

$totalProcedure = $conn->query("
SELECT COUNT(*)
FROM procedures
WHERE status=1
")->fetchColumn();

$totalCategory = $conn->query("
SELECT COUNT(*)
FROM categories
")->fetchColumn();

require_once "../includes/header.php";
require_once "../includes/navbar.php";
?>
<link rel="stylesheet" href="../public/css/home.css">

<section class="hero">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<div class="hero-content">

<span class="badge bg-warning text-dark px-3 py-2 mb-4">

<?= htmlspecialchars($website['site_name'] ?? 'TRANG THÔNG TIN') ?>

</span>

<h1>

<?= htmlspecialchars($website['hero_title'] ?? 'Tra cứu thông tin thông minh bằng AI') ?>

</h1>

<p>

<?= htmlspecialchars($website['hero_description'] ?? 'Tra cứu nhanh thủ tục hành chính, tin tức và nhận hỗ trợ từ Trợ lý AI 24/7.') ?>

</p>

<div class="d-flex flex-wrap gap-3">

<a href="/smart-gov-portal/pages/procedures.php" class="btn btn-light hero-btn">

<i class="bi bi-search"></i>

Tra cứu thủ tục

</a>

<a href="/smart-gov-portal/pages/chatbot.php" class="btn btn-outline-light hero-btn">

<i class="bi bi-robot"></i>

Trợ lý AI

</a>

</div>

</div>

</div>

<div class="col-lg-6 text-center">

<div class="hero-image">

<img
src="<?= htmlspecialchars($banner) ?>"
class="img-fluid"
alt="Banner">

</div>

</div>

</div>

</div>

</section>






<div class="search-card">
    <h3 class="search-title">
        <!-- Tra cứu thông tin -->
    </h3>
    <p class="search-desc">
        Tìm kiếm tin tức, thủ tục hành chính và các thông tin của UBND xã.
    </p>
    <form action="/smart-gov-portal/pages/search.php" method="GET" class="search-form">
        <div class="search-box">
            <i class="bi bi-search search-icon"></i>
            <input
                type="search"
                name="q"
                class="search-input"
                placeholder="Nhập từ khóa cần tìm..."
                required>
            <button type="submit" class="search-btn">
                Tìm kiếm
            </button>
        </div>
    </form>
</div>




<!-- <section class="stats">
<div class="container">
<div class="row g-4">
<div class="col-lg-3 col-md-6">
<div class="stat-item">
<i class="bi bi-newspaper display-4 mb-3"></i>
</div>
</div>
<div class="col-lg-3 col-md-6">
<div class="stat-item">
<i class="bi bi-file-earmark-text display-4 mb-3"></i>
</div>
</div>
<div class="col-lg-3 col-md-6">
<div class="stat-item">
<i class="bi bi-folder2-open display-4 mb-3"></i>
</div>
</div>
<div class="col-lg-3 col-md-6">
<div class="stat-item">
<i class="bi bi-robot display-4 mb-3"></i>
</div>
</div>
</div>
</div>
</section> -->







<section class="py-5 bg-light">

<div class="container">

<div class="d-flex justify-content-between align-items-center mb-5">

<div class="section-title text-start mb-0">

<h2>

Tin tức mới nhất

</h2>

<p>

Cập nhật những thông tin và chính sách mới nhất.

</p>

</div>

<a
href="/smart-gov-portal/pages/news.php"
class="btn btn-outline-primary">

Xem tất cả

<!-- <i class="bi bi-arrow-right ms-2"></i> -->

</a>

</div>

<div class="row g-4">

<?php if(count($news)>0): ?>

<?php foreach($news as $row): ?>

<div class="col-lg-4 col-md-6">

<div class="news-card">

<?php

$image = !empty($row['thumbnail'])
? "../uploads/news/".$row['thumbnail']
: "../assets/images/no-image.jpg";

?>

<img
src="<?= $image ?>"
alt="<?= htmlspecialchars($row['title']) ?>">

<div class="news-body">

<div class="news-category">

Tin tức

</div>

<h4 class="news-title">

<?= htmlspecialchars($row['title']) ?>

</h4>

<p class="news-summary">

<?= mb_substr(strip_tags($row['summary']),0,120) ?>...

</p>

<div class="news-footer">

<div>

<i class="bi bi-calendar3"></i>

<?= date("d/m/Y",strtotime($row['published_at'])) ?>

</div>

<a
href="/smart-gov-portal/pages/news-detail.php?id=<?= $row['id'] ?>">

Đọc tiếp

<!-- <i class="bi bi-arrow-right"></i> -->

</a>

</div>

</div>

</div>

</div>

<?php endforeach; ?>

<?php else: ?>

<div class="col-12">

<div class="alert alert-info text-center">

Hiện chưa có tin tức nào.

</div>

</div>

<?php endif; ?>

</div>

</div>

</section>
<section class="py-5">

<div class="container">

<div class="d-flex justify-content-between align-items-center mb-5">

<div class="section-title text-start mb-0">

<h2>

Thủ tục hành chính nổi bật

</h2>

<p>

Tra cứu các thủ tục hành chính được người dân quan tâm nhiều nhất.

</p>

</div>

<a
href="/smart-gov-portal/pages/procedures.php"
class="btn btn-outline-primary">

Xem tất cả

<!-- <i class="bi bi-arrow-right ms-2"></i> -->

</a>

</div>

<div class="row g-4">

<?php if(count($procedures)>0): ?>

<?php foreach($procedures as $row): ?>

<div class="col-lg-4 col-md-6">

<div class="procedure-card">

<div class="d-flex justify-content-between mb-3">

<span class="badge bg-primary">

<?= htmlspecialchars($row['category_name']) ?>

</span>

<?php if($row['status']==1): ?>

<span class="badge bg-success">

Đang áp dụng

</span>

<?php endif; ?>

</div>

<h4>

<?= htmlspecialchars($row['title']) ?>

</h4>

<p>

<?= mb_substr(strip_tags($row['description']),0,130) ?>...

</p>

<div class="procedure-meta">

<span>

<i class="bi bi-clock-history text-primary"></i>

<?= htmlspecialchars($row['processing_time']) ?>

</span>

<span>

<i class="bi bi-cash-stack text-success"></i>

<?= htmlspecialchars($row['fee']) ?>

</span>

</div>

<a
href="procedure-detail.php?id=<?= $row['id'] ?>"
class="procedure-btn">

Xem chi tiết

<!-- <i class="bi bi-arrow-right ms-1"></i> -->

</a>

</div>

</div>

<?php endforeach; ?>

<?php else: ?>

<div class="col-12">

<div class="alert alert-warning text-center">

Chưa có thủ tục hành chính nào.

</div>

</div>

<?php endif; ?>

</div>

</div>

</section>

<section class="py-5 bg-light">

<div class="container">

<div class="section-title">

<h2>

Quy trình sử dụng

</h2>

<p>

Chỉ với vài bước đơn giản, bạn có thể tra cứu và thực hiện thủ tục hành chính nhanh chóng.

</p>

</div>

<div class="row g-4">

<div class="col-lg-3 col-md-6">

<div class="feature-card">

<i class="bi bi-search"></i>

<h4>

Bước 1

</h4>

<p>

Nhập tên thủ tục hoặc từ khóa cần tìm.

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="feature-card">

<i class="bi bi-list-check"></i>

<h4>

Bước 2

</h4>

<p>

Chọn đúng thủ tục từ kết quả hệ thống.

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="feature-card">

<i class="bi bi-file-earmark-text"></i>

<h4>

Bước 3

</h4>

<p>

Đọc hướng dẫn, hồ sơ, lệ phí và quy trình thực hiện.

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="feature-card">

<i class="bi bi-robot"></i>

<h4>

Bước 4

</h4>

<p>

Nếu cần, hãy hỏi Trợ lý AI để được hướng dẫn chi tiết.

</p>

</div>

</div>

</div>

</div>

</section>

<!-- <section class="py-5">

<div class="container">

<div class="section-title">

<h2>

Câu hỏi thường gặp

</h2>

<p>

Một số câu hỏi phổ biến khi thực hiện thủ tục hành chính.

</p>

</div>

<div class="row justify-content-center">

<div class="col-lg-10">

<div class="accordion" id="faqAccordion">

<div class="accordion-item mb-3 border-0 shadow-sm rounded">

<h2 class="accordion-header">

<button
class="accordion-button fw-bold"
type="button"
data-bs-toggle="collapse"
data-bs-target="#faq1">

Làm thế nào để tra cứu thủ tục hành chính?

</button>

</h2>

<div
id="faq1"
class="accordion-collapse collapse show"
data-bs-parent="#faqAccordion">

<div class="accordion-body">

Bạn chỉ cần nhập tên thủ tục hoặc từ khóa vào ô tìm kiếm trên trang chủ, hệ thống sẽ hiển thị các kết quả phù hợp.

</div>

</div>

</div>

<div class="accordion-item mb-3 border-0 shadow-sm rounded">

<h2 class="accordion-header">

<button
class="accordion-button collapsed fw-bold"
type="button"
data-bs-toggle="collapse"
data-bs-target="#faq2">

AI có thể hỗ trợ những gì?

</button>

</h2>

<div
id="faq2"
class="accordion-collapse collapse"
data-bs-parent="#faqAccordion">

<div class="accordion-body">

Trợ lý AI giúp giải đáp quy trình, hồ sơ, lệ phí, thời gian xử lý và hướng dẫn thực hiện thủ tục hành chính.

</div>

</div>

</div>

<div class="accordion-item mb-3 border-0 shadow-sm rounded">

<h2 class="accordion-header">

<button
class="accordion-button collapsed fw-bold"
type="button"
data-bs-toggle="collapse"
data-bs-target="#faq3">

Tra cứu có mất phí không?

</button>

</h2>

<div
id="faq3"
class="accordion-collapse collapse"
data-bs-parent="#faqAccordion">

<div class="accordion-body">

Hoàn toàn miễn phí. Người dân có thể tra cứu mọi lúc, mọi nơi trên máy tính hoặc điện thoại.

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</section> -->

<section class="py-5">

<div class="container">

<div class="card border-0 shadow-lg rounded-4 overflow-hidden">

<div class="card-body p-5 text-center">

<h2 class="fw-bold mb-4">

Cần hỗ trợ ngay?

</h2>

<p class="lead text-muted mb-4">

Trợ lý AI luôn sẵn sàng hỗ trợ bạn tra cứu thủ tục hành chính, hồ sơ cần chuẩn bị, thời gian giải quyết và các quy định liên quan.

</p>

<div class="d-flex justify-content-center gap-3 flex-wrap">

<a
href="chatbot.php"
class="btn btn-outline-primary btn-lg">

<i class="bi bi-robot"></i>

<!-- Trò chuyện với AI -->

</a>


</div>

</div>

</div>

</div>

</section>

<!-- Back To Top -->

<div class="back-top" id="backTop">

    <i class="bi bi-arrow-up"></i>

</div>

<?php require_once "../includes/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

window.addEventListener("scroll",function(){

    let navbar=document.querySelector(".navbar");

    if(window.scrollY>80){

        navbar.classList.add("scrolled");

    }else{

        navbar.classList.remove("scrolled");

    }

});

const topBtn=document.getElementById("backTop");

window.addEventListener("scroll",function(){

    if(window.scrollY>300){

        topBtn.classList.add("show");

    }else{

        topBtn.classList.remove("show");

    }

});

topBtn.onclick=function(){

    window.scrollTo({

        top:0,

        behavior:"smooth"

    });

}

const observer=new IntersectionObserver(entries=>{

    entries.forEach(entry=>{

        if(entry.isIntersecting){

            entry.target.classList.add("show");

        }

    });

});

document.querySelectorAll(".feature-card,.news-card,.procedure-card,.section-title")
.forEach(item=>{

    item.classList.add("fade-up");

    observer.observe(item);

});

function counter(){

    let counters=document.querySelectorAll(".counter");

    counters.forEach(counter=>{

        let target=parseInt(counter.innerText);

        let count=0;

        let speed=Math.ceil(target/60);

        let update=()=>{

            count+=speed;

            if(count>=target){

                counter.innerText=target;

            }else{

                counter.innerText=count;

                requestAnimationFrame(update);

            }

        }

        update();

    });

}

counter();

</script>

</body>

</html>


