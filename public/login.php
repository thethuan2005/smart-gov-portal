<!doctype html>
<html lang="vi">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Đăng nhập | Smart Gov</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background: linear-gradient(135deg,#0d6efd,#3bb2ff);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Segoe UI',sans-serif;
}

.login-box{
    width:100%;
    max-width:760px;   /* Thu nhỏ form */
}

.role-card{
    border:none;
    border-radius:20px;
    transition:.3s;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
}

.role-card:hover{
    transform:translateY(-5px);
}

.icon{
    font-size:55px;
    color:#0d6efd;
}

.admin .icon{
    color:#dc3545;
}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-xl-10">

<div class="card border-0 rounded-5 shadow-lg">

<div class="card-body p-5">

<div class="text-center mb-5">

<h1 class="fw-bold">

ĐĂNG NHẬP TRANG THÔNG TIN

</h1>

<p class="text-muted">

Vui lòng chọn để tiếp tục đăng nhập

</p>

</div>

<div class="row g-4">

<div class="col-md-6">

<div class="card role-card h-100">

<div class="card-body text-center p-5">

<i class="bi bi-person-circle icon"></i>

<h3 class="mt-4">

Người dân

</h3>

<p class="text-muted">

Đăng nhập để sử dụng dịch vụ công trực tuyến, tra cứu hồ sơ và nhận hỗ trợ AI.

</p>

<a

href="/smart-gov-portal/user/login.php"

class="btn btn-primary btn-lg w-100">

<!-- <i class="bi bi-box-arrow-in-right"></i> -->

Đăng nhập Người dân

</a>

</div>

</div>

</div>

<div class="col-md-6">

<div class="card role-card admin h-100">

<div class="card-body text-center p-5">

<i class="bi bi-shield-lock icon"></i>

<h3 class="mt-4">

Cán bộ

</h3>

<p class="text-muted">

Đăng nhập để quản lý hồ sơ, thủ tục hành chính và hệ thống.

</p>

<a

href="/smart-gov-portal/admin/login.php"

class="btn btn-danger btn-lg w-100">

<!-- <i class="bi bi-shield-lock-fill"></i> -->

Đăng nhập Cán bộ

</a>

</div>

</div>

</div>

</div>

<div class="text-center mt-5">

<a href="../index.php" class="text-decoration-none">

<!-- <i class="bi bi-arrow-left"></i> -->

Quay lại Trang chủ

</a>

</div>

</div>

</div>

</div>

</div>

</div>

</body>
</html>