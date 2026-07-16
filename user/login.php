<?php
session_start();

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

if (isset($_SESSION['user'])) {
    header("Location: /smart-gov-portal/pages/home.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username == "" || $password == "") {

        $error = "Vui lòng nhập đầy đủ thông tin.";

    } else {

        $stmt = $conn->prepare("
            SELECT *
            FROM users
            WHERE username = ?
            LIMIT 1
        ");

        $stmt->execute([$username]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {

            $error = "Tên đăng nhập không tồn tại.";

        } elseif ($user['status'] != 1) {

            $error = "Tài khoản đã bị khóa.";

        } elseif ($user['role_id'] != 2) {

            $error = "Đây là tài khoản quản trị. Vui lòng đăng nhập ở trang Admin.";

        } else {

            // Nếu đang dùng MD5
            if (md5($password) == $user['password']) {

                $_SESSION['user'] = [

                    'id' => $user['id'],
                    'fullname' => $user['fullname'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'avatar' => $user['avatar']

                ];

                header("Location: /smart-gov-portal/pages/home.php");
                exit;

            } else {

                $error = "Sai mật khẩu.";

            }

            /*
            Nếu chuyển sang password_hash()

            if(password_verify($password,$user['password'])){

            }

            */

        }

    }

}
?>
<!doctype html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Đăng nhập người dân</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link href="../assets/css/auth.css" rel="stylesheet">

</head>

<body>

<div class="container">

<div class="row justify-content-center align-items-center vh-100">

<div class="col-lg-5">

<div class="card shadow border-0 rounded-4">

<div class="card-body p-5">

<div class="text-center mb-4">

<h2 class="fw-bold">
TRANG THÔNG TIN 

</h2>

<p class="text-muted">

Đăng nhập 

</p>

</div>

<?php if($error!=""): ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php endif; ?>

<form method="post">

<div class="mb-3">

<label class="form-label">

Tên đăng nhập

</label>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Mật khẩu

</label>

<div class="input-group">

<input
type="password"
name="password"
id="password"
class="form-control"
required>

<button
class="btn btn-outline-secondary"
type="button"
onclick="showPass()">

<i id="icon" class="bi bi-eye"></i>

</button>

</div>

</div>

<div class="d-flex justify-content-between mb-4">

<div>

<input type="checkbox">

Ghi nhớ đăng nhập

</div>

<a href="forgot-password.php">

Quên mật khẩu

</a>

</div>

<button
class="btn btn-primary w-100 btn-lg">

Đăng nhập

</button>

</form>

<hr>

<div class="text-center">

Chưa có tài khoản?

<a href="/smart-gov-portal/user/register.php">

Đăng ký

</a>

</div>

<div class="text-center mt-3">

<a href="/smart-gov-portal/pages/home.php">

Về Trang Chủ

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<script>

function showPass(){

let x=document.getElementById("password");

let i=document.getElementById("icon");

if(x.type==="password"){

x.type="text";

i.className="bi bi-eye-slash";

}else{

x.type="password";

i.className="bi bi-eye";

}

}

</script>

</body>

</html>