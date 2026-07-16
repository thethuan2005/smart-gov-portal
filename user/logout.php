<?php
session_start();

// Xóa toàn bộ dữ liệu phiên
$_SESSION = [];

// Hủy session
session_destroy();

// Không cho trình duyệt lưu cache
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Chuyển về trang chủ
header("Location: /smart-gov-portal/pages/home.php");
exit;