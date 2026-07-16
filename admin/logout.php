<?php
session_start();

// Xóa toàn bộ dữ liệu session
$_SESSION = [];

// Hủy session
session_destroy();

// Chuyển về trang chủ người dùng
header("Location: /smart-gov-portal/pages/home.php");
exit;