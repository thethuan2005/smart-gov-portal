<?php
// Bật hiển thị tất cả các lỗi PHP
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">

    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand fw-bold text-primary"
           href="/smart-gov-portal/">
            XÃ MỸ HƯƠNG
        </a>

        <!-- Mobile -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbar">

            <ul class="navbar-nav mx-auto">

                <!-- Trang chủ -->
                <li class="nav-item">
                    <a class="nav-link <?= $current=="index.php" ? "active" : "" ?>"
                       href="/smart-gov-portal/">
                        TRANG CHỦ
                    </a>
                </li>

                <!-- Giới thiệu -->
                <li class="nav-item dropdown-hover">

                    <a class="nav-link">
                        GIỚI THIỆU
                    </a>

                    <div class="mega-menu">

                        <div class="mega-column">

                            <h6>Thông tin chung</h6>

                            <a href="/smart-gov-portal/pages/about.php">
                                Giới thiệu chung
                            </a>

                            <a href="/smart-gov-portal/pages/natural.php">
                                Điều kiện tự nhiên
                            </a>

                           <a href="/smart-gov-portal/pages/economy.php">
                                Kinh tế - Xã hội
                            </a>

                        </div>

                        <div class="mega-column">

                            <h6>Tổ chức</h6>

                            <a href="/smart-gov-portal/pages/apparatus.php">
                                Bộ máy tổ chức
                            </a>

                            <a href="/smart-gov-portal/pages/leadership.php">
                                Lãnh đạo UBND
                            </a>

                            <a href="/smart-gov-portal/pages/departments.php">
                                Các đơn vị trực thuộc
                            </a>


                        </div>

                    </div>

                </li>

                <!-- Tin tức -->
               <li class="nav-item dropdown-hover">
                    <a class="nav-link"
                       href="#">
                        TIN TỨC
                    </a>
                <div class="mega-menu-guide">
                            <h6>Giới thiệu</h6>
                            <div class="guide-menu">
                                <a href="/smart-gov-portal/pages/news-about.php">
                                    Tổng quan
                                </a>

                                <a href="/smart-gov-portal/pages/editorial-board.php">
                                    Ban biên tập
                                </a>
                                 <a href="/smart-gov-portal/pages/news.php">
                                    Tin tức đã xuất bản
                                </a>
                </li>

                <!-- Thủ tục -->
                 <li class="nav-item dropdown-hover">

                        <a class="nav-link" href="#">
                            THỦ TỤC
                        </a>

                        <div class="mega-menu-guide">

                            <h6>Hướng dẫn</h6>

                            <div class="guide-menu">

                                <a href="/smart-gov-portal/pages/overview.php">
                                    Tổng quan
                                </a>

                                 <a href="/smart-gov-portal/pages/procedure-documents.php">
                                    Thành phần hồ sơ
                                </a>

                                 <a href="/smart-gov-portal/pages/processing-time.php">
                                    Thời gian - Cơ quan giải quyết
                                </a>
                                
                                <a href="/smart-gov-portal/pages/fee.php">
                                    Lệ phí
                                </a>
                            </div>

                        </div>

                    </li>

                <!-- Liên hệ -->
                <li class="nav-item">
                    <a class="nav-link"
                       href="/smart-gov-portal/pages/contact.php">
                        LIÊN HỆ
                    </a>
                </li>

            </ul>

            <!-- Button -->
            <div class="d-flex align-items-center">

                <?php if(isset($_SESSION['user'])): ?>

                    <a href="/smart-gov-portal/user/logout.php"
                       onclick="return confirm('Bạn có chắc chắn muốn đăng xuất không?');"
                       class="btn btn-outline-primary me-2">
                        Đăng xuất
                    </a>

                <?php else: ?>

                    <a href="/smart-gov-portal/public/login.php"
                       class="btn btn-outline-primary me-2">
                        Đăng nhập
                    </a>

                <?php endif; ?>

                <a href="/smart-gov-portal/pages/chatbot.php"
                   class="btn btn-primary">
                    <i class="bi bi-robot"></i> AI
                </a>

            </div>

        </div>

    </div>

</nav>

<div style="height:82px;"></div>

<style>

/*==================================================
NAVBAR
==================================================*/

.navbar{
    z-index:99999;
}

.navbar-nav .nav-link{
    font-size:17px;
    font-weight:600;
    padding:22px 18px;
    color:#1f2937;
    transition:.25s;
}

.navbar-nav .nav-link:hover{
    color:#0d6efd;
}

.navbar-nav .nav-link.active{
    color:#0d6efd !important;
}

/*==================================================
DROPDOWN
==================================================*/

.dropdown-hover{
    position:relative;
}

/*==================================================
MENU HƯỚNG DẪN
==================================================*/

.mega-menu-guide{

    position:absolute;

    top:100%;

    left:50%;

    transform:translateX(-50%) translateY(12px);

    width:290px;

    background:#fff;

    border-radius:16px;

    border-top:4px solid #0d6efd;

    padding:18px;

    box-shadow:0 18px 40px rgba(0,0,0,.12);

    opacity:0;

    visibility:hidden;

    pointer-events:none;

    transition:.25s ease;

}

.dropdown-hover:hover .mega-menu-guide{

    opacity:1;

    visibility:visible;

    pointer-events:auto;

    transform:translateX(-50%) translateY(0);

}

/*==================================================
TIÊU ĐỀ
==================================================*/

.mega-menu-guide h6{

    margin:0;

    margin-bottom:15px;

    padding-bottom:10px;

    border-bottom:2px solid #edf2f7;

    color:#0d6efd;

    font-size:20px;

    font-weight:700;

}

/*==================================================
DANH SÁCH
==================================================*/

.guide-menu{

    display:flex;

    flex-direction:column;

    gap:5px;

}

/*==================================================
ITEM
==================================================*/

.guide-menu a{

    display:flex;

    align-items:center;

    gap:12px;

    padding:11px 14px;

    text-decoration:none;

    border-radius:10px;

    color:#334155;

    font-size:16px;

    font-weight:600;

    transition:.25s;

}

.guide-menu a i{

    width:20px;

    font-size:17px;

    color:#0d6efd;

    text-align:center;

}

.guide-menu a:hover{

    background:#eef5ff;

    color:#0d6efd;

    padding-left:20px;

}

/*==================================================
MOBILE
==================================================*/

@media(max-width:991px){

.mega-menu-guide{

    position:static;

    width:100%;

    transform:none;

    opacity:1;

    visibility:visible;

    pointer-events:auto;

    box-shadow:none;

    border:1px solid #e5e7eb;

    border-radius:12px;

    margin-top:10px;

}

.dropdown-hover:hover .mega-menu-guide{

    transform:none;

}

.guide-menu a{

    padding:12px;

}

}
</style>