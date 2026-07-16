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

$db=new Database();
$conn=$db->connect();

$id=(int)($_POST['id']??0);

$category_id=(int)($_POST['category_id']??0);

$question=trim($_POST['question']??'');

$answer=trim($_POST['answer']??'');

$sort_order=(int)($_POST['sort_order']??0);

$status=(int)($_POST['status']??1);

if($id<=0){
    die("ID không hợp lệ.");
}

if($category_id<=0){
    die("Vui lòng chọn danh mục.");
}

if($question==""){
    die("Vui lòng nhập câu hỏi.");
}

if($answer==""){
    die("Vui lòng nhập câu trả lời.");
}
try{

$sql="UPDATE faqs SET

category_id=?,

question=?,

answer=?,

sort_order=?,

status=?,

updated_at=NOW()

WHERE id=?";

$stmt=$conn->prepare($sql);

$stmt->execute([

$category_id,

$question,

$answer,

$sort_order,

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

<title>Lỗi cập nhật FAQ</title>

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

Không thể cập nhật FAQ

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

Danh sách FAQ

</a>

</div>

</div>

</div>

</div>

</body>

</html>