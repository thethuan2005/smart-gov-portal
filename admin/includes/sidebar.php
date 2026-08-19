<div class="sidebar">

    <!-- LOGO -->
    <div class="logo">
        <h3>SMART GOV</h3>
        <small>ADMIN PANEL</small>
    </div>

    <?php $current_page = $_SERVER['REQUEST_URI']; ?>

    <ul class="sidebar-menu">

        <!-- TỔNG QUAN -->
        <li class="menu-header">TỔNG QUAN</li>
        <li class="<?= (strpos($current_page, 'dashboard.php') !== false) ? 'active' : '' ?>">
            <a href="/smart-gov-portal/admin/dashboard.php">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- DỊCH VỤ HÀNH CHÍNH -->
        <li class="menu-header">DỊCH VỤ HÀNH CHÍNH</li>
        <li class="<?= (strpos($current_page, '/procedures') !== false) ? 'active' : '' ?>">
            <a href="/smart-gov-portal/admin/procedures">
                <i class="bi bi-file-earmark-text-fill"></i>
                <span>Thủ tục hành chính</span>
            </a>
        </li>
        <li class="<?= (strpos($current_page, '/categories') !== false) ? 'active' : '' ?>">
            <a href="/smart-gov-portal/admin/categories/index.php">
                <i class="bi bi-folder-fill"></i>
                <span>Lĩnh vực / Danh mục</span>
            </a>
        </li>

        <!-- QUẢN LÝ NỘI DUNG -->
        <li class="menu-header">QUẢN LÝ NỘI DUNG</li>
        <li class="<?= (strpos($current_page, '/news') !== false) ? 'active' : '' ?>">




            <!-- DROPDOWN: TRANG GIỚI THIỆU -->
        <?php 
            $is_about_active = (strpos($current_page, '/admin/about') !== false || strpos($current_page, '/admin/pages') !== false);
        ?>
        <li class="has-submenu <?= $is_about_active ? 'active' : '' ?>">
            <a href="#aboutSubmenu" data-bs-toggle="collapse" aria-expanded="<?= $is_about_active ? 'true' : 'false' ?>" class="dropdown-toggle d-flex justify-content-between align-items-center">
                <span>
                    <i class="bi bi-info-circle-fill"></i>
                    <span>Giới thiệu</span>
                </span>
              
            </a>
            
            <ul class="collapse submenu list-unstyled ps-3 <?= $is_about_active ? 'show' : '' ?>" id="aboutSubmenu">
                <!-- Nhóm 1: Thông tin chung -->
                <li class="submenu-header text-muted small fw-bold mt-2">THÔNG TIN CHUNG</li>
                <li>
                    <a href="/smart-gov-portal/admin/about/index.php">
                         Giới thiệu chung
                    </a>
                </li>
              
                <li>
                    <a href="/smart-gov-portal/admin/about/natural.php">
                         Điều kiện tự nhiên
                    </a>
                </li>
                <li>
                    <a href="/smart-gov-portal/admin/about/economy.php">
                        Kinh tế - Xã hội
                    </a>
                </li>
                <!-- Nhóm 2: Tổ chức -->
                <li class="submenu-header text-muted small fw-bold mt-2">TỔ CHỨC</li>
                <li>
                    <a href="/smart-gov-portal/admin/apparatus/index.php">
                         Bộ máy tổ chức
                    </a>
                </li>
            </ul>
        </li>

            <li class="<?= (strpos($current_page, '/news') !== false) ? 'active' : '' ?>">
                <a href="/smart-gov-portal/admin/news/index.php">
                <i class="bi bi-newspaper"></i>
                  <span>Tin tức & Sự kiện</span>
                </a>
            </li>

        <li class="<?= (strpos($current_page, '/faq') !== false) ? 'active' : '' ?>">
            <a href="/smart-gov-portal/admin/faq">
                <i class="bi bi-question-circle-fill"></i>
                <span>Hỏi đáp (FAQ)</span>
            </a>
        </li>

        <!-- CẤU HÌNH HỆ THỐNG -->
        <li class="menu-header">HỆ THỐNG</li>
        <li class="<?= (strpos($current_page, '/users') !== false) ? 'active' : '' ?>">
            <a href="/smart-gov-portal/admin/users">
                <i class="bi bi-people-fill"></i>
                <span>Tài khoản người dùng</span>
            </a>
        </li>



        <li class="<?= (strpos($current_page, '/settings') !== false) ? 'active' : '' ?>">
            <a href="/smart-gov-portal/admin/settings/index.php">
                <i class="bi bi-gear-fill"></i>
                <span>Cài đặt chung</span>
            </a>
        </li>

        <!-- ĐĂNG XUẤT -->
        <li class="menu-logout">
            <a href="/smart-gov-portal/admin/logout.php" onclick="return confirm('Bạn có chắc chắn muốn đăng xuất?');">
                <i class="bi bi-box-arrow-right"></i>
                <span>Đăng xuất</span>
            </a>
        </li>

    </ul>

