<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

$id = (int)$_GET['id'];

if($id<=0){
    header("Location:index.php");
    exit;
}

$stmt = $conn->prepare("
SELECT id,title
FROM procedures
WHERE id=?
LIMIT 1
");

$stmt->execute([$id]);

$procedure = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$procedure){

    header("Location:index.php");

    exit;

}

try{

    $stmt = $conn->prepare("
    DELETE FROM procedures
    WHERE id=?
    ");

    $stmt->execute([$id]);

    header("Location:index.php?success=delete");

    exit;

}catch(PDOException $e){

    $error = $e->getMessage();

}

?>
<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Lỗi xóa thủ tục</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-lg-7">

<div class="card shadow">

<div class="card-header bg-danger text-white">

<h4 class="mb-0">

<i class="bi bi-exclamation-triangle-fill"></i>

Không thể xóa thủ tục

</h4>

</div>

<div class="card-body">

<div class="alert alert-danger">

<strong>Lỗi:</strong>

<?= htmlspecialchars($error); ?>

</div>

<p>

Thủ tục này có thể đang được sử dụng hoặc bị ràng buộc bởi dữ liệu khác.

</p>

<hr>

<a
href="index.php"
class="btn btn-primary">

<i class="bi bi-arrow-left-circle"></i>

Quay về danh sách

</a>

<a
href="edit.php?id=<?= $id; ?>"
class="btn btn-warning">

<i class="bi bi-pencil-square"></i>

Sửa thủ tục

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>