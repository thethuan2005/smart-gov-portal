<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if(!isset($_SESSION['admin'])){
    header("Location:../login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$db=new Database();
$conn=$db->connect();

$id=(int)$_GET['id'];

if($id<=0){
    header("Location:index.php");
    exit;
}

$stmt=$conn->prepare("
SELECT id
FROM ai_conversations
WHERE id=?
LIMIT 1
");

$stmt->execute([$id]);

if(!$stmt->fetch()){
    header("Location:index.php");
    exit;
}

try{

$conn->beginTransaction();

$stmt=$conn->prepare("
DELETE FROM ai_messages
WHERE conversation_id=?
");

$stmt->execute([$id]);

$stmt=$conn->prepare("
DELETE FROM ai_conversations
WHERE id=?
");

$stmt->execute([$id]);

$conn->commit();

header("Location:index.php?success=delete");

exit;

}catch(PDOException $e){

$conn->rollBack();

$error=$e->getMessage();

}

?>
<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Lỗi xóa hội thoại AI</title>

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

Không thể xóa hội thoại AI

</h4>

</div>

<div class="card-body">

<div class="alert alert-danger">

<strong>Lỗi:</strong>

<?= htmlspecialchars($error); ?>

</div>

<p>

Đã xảy ra lỗi trong quá trình xóa dữ liệu. Hệ thống đã hoàn tác các thay đổi để đảm bảo an toàn dữ liệu.

</p>

<hr>

<a
href="messages.php?id=<?= $id; ?>"
class="btn btn-info">

<i class="bi bi-chat-dots"></i>

Xem hội thoại

</a>

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left-circle"></i>

Quay lại

</a>
</div>

</div>

</div>

</div>

</div>

<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>