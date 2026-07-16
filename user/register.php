<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();

require_once "../config/database.php";

$db=new Database();
$conn=$db->connect();

$error="";
$success="";

if(isset($_POST['register'])){

    $fullname=trim($_POST['fullname']);
    $username=trim($_POST['username']);
    $email=trim($_POST['email']);
    $phone=trim($_POST['phone']);
    $password=$_POST['password'];
    $confirm=$_POST['confirm'];

    if(
        empty($fullname)||
        empty($username)||
        empty($email)||
        empty($phone)||
        empty($password)||
        empty($confirm)
    ){

        $error="Vui lòng nhập đầy đủ thông tin.";

    }elseif($password!=$confirm){

        $error="Mật khẩu xác nhận không khớp.";

    }else{

        $check=$conn->prepare("SELECT id FROM users WHERE username=? OR email=?");

        $check->execute([$username,$email]);

        if($check->rowCount()>0){

            $error="Tên đăng nhập hoặc Email đã tồn tại.";

        }else{

            // Nếu hệ thống đang dùng MD5
            $password=md5($password);

            $sql=$conn->prepare("
                INSERT INTO users
                (
                    role_id,
                    fullname,
                    username,
                    password,
                    email,
                    phone,
                    avatar,
                    status,
                    created_at,
                    updated_at
                )
                VALUES
                (
                    2,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    '',
                    1,
                    NOW(),
                    NOW()
                )
            ");

            if($sql->execute([
                $fullname,
                $username,
                $password,
                $email,
                $phone
            ])){

                                $_SESSION['success']="Đăng ký thành công.";

                    header("Location:/smart-gov-portal/user/login.php");

                    exit;

            }else{

                $error="Có lỗi xảy ra.";

            }

        }

    }

}
?>
<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Đăng ký tài khoản</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:linear-gradient(135deg,#0d6efd,#49b3ff);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:'Segoe UI',sans-serif;
}

.register-card{
    width:100%;
    max-width:1050px;
    border:none;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 20px 60px rgba(0,0,0,.15);
}

.left-box{
    background:linear-gradient(160deg,#0d6efd,#1b7cff);
    color:#fff;
    padding:60px 45px;
    height:100%;
}

.left-box h2{
    font-weight:bold;
}

.left-box p{
    opacity:.9;
    line-height:28px;
}

.feature{
    margin-top:30px;
}

.feature p{
    margin-bottom:12px;
}

.right-box{
    background:#fff;
    padding:45px;
}

.form-control{
    border-radius:12px;
    height:48px;
}

.btn-register{
    border-radius:12px;
    height:50px;
    font-size:18px;
}

.logo{
    font-size:55px;
    margin-bottom:20px;
}

.input-group-text{
    cursor:pointer;
    background:#fff;
}
body{
    background:linear-gradient(135deg,#0d6efd,#5dade2);
    min-height:100vh;
    font-family:'Segoe UI',sans-serif;
}

.register-card{
    border:none;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,.15);
}

.left-box{

    background:linear-gradient(180deg,#0d6efd,#1d4ed8);

    color:#fff;

    padding:60px 45px;

    height:100%;

}

.left-box h2{

    font-weight:bold;

}

.left-box p{

    opacity:.95;

}

.left-box .feature p{

    margin-bottom:15px;

    font-size:17px;

}

.right-box{

    padding:45px;

    background:#fff;

}

.form-control{

    border-radius:12px;

    height:48px;

}

.form-control:focus{

    box-shadow:0 0 0 .2rem rgba(13,110,253,.2);

}

.btn-register{

    border-radius:12px;

    height:52px;

    font-weight:bold;

    font-size:18px;

}

.btn-register:hover{

    transform:translateY(-2px);

    transition:.3s;

}

.input-group-text{

    background:#fff;

    cursor:pointer;

}
</style>

</head>

<body>

<div class="container">

<div class="card register-card">

<div class="row g-0">

<div class="col-lg-5">

<div class="left-box">

<div class="logo">

<!-- <i class="bi bi-building"></i> -->

</div>

<h2>TRANG THÔNG TIN</h2>

<h5>Cổng Dịch vụ công trực tuyến</h5>

<p>

Đăng ký tài khoản để sử dụng các dịch vụ công trực tuyến, tra cứu hồ sơ,
nộp hồ sơ và theo dõi tiến độ xử lý mọi lúc mọi nơi.

</p>

<div class="feature">

<p><i class="bi bi-check-circle-fill"></i> Hồ sơ trực tuyến</p>

<p><i class="bi bi-check-circle-fill"></i> Theo dõi trạng thái hồ sơ</p>

<p><i class="bi bi-check-circle-fill"></i> Nhận thông báo tự động</p>

<p><i class="bi bi-check-circle-fill"></i> Hỗ trợ AI 24/7</p>

</div>

</div>

</div>

<div class="col-lg-7">

<div class="right-box">

<h3 class="fw-bold mb-4 text-center">

Đăng ký tài khoản

</h3>

<?php if($error!=""){ ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php } ?>

<form method="POST">

<div class="row">

<div class="col-md-12 mb-3">

<label class="form-label">

Họ và tên

</label>

<input
type="text"
name="fullname"
class="form-control"
placeholder="Nhập họ và tên">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Tên đăng nhập

</label>

<input
type="text"
name="username"
class="form-control"
placeholder="Username">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Số điện thoại

</label>

<input
type="text"
name="phone"
class="form-control"
placeholder="09xxxxxxxx">

</div>

<div class="col-md-12 mb-3">

<label class="form-label">

Email

</label>

<input
type="email"
name="email"
class="form-control"
placeholder="example@gmail.com">

</div>
<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">
            Mật khẩu
        </label>

        <div class="input-group">

            <input
                type="password"
                class="form-control"
                id="password"
                name="password"
                placeholder="Nhập mật khẩu"
                required>

            <span class="input-group-text"
                  onclick="togglePassword('password','icon1')">

                <i class="bi bi-eye" id="icon1"></i>

            </span>

        </div>

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">
            Nhập lại mật khẩu
        </label>

        <div class="input-group">

            <input
                type="password"
                class="form-control"
                id="confirm"
                name="confirm"
                placeholder="Nhập lại mật khẩu"
                required>

            <span class="input-group-text"
                  onclick="togglePassword('confirm','icon2')">

                <i class="bi bi-eye" id="icon2"></i>

            </span>

        </div>

    </div>

</div>

<div class="form-check mt-3">

    <input
        class="form-check-input"
        type="checkbox"
        required>

    <label class="form-check-label">

        Tôi đồng ý với Điều khoản sử dụng của Smart Gov

    </label>

</div>

<div class="d-grid mt-4">

    <button type="submit" name="register" class="btn btn-primary btn-lg btn-register">
        Đăng ký tài khoản
    </button>

</div>

<div class="text-center mt-4">

    Đã có tài khoản?

    <a href="/smart-gov-portal/user/login.php">

        Đăng nhập ngay

    </a>

</div>

</form>

</div>

</div>

</div>

</div>

</div>
<script>

function togglePassword(inputId, iconId){

    let input = document.getElementById(inputId);

    let icon = document.getElementById(iconId);

    if(input.type==="password"){

        input.type="text";

        icon.classList.remove("bi-eye");

        icon.classList.add("bi-eye-slash");

    }else{

        input.type="password";

        icon.classList.remove("bi-eye-slash");

        icon.classList.add("bi-eye");

    }

}

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>