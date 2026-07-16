<?php
require_once "../config/database.php";
require_once "../config/session.php";

if(isset($_SESSION['admin'])){
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<?php

require_once "../config/database.php";
require_once "../config/session.php";

$db = new Database();
$conn = $db->connect();

if(isset($_POST['login'])){

$username = trim($_POST['username']);

$password = md5($_POST['password']);

$sql="SELECT * FROM users
WHERE username=?
AND password=?";

$stmt=$conn->prepare($sql);

$stmt->execute([$username,$password]);

$user=$stmt->fetch(PDO::FETCH_ASSOC);

if($user){

$_SESSION['admin']=$user;

header("Location: dashboard.php");

exit;

}else{

$error="Sai tài khoản hoặc mật khẩu.";

}

}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Đăng nhập Quản trị</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="/smart-gov-portal/admin/assets/css/login.css">
</head>
<body>

    <a href="/smart-gov-portal/pages/home.php" class="back-btn">
    <i class="bi bi-arrow-left"></i>
    <!-- Trang chủ -->
</a>

<div class="login">

    <div class="badge-admin">

        HỆ THỐNG QUẢN TRỊ

    </div>

    <h1>

        Đăng nhập

    </h1>

    <p>

        <!-- Cổng thông tin điện tử -->
     

    </p>

    <?php if(isset($error)): ?>

    <div class="alert alert-danger">

        <?= $error ?>

    </div>

    <?php endif; ?>

    <form method="post">

        <div class="mb-4">

            <label class="form-label">

                Tên đăng nhập

            </label>

            <input
            type="text"
            name="username"
            class="form-control"
            placeholder="Nhập tên đăng nhập">

        </div>

        <div class="mb-4">

            <label class="form-label">

                Mật khẩu

            </label>

            <input
            type="password"
            name="password"
            class="form-control"
            placeholder="Nhập mật khẩu">

        </div>

        <button
        class="btn-login"
        name="login">

            Đăng nhập

        </button>
        
    </form>

    <div class="bottom">

         <?= date("Y") ?> UBND Xã Mỹ Hương
    </div>
</div>
</body>
</html>



