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

$id = (int)($_POST['id'] ?? 0);

$category_id = (int)($_POST['category_id'] ?? 0);

$title = trim($_POST['title'] ?? '');

$description = trim($_POST['description'] ?? '');

$required_documents = trim($_POST['required_documents'] ?? '');

$processing_time = trim($_POST['processing_time'] ?? '');

$fee = trim($_POST['fee'] ?? '');

$result = trim($_POST['result'] ?? '');

$process = trim($_POST['process'] ?? '');

$status = (int)($_POST['status'] ?? 1);

if($id<=0){

    die("ID không hợp lệ.");

}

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

$sql="UPDATE procedures SET

category_id=?,

title=?,

slug=?,

description=?,

required_documents=?,

processing_time=?,

fee=?,

result=?,

process=?,

status=?,

updated_at=NOW()

WHERE id=?";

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

$status,

$id

]);

header("Location:index.php?success=update");

exit;

}catch(PDOException $e){

$error=$e->getMessage();

}

?>

<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Lỗi cập nhật</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-danger text-white">

<h4 class="mb-0">

Không thể cập nhật dữ liệu

</h4>

</div>

<div class="card-body">

<div class="alert alert-danger">

<?= htmlspecialchars($error); ?>

</div>
<a
href="edit.php?id=<?= $id; ?>"
class="btn btn-warning">

<i class="bi bi-arrow-left"></i>

Quay lại chỉnh sửa

</a>

<a
href="index.php"
class="btn btn-primary">

<i class="bi bi-list"></i>

Danh sách thủ tục

</a>

</div>

</div>

</div>

</body>

</html>