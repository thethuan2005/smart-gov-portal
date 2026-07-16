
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

$stmt=$conn->prepare("
SELECT *
FROM users
WHERE id=?
");

$stmt->execute([$id]);

$user=$stmt->fetch(PDO::FETCH_ASSOC);

if(!$user){

die("Không tìm thấy người dùng.");

}

$totalChat=0;

try{

$q=$conn->prepare("
SELECT COUNT(*)
FROM chat_history
WHERE user_id=?
");

$q->execute([$id]);

$totalChat=$q->fetchColumn();

}catch(Exception $e){

$totalChat=0;

}

?>


<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width,initial-scale=1.0">

<title>

Chi tiết người dùng

</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../assets/css/admin.css">

</head>

<body>

<?php require_once "../includes/sidebar.php"; ?>

<div class="main">

<?php require_once "../includes/header.php"; ?>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h3>

Chi tiết người dùng

</h3>

<p class="text-muted">

Quản lý thông tin tài khoản

</p>

</div>

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Quay lại

</a>

</div>

<div class="card shadow-sm">

<div class="card-body">

<ul
class="nav nav-tabs"
id="userTab"
role="tablist">

<li class="nav-item">

<button
class="nav-link active"
data-bs-toggle="tab"
data-bs-target="#info">

Thông tin

</button>

</li>



<li class="nav-item">

<button
class="nav-link"
data-bs-toggle="tab"
data-bs-target="#history">

Lịch sử

</button>

</li>

<li class="nav-item">

<button
class="nav-link"
data-bs-toggle="tab"
data-bs-target="#manager">

Quản lý

</button>

</li>

</ul>

<div class="tab-content pt-4">
    <div
class="tab-pane fade show active"
id="info">

<div class="row">

<div class="col-md-3 text-center">

<?php if(!empty($user['avatar'])): ?>

<img
src="../../uploads/avatar/<?= $user['avatar']; ?>"
class="img-thumbnail rounded-circle mb-3"
style="width:180px;height:180px;object-fit:cover;">

<?php else: ?>

<div
class="bg-secondary text-white rounded-circle mx-auto d-flex justify-content-center align-items-center"
style="width:180px;height:180px;font-size:70px;">

<i class="bi bi-person-fill"></i>

</div>

<?php endif; ?>

<h4 class="mt-3">

<?= htmlspecialchars($user['fullname']) ?>

</h4>

<p class="text-muted">

@<?= htmlspecialchars($user['username']) ?>

</p>

<?php if($user['status']==1): ?>

<span class="badge bg-success">

Đang hoạt động

</span>

<?php else: ?>

<span class="badge bg-danger">

Đã khóa

</span>

<?php endif; ?>

</div>

<div class="col-md-9">

<table class="table table-bordered align-middle">

<tr>

<th width="220">

ID

</th>

<td>

<?= $user['id'] ?>

</td>

</tr>

<tr>

<th>

Họ và tên

</th>

<td>

<?= htmlspecialchars($user['fullname']) ?>

</td>

</tr>

<tr>

<th>

Username

</th>

<td>

<?= htmlspecialchars($user['username']) ?>

</td>

</tr>

<tr>

<th>

Email

</th>

<td>

<?= htmlspecialchars($user['email']) ?>

</td>

</tr>

<tr>

<th>

Số điện thoại

</th>

<td>

<?= !empty($user['phone']) ? htmlspecialchars($user['phone']) : '<span class="text-muted">Chưa cập nhật</span>' ?>

</td>

</tr>

<tr>

<th>

Vai trò

</th>

<td>

<?php

if($user['role_id']==1){

echo '<span class="badge bg-danger">Admin</span>';

}else{

echo '<span class="badge bg-primary">User</span>';

}

?>

</td>

</tr>

<tr>

<th>

Ngày tạo

</th>

<td>

<?= date("d/m/Y H:i",strtotime($user['created_at'])) ?>

</td>

</tr>

<tr>

<th>

Cập nhật lần cuối

</th>

<td>

<?= date("d/m/Y H:i",strtotime($user['updated_at'])) ?>

</td>

</tr>

</table>

</div>

</div>

</div>
<div
class="tab-pane fade"
id="update">

<form
action="update.php"
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="id"
value="<?= $user['id'] ?>">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">

Họ và tên

</label>

<input
type="text"
name="fullname"
class="form-control"
value="<?= htmlspecialchars($user['fullname']) ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Username

</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($user['username']) ?>"
readonly>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Email

</label>

<input
type="email"
name="email"
class="form-control"
value="<?= htmlspecialchars($user['email']) ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Số điện thoại

</label>

<input
type="text"
name="phone"
class="form-control"
value="<?= htmlspecialchars($user['phone']) ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Vai trò

</label>

<select
name="role_id"
class="form-select">

<option
value="1"
<?= $user['role_id']==1?'selected':'' ?>>

Admin

</option>

<option
value="2"
<?= $user['role_id']==2?'selected':'' ?>>

User

</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Trạng thái

</label>

<select
name="status"
class="form-select">

<option
value="1"
<?= $user['status']==1?'selected':'' ?>>

Hoạt động

</option>

<option
value="0"
<?= $user['status']==0?'selected':'' ?>>

Khóa

</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Đổi mật khẩu

</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Để trống nếu không đổi">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Ảnh đại diện

</label>

<input
type="file"
name="avatar"
class="form-control"
accept="image/*">

</div>

<div class="col-md-12">

<button
type="submit"
class="btn btn-success">

<i class="bi bi-check-circle"></i>

Cập nhật người dùng

</button>

<button
type="reset"
class="btn btn-warning">

<i class="bi bi-arrow-repeat"></i>

Làm mới

</button>

</div>

</div>

</form>

</div>
<div
class="tab-pane fade"
id="history">

<?php

$history=[];

try{

$stmt=$conn->prepare("
SELECT *
FROM chat_history
WHERE user_id=?
ORDER BY created_at DESC
");

$stmt->execute([$user['id']]);

$history=$stmt->fetchAll(PDO::FETCH_ASSOC);

}catch(Exception $e){

$history=[];

}

?>

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-primary">

<tr>

<th width="60">

#

</th>

<th>

Câu hỏi

</th>

<th>

Câu trả lời

</th>

<th width="180">

Thời gian

</th>

</tr>

</thead>

<tbody>

<?php if(count($history)>0): ?>

<?php foreach($history as $i=>$chat): ?>

<tr>

<td>

<?= $i+1 ?>

</td>

<td style="max-width:300px;">

<?= nl2br(htmlspecialchars($chat['question'])) ?>

</td>

<td style="max-width:450px;">

<?= nl2br(htmlspecialchars($chat['answer'])) ?>

</td>

<td>

<?= date("d/m/Y H:i",strtotime($chat['created_at'])) ?>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="4" class="text-center py-5">

<i class="bi bi-chat-dots display-5 text-secondary"></i>

<p class="mt-3 mb-0">

Người dùng chưa có lịch sử trò chuyện.

</p>

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>
<div
class="tab-pane fade"
id="manager">

<div class="row">

<div class="col-md-6">

<div class="card border-primary mb-3">

<div class="card-header bg-primary text-white">

Thông tin tài khoản

</div>

<div class="card-body">

<table class="table mb-0">

<tr>

<th width="180">

ID

</th>

<td>

<?= $user['id'] ?>

</td>

</tr>

<tr>

<th>

Username

</th>

<td>

<?= htmlspecialchars($user['username']) ?>

</td>

</tr>

<tr>

<th>

Vai trò

</th>

<td>

<?= $user['role_id']==1?'Admin':'User' ?>

</td>

</tr>

<tr>

<th>

Trạng thái

</th>

<td>

<?= $user['status']==1?'Hoạt động':'Đã khóa' ?>

</td>

</tr>

<tr>

<th>

Tổng cuộc chat

</th>

<td>

<?= $totalChat ?>

</td>

</tr>

<tr>

<th>

Ngày tạo

</th>

<td>

<?= date("d/m/Y H:i",strtotime($user['created_at'])) ?>

</td>

</tr>

</table>

</div>

</div>

</div>

<div class="col-md-6">

<div class="card border-danger">

<div class="card-header bg-danger text-white">

Quản trị tài khoản

</div>

<div class="card-body">

<p>

Thực hiện các thao tác quản trị đối với tài khoản này.

</p>

<?php if($user['status']==1): ?>

<a
href="status.php?id=<?= $user['id'] ?>&status=0"
class="btn btn-warning"
onclick="return confirm('Bạn có chắc muốn khóa tài khoản này?')">

<i class="bi bi-lock-fill"></i>

Khóa tài khoản

</a>

<?php else: ?>

<a
href="status.php?id=<?= $user['id'] ?>&status=1"
class="btn btn-success"
onclick="return confirm('Bạn có chắc muốn mở khóa tài khoản này?')">

<i class="bi bi-unlock-fill"></i>

Mở khóa tài khoản

</a>

<?php endif; ?>

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Quay lại

</a>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
