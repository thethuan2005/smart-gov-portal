<?php
if(session_status()==PHP_SESSION_NONE){
    session_start();
}
?>
<?php
if (!isset($pageTitle)) {
    $pageTitle = "Smart Gov Portal";
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title><?= $pageTitle ?></title>

<meta
name="description"
content="Hệ thống hỗ trợ tra cứu thủ tục hành chính bằng AI">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
rel="stylesheet">

<link
rel="stylesheet"
href="/smart-gov-portal/assets/css/style.css">

<link
rel="stylesheet"
href="/smart-gov-portal/assets/css/responsive.css">

</head>

<body>

<div class="wrapper">