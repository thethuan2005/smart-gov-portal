<?php

session_start();

error_reporting(E_ALL);
ini_set('display_errors',1);

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

$error = "";
$success = "";

$step = 1;
$user = null;

/*
|--------------------------------------------------------------------------
| XÁC MINH EMAIL + SỐ ĐIỆN THOẠI
|--------------------------------------------------------------------------
*/

if(isset($_POST['verify'])){

    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if(
        empty($email) ||
        empty($phone)
    ){

        $error = "Vui lòng nhập đầy đủ Email và Số điện thoại.";

    }else{

        $stmt = $conn->prepare("
            SELECT *
            FROM users
            WHERE email = ?
            AND phone = ?
            LIMIT 1
        ");

        $stmt->execute([
            $email,
            $phone
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$user){

            $error = "Email hoặc số điện thoại không chính xác.";

        }else{

            $step = 2;

        }

    }

}

/*
|--------------------------------------------------------------------------
| ĐỔI MẬT KHẨU
|--------------------------------------------------------------------------
*/

if(isset($_POST['reset'])){

    $id = intval($_POST['id']);

    $password = trim($_POST['password']);

    $confirm = trim($_POST['confirm']);

    $stmt = $conn->prepare("
        SELECT *
        FROM users
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([$id]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$user){

        $error = "Không tìm thấy tài khoản.";

        $step = 1;

    }
    else
    {

        $step = 2;

        if(
            empty($password) ||
            empty($confirm)
        ){

            $error = "Vui lòng nhập đầy đủ mật khẩu.";

        }

        elseif(strlen($password) < 6){

            $error = "Mật khẩu phải có ít nhất 6 ký tự.";

        }

        elseif($password != $confirm){

            $error = "Hai mật khẩu không khớp.";

        }

       else{

    $hash = md5($password);

    $update = $conn->prepare("
        UPDATE users
        SET
            password = ?,
            updated_at = NOW()
        WHERE id = ?
    ");

    $result = $update->execute([
        $hash,
        $id
    ]);

    echo "<pre>";
    var_dump($result);
    echo "Row = ".$update->rowCount()."<br>";
    print_r($update->errorInfo());
    echo "</pre>";
    exit;

    if($result){

        $success = "Đổi mật khẩu thành công.";

    }else{

        $error = "Không thể cập nhật.";

    }
       }

    }
}

?>
<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1">

<title>

Quên mật khẩu

</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
rel="stylesheet">

<link rel="stylesheet" href="../public/css/forgot-password.css">

</head>

<body>

<div class="login-wrapper">

<div class="login-card">

<div class="login-header">

<div class="login-icon">

<i class="bi bi-shield-lock-fill"></i>

</div>

<h2>

Quên mật khẩu

</h2>

<p>

Xác minh Email và Số điện thoại để đặt lại mật khẩu.

</p>

</div>

<?php if($error!=""): ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php endif; ?>

<?php if($success!=""): ?>

<div class="alert alert-success">

<?= $success ?>

</div>

<?php endif; ?>
<?php if($step==1): ?>

<form method="POST" autocomplete="off">

<div class="mb-3">

<label class="form-label">

Email

</label>

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-envelope-fill"></i>

</span>

<input
type="email"
name="email"
class="form-control"
placeholder="Nhập địa chỉ Email"
value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
required>

</div>

</div>

<div class="mb-4">

<label class="form-label">

Số điện thoại

</label>

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-telephone-fill"></i>

</span>

<input
type="text"
name="phone"
class="form-control"
placeholder="Nhập số điện thoại"
value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>"
required>

</div>

</div>

<div class="d-grid">

<button
type="submit"
name="verify"
class="btn btn-primary btn-lg">

<!-- <i class="bi bi-search me-2"></i> -->

Xác minh tài khoản

</button>

</div>

<div class="text-center mt-4">

<a
href="login.php"
class="text-decoration-none">

<!-- <i class="bi bi-arrow-left-circle"></i> -->

Quay lại đăng nhập

</a>

</div>

</form>

<?php endif; ?>

<?php if($step==2 && $user): ?>

<form method="POST" autocomplete="off">

<input
type="hidden"
name="id"
value="<?= $user['id'] ?>">

<div class="alert alert-success">

<i class="bi bi-check-circle-fill"></i>

Đã xác minh tài khoản thành công.

</div>

<div class="mb-3">

<label class="form-label">

Họ và tên

</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($user['fullname']) ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">

Tên đăng nhập

</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($user['username']) ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">

Email

</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($user['email']) ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">

Số điện thoại

</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($user['phone']) ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">

Mật khẩu mới

</label>

<div class="input-group">

<input
type="password"
id="password"
name="password"
class="form-control"
placeholder="Nhập mật khẩu mới"
required>

<button
class="btn btn-outline-secondary"
type="button"
onclick="togglePassword('password',this)">

<i class="bi bi-eye"></i>

</button>

</div>

<small
id="strength"
class="text-muted">

</small>

</div>

<div class="mb-4">

<label class="form-label">

Nhập lại mật khẩu

</label>

<div class="input-group">

<input
type="password"
id="confirm"
name="confirm"
class="form-control"
placeholder="Nhập lại mật khẩu"
required>

<button
class="btn btn-outline-secondary"
type="button"
onclick="togglePassword('confirm',this)">

<i class="bi bi-eye"></i>

</button>

</div>

<small
id="checkPassword">

</small>

</div>

<div class="d-grid">

<button
type="submit"
name="reset"
id="resetBtn"
class="btn btn-success btn-lg">

<i class="bi bi-key-fill me-2"></i>

Đổi mật khẩu

</button>

</div>

<div class="text-center mt-4">

<a
href="forgot-password.php"
class="text-decoration-none">

<!-- <i class="bi bi-arrow-repeat"></i> -->

Quay lại trang trước 

</a>

</div>

</form>

<?php endif; ?>
</div>
<!-- End login-card -->

</div>
<!-- End login-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

/*==========================================
HIỆN / ẨN MẬT KHẨU
==========================================*/

function togglePassword(id,button){

    let input=document.getElementById(id);

    let icon=button.querySelector("i");

    if(input.type==="password"){

        input.type="text";

        icon.className="bi bi-eye-slash";

    }

    else{

        input.type="password";

        icon.className="bi bi-eye";

    }

}

/*==========================================
KIỂM TRA ĐỘ MẠNH MẬT KHẨU
==========================================*/

const password=document.getElementById("password");

if(password){

password.addEventListener("keyup",function(){

let value=password.value;

let strength=document.getElementById("strength");

let score=0;

if(value.length>=6) score++;

if(/[A-Z]/.test(value)) score++;

if(/[a-z]/.test(value)) score++;

if(/[0-9]/.test(value)) score++;

if(/[^A-Za-z0-9]/.test(value)) score++;

switch(score){

case 0:

case 1:

strength.innerHTML="Độ mạnh: Yếu";

strength.className="text-danger";

break;

case 2:

case 3:

strength.innerHTML="Độ mạnh: Trung bình";

strength.className="text-warning";

break;

default:

strength.innerHTML="Độ mạnh: Mạnh";

strength.className="text-success";

}

});

}

/*==========================================
KIỂM TRA NHẬP LẠI MẬT KHẨU
==========================================*/

const confirm=document.getElementById("confirm");

if(confirm){

confirm.addEventListener("keyup",function(){

let result=document.getElementById("checkPassword");

if(confirm.value===""){

result.innerHTML="";

return;

}

if(confirm.value===password.value){

result.innerHTML="✔ Hai mật khẩu khớp nhau";

result.className="text-success";

}

else{

result.innerHTML="✖ Hai mật khẩu chưa khớp";

result.className="text-danger";

}

});

}

/*==========================================
LOADING KHI GỬI
==========================================*/

const form=document.querySelector("form");

if(form){

form.addEventListener("submit",function(){

let btn=document.getElementById("resetBtn");

if(btn){

btn.disabled=true;

btn.innerHTML='\
<span class="spinner-border spinner-border-sm me-2"></span>\
Đang cập nhật...';

}

});

}

/*==========================================
FOCUS EMAIL
==========================================*/

window.onload=function(){

let email=document.querySelector("input[name='email']");

if(email){

email.focus();

}

}

</script>

</body>

</html>