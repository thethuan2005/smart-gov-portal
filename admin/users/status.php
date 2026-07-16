<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

$db=new Database();
$conn=$db->connect();

$id=isset($_GET['id'])?(int)$_GET['id']:0;
$status=isset($_GET['status'])?(int)$_GET['status']:1;

$status=$status==1?1:0;

$stmt=$conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);

$user=$stmt->fetch(PDO::FETCH_ASSOC);

if(!$user){

    die("Không tìm thấy User");

}

if($id==$_SESSION['admin']['id'] && $status==0){

    echo "<script>
    alert('Không thể khóa tài khoản đang đăng nhập.');
    location='index.php';
    </script>";

    exit;

}

$stmt=$conn->prepare("
UPDATE users
SET
status=?,
updated_at=NOW()
WHERE id=?
");

$stmt->execute([
$status,
$id
]);

header("Location:index.php");

exit;