</div>


<style>
    
    /* Custom Sidebar Menu */
.sidebar-menu {
    padding: 0;
    list-style: none;
}

/* Menu Header (TỔNG QUAN, QUẢN LÝ NỘI DUNG...) */
.sidebar-menu .menu-header {
    padding: 12px 25px 5px 20px;
    font-size: 0.75rem;
    font-weight: 700;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}

/* Các thẻ Li chính */
.sidebar-menu li a {
    display: flex;
    align-items: center;
    padding: 10px 20px;
    color: #b3c0ce;
    text-decoration: none;
    font-size: 0.92rem;
    transition: all 0.2s ease-in-out;
}

.sidebar-menu li a:hover,
.sidebar-menu li.active > a {
    color: #ffffff;
    background-color: rgba(255, 255, 255, 0.08);
}

/* SUBMENU CONTAINER */
.sidebar-menu .submenu {
    background-color: rgba(0, 0, 0, 0.25); /* Nền tối hơn sidebar một chút */
    padding: 5px 0 10px 0 !important;
    margin: 0;
    list-style: none;
}

/* Tiêu đề phân nhóm nhỏ trong submenu (THÔNG TIN CHUNG, TỔ CHỨC) */
.sidebar-menu .submenu-header {
    padding: 10px 20px 4px 35px !important;
    font-size: 0.7rem !important;
    font-weight: 700 !important;
    color: #00d2ff !important; /* Màu xanh nổi bật để phân biệt nhóm */
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Item Menu Con */
.sidebar-menu .submenu li a {
    padding: 8px 20px 8px 38px !important; /* Thụt lề chuẩn */
    font-size: 0.88rem !important;
    color: #adb5bd !important; /* Màu chữ sáng, dễ đọc */
    border-radius: 0 !important; /* Bỏ bo góc thô */
    background: transparent !important;
    border: none !important;
}

.sidebar-menu .submenu li a:hover {
    color: #ffffff !important;
    background-color: rgba(255, 255, 255, 0.05) !important;
}

/* Trạng thái Active của Menu con */
.sidebar-menu .submenu li.active a,
.sidebar-menu .submenu li a.active {
    color: #38ef7d !important; /* Nhấn màu xanh mint nhạt hoặc trắng khi active */
    font-weight: 600;
}

/* Xoay mũi tên khi collapse */
.sidebar-menu .has-submenu .arrow {
    transition: transform 0.3s ease;
    font-size: 0.75rem;
}

.sidebar-menu .has-submenu a[aria-expanded="true"] .arrow {
    transform: rotate(180deg);
}
/* 1. Tắt màu nền xanh mặc định của nút cha (Giới thiệu) */
.sidebar-menu li.has-submenu > a,
.sidebar-menu li.has-submenu.active > a,
.sidebar-menu li.has-submenu > a:focus {
    background-color: transparent !important;
    background: none !important;
    color: #ffffff !important;
    box-shadow: none !important;
}

/* 2. Tắt màu nền xanh của toàn bộ các mục menu con */
.sidebar-menu .submenu,
.sidebar-menu .submenu li,
.sidebar-menu .submenu li a {
    background-color: transparent !important;
    background: none !important;
    box-shadow: none !important;
    border: none !important;
}

/* 3. Màu chữ menu con (Chữ sáng rõ trên nền tối) */
.sidebar-menu .submenu li a {
    color: #b3c0ce !important; /* Màu xám sáng */
    padding: 8px 15px 8px 35px !important; /* Thụt lề nhẹ cho gọn */
    display: block;
}

/* 4. Hiệu ứng Hover (Rê chuột vào chỉ đổi màu chữ hoặc sáng nền nhẹ) */
.sidebar-menu .submenu li a:hover {
    color: #ffffff !important;
    background-color: rgba(255, 255, 255, 0.05) !important; /* Nền mờ nhẹ, không dùng màu xanh */
}

/* 5. Khi trang đó đang active (Đang chọn) */
.sidebar-menu .submenu li.active a,
.sidebar-menu .submenu li a.active {
    color: #20c997 !important; /* Đổi sang màu chữ xanh ngọc/trắng để phân biệt, HOÀN TOÀN KHÔNG DÙNG NỀN */
    font-weight: 600;
}

/* 6. Tiêu đề nhóm (THÔNG TIN CHUNG, TỔ CHỨC) */
.sidebar-menu .submenu-header {
    background: transparent !important;
    color: #6c757d !important;
    font-size: 0.7rem !important;
    font-weight: 700 !important;
    padding: 10px 15px 4px 25px !important;
    letter-spacing: 0.5px;
}
    </style>