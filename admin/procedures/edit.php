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

/* ===========================
   DANH MỤC
=========================== */

$stmt = $conn->query("
SELECT *
FROM categories
WHERE status=1
ORDER BY category_name ASC
");

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ===========================
   THỦ TỤC
=========================== */

$stmt = $conn->prepare("
SELECT *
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

?>

<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Sửa thủ tục</title>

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

<h3 class="mb-1">

Sửa thủ tục hành chính

</h3>

<p class="text-muted mb-0">

Cập nhật thông tin thủ tục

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

<div class="card-header bg-warning">

<h5 class="mb-0">

<i class="bi bi-pencil-square"></i>

Thông tin thủ tục

</h5>

</div>

<div class="card-body">

<form
action="update.php"
method="POST">

<input
type="hidden"
name="id"
value="<?= $procedure['id']; ?>">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">

Danh mục <span class="text-danger">*</span>

</label>

<select
name="category_id"
class="form-select"
required>

<?php foreach($categories as $cat): ?>

<option
value="<?= $cat['id']; ?>"
<?= $cat['id']==$procedure['category_id']?'selected':''; ?>>

<?= htmlspecialchars($cat['category_name']); ?>

</option>

<?php endforeach; ?>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Tên thủ tục <span class="text-danger">*</span>

</label>

<input
type="text"
name="title"
class="form-control"
value="<?= htmlspecialchars($procedure['title']); ?>"
required>

</div>
<div class="col-md-12 mb-3">

<label class="form-label">

Mô tả thủ tục

</label>

<textarea
name="description"
class="form-control"
rows="4"><?= htmlspecialchars($procedure['description']); ?></textarea>

</div>

<div class="col-md-12 mb-3">

<label class="form-label">

Giấy tờ cần chuẩn bị

</label>

<textarea
name="required_documents"
class="form-control"
rows="5"><?= htmlspecialchars($procedure['required_documents']); ?></textarea>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Thời gian giải quyết

</label>

<input
type="text"
name="processing_time"
class="form-control"
value="<?= htmlspecialchars($procedure['processing_time']); ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Lệ phí

</label>

<input
type="text"
name="fee"
class="form-control"
value="<?= htmlspecialchars($procedure['fee']); ?>">

</div>

<div class="col-md-12 mb-3">

<label class="form-label">

Kết quả

</label>

<textarea
name="result"
class="form-control"
rows="4"><?= htmlspecialchars($procedure['result']); ?></textarea>

</div>

<div class="col-md-12 mb-3">

<label class="form-label">

Quy trình thực hiện

</label>

<textarea
name="process"
class="form-control"
rows="8"><?= htmlspecialchars($procedure['process']); ?></textarea>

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
<?= $procedure['status']==1 ? 'selected' : ''; ?>>

Hiển thị

</option>

<option
value="0"
<?= $procedure['status']==0 ? 'selected' : ''; ?>>

Ẩn

</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Cập nhật lần cuối

</label>

<input
type="text"
class="form-control"
value="<?= !empty($procedure['updated_at']) ? date('d/m/Y H:i', strtotime($procedure['updated_at'])) : 'Chưa cập nhật'; ?>"
readonly>

</div>

</div>

<hr>

<div class="d-flex justify-content-end">

<button
type="reset"
class="btn btn-warning me-2">

<i class="bi bi-arrow-clockwise"></i>

Làm mới

</button>

<a
href="index.php"
class="btn btn-secondary me-2">

<i class="bi bi-arrow-left"></i>

Quay lại

</a>

<button
type="submit"
class="btn btn-success">

<i class="bi bi-check-circle"></i>

Cập nhật

</button>

</div>

</form>

</div>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function(){

    const form = document.querySelector("form");

    const title = document.querySelector("input[name='title']");

    const category = document.querySelector("select[name='category_id']");

    form.addEventListener("submit", function(e){

        if(category.value==""){

            alert("Vui lòng chọn danh mục.");

            category.focus();

            e.preventDefault();

            return;

        }

        if(title.value.trim()==""){

            alert("Vui lòng nhập tên thủ tục.");

            title.focus();

            e.preventDefault();

            return;

        }

    });

});

</script>

</body>

</html>