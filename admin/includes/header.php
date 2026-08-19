</br>
</br>

<style>
    /* Import Font chữ Inter chuẩn UI/UX hiện đại */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=display');

/* --- NÂNG CẤP SIDEBAR CHUYÊN NGHIỆP --- */
.sidebar {
    width: 270px;
    background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%) !important; /* Tone màu Dark Slate ẩn hiện đại */
    min-height: 100vh;
    padding: 0 !important;
    margin: 0;
    box-sizing: border-box;
    font-family: 'Inter', -apple-system, sans-serif;
    border-right: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 4px 0 24px rgba(0, 0, 0, 0.12);
}

/* 1. Phần Logo Thương Hiệu */
.sidebar .logo {
    padding: 28px 24px 20px 24px;
    text-align: left;
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    background: rgba(255, 255, 255, 0.02);
}

.sidebar .logo h3 {
    color: #ffffff;
    font-size: 1.35rem;
    font-weight: 800;
    margin: 0;
    letter-spacing: 0.8px;
    background: linear-gradient(135deg, #38bdf8 0%, #818cf8 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent; /* Hiệu ứng chữ chuyển màu Gradient */
}

.sidebar .logo small {
    color: #94a3b8;
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 1.5px;
    display: block;
    margin-top: 3px;
}

/* 2. Danh sách Menu */
.sidebar-menu {
    list-style: none !important;
    padding: 20px 16px !important;
    margin: 0 !important;
}

.sidebar-menu li {
    list-style: none !important;
    border: none !important;
    margin: 3px 0 !important;
    padding: 0 !important;
}

/* 3. Tiêu đề Phân Nhóm */
.sidebar-menu .menu-header {
    font-size: 0.68rem !important;
    font-weight: 700 !important;
    color: #64748b !important; /* Màu xám Slate dịu mắt */
    letter-spacing: 1.2px;
    padding: 20px 12px 8px 12px !important;
    text-transform: uppercase;
    background: transparent !important;
}

/* 4. Các Nút Menu Tương Tác */
.sidebar-menu li a {
    display: flex !important;
    align-items: center !important;
    gap: 14px !important;
    padding: 11px 16px !important;
    color: #cbd5e1 !important;
    text-decoration: none !important;
    border-radius: 10px !important;
    font-size: 0.9rem !important;
    font-weight: 500 !important;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
    position: relative;
}

.sidebar-menu li a i {
    font-size: 1.15rem !important;
    width: 22px;
    text-align: center;
    color: #94a3b8;
    transition: transform 0.2s ease, color 0.2s ease;
}

/* 5. Hiệu ứng Hover (Rê chuột) */
.sidebar-menu li a:hover {
    background-color: rgba(255, 255, 255, 0.06) !important;
    color: #ffffff !important;
    transform: translateX(4px); /* Trượt nhẹ sang phải */
}

.sidebar-menu li a:hover i {
    color: #38bdf8; /* Icon sáng xanh khi Hover */
    transform: scale(1.1);
}

/* 6. Trạng Thái Đang Chọn (ACTIVE) */
.sidebar-menu li.active a {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important; /* Xanh Royal sang trọng */
    color: #ffffff !important;
    font-weight: 600 !important;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
}

.sidebar-menu li.active a i {
    color: #ffffff !important;
}

/* Thanh vạch sáng nhỏ cạnh menu Active */
.sidebar-menu li.active a::before {
    content: '';
    position: absolute;
    left: -16px;
    top: 20%;
    height: 60%;
    width: 4px;
    background-color: #38bdf8;
    border-radius: 0 4px 4px 0;
}

/* 7. Nút Đăng Xuất */
.sidebar-menu .menu-logout {
    margin-top: 25px !important;
    padding-top: 18px !important;
    border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
}

.sidebar-menu .menu-logout a {
    color: #f87171 !important;
}

.sidebar-menu .menu-logout a:hover {
    background-color: rgba(239, 68, 68, 0.12) !important;
    color: #fca5a5 !important;
}

.sidebar-menu .menu-logout a i {
    color: #f87171 !important;
}
/* --- RESET VÀ SỬA LỖI SIDEBAR LỘN XỘN --- */
.sidebar {
    width: 260px;
    background-color: #0d6efd !important; /* Xanh mượt chuẩn Admin */
    min-height: 100vh;
    padding: 0 !important;
    margin: 0;
    box-sizing: border-box;
}

/* Phần Logo */
.sidebar .logo {
    padding: 25px 20px 15px 20px;
    text-align: left;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}
.sidebar .logo h3 {
    color: #ffffff;
    font-size: 1.4rem;
    font-weight: 800;
    margin: 0;
    letter-spacing: 0.5px;
}
.sidebar .logo small {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 1px;
}

/* Reset danh sách Menu */
.sidebar-menu {
    list-style: none !important;
    padding: 15px 12px !important;
    margin: 0 !important;
}

/* Tẩy sạch các viền gạch dư thừa của CSS cũ */
.sidebar-menu li {
    list-style: none !important;
    border: none !important;
    border-bottom: none !important;
    margin: 0 !important;
    padding: 0 !important;
}

/* Tiêu đề phân nhóm (TỔNG QUAN, DỊCH VỤ...) */
.sidebar-menu .menu-header {
    font-size: 0.68rem !important;
    font-weight: 700 !important;
    color: rgba(255, 255, 255, 0.55) !important;
    letter-spacing: 0.8px;
    padding: 18px 12px 6px 12px !important;
    text-transform: uppercase;
    background: transparent !important;
}

/* Các Nút Menu */
.sidebar-menu li a {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    padding: 10px 14px !important;
    color: rgba(255, 255, 255, 0.88) !important;
    text-decoration: none !important;
    border-radius: 8px !important;
    font-size: 0.9rem !important;
    font-weight: 500 !important;
    transition: background 0.2s, color 0.2s;
}

.sidebar-menu li a i {
    font-size: 1.1rem !important;
    width: 20px;
    text-align: center;
}

/* Hiệu ứng Rê chuột & Đang ở trang hiện tại (Active) */
.sidebar-menu li a:hover {
    background-color: rgba(255, 255, 255, 0.12) !important;
    color: #ffffff !important;
}

.sidebar-menu li.active a {
    background-color: #ffffff !important;
    color: #0d6efd !important; /* Đổi chữ thành xanh dương */
    font-weight: 700 !important;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

/* Mục Đăng xuất */
.sidebar-menu .menu-logout {
    margin-top: 20px !important;
    padding-top: 15px !important;
    border-top: 1px solid rgba(255, 255, 255, 0.15) !important;
}
.sidebar-menu .menu-logout a {
    color: #fca5a5 !important;
}
.sidebar-menu .menu-logout a:hover {
    background-color: rgba(239, 68, 68, 0.2) !important;
    color: #ffffff !important;
}
</style>