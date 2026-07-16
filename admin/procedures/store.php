<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD']!='POST'){
    header("Location:index.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

$category_id = (int)($_POST['category_id'] ?? 0);

$title = trim($_POST['title'] ?? '');

$description = trim($_POST['description'] ?? '');

$required_documents = trim($_POST['required_documents'] ?? '');

$processing_time = trim($_POST['processing_time'] ?? '');

$fee = trim($_POST['fee'] ?? '');

$result = trim($_POST['result'] ?? '');

$process = trim($_POST['process'] ?? '');

$status = (int)($_POST['status'] ?? 1);

if($category_id<=0){

    die("Vui lòng chọn danh mục.");

}

if($title==""){

    die("Vui lòng nhập tên thủ tục.");

}

$slug = strtolower($title);

$slug = preg_replace('/[^a-z0-9]+/','-',$slug);

$slug = trim($slug,'-');
try{

$sql="INSERT INTO procedures(

category_id,

title,

slug,

description,

required_documents,

processing_time,

fee,

result,

process,

status,

updated_at

)

VALUES(

?,?,?,?,?,?,?,?,?,?,NOW()

)";

$stmt=$conn->prepare($sql);

$stmt->execute([

$category_id,

$title,

$slug,

$description,

$required_documents,

$processing_time,

$fee,

$result,

$process,

$status

]);

header("Location:index.php?success=add");

exit;

}catch(PDOException $e){

$error=$e->getMessage();

}

?>

<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Lỗi</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="alert alert-danger shadow">

<h4 class="mb-3">

Không thể lưu thủ tục

</h4>

<p>

<?= htmlspecialchars($error) ?>

</p>

<hr>

<a
href="create.php"
class="btn btn-primary">

Quay lại

</a>

</div>

</div>
</body>

</html>