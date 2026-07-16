<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

$stmt = $conn->query("
SELECT *
FROM categories
WHERE status=1
ORDER BY category_name ASC
");

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Thêm FAQ</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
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

Thêm câu hỏi thường gặp

</h3>

<p class="text-muted mb-0">

Tạo mới một câu hỏi FAQ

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

<div class="card-header bg-primary text-white">

<h5 class="mb-0">

<i class="bi bi-question-circle"></i>

Thông tin FAQ

</h5>

</div>

<div class="card-body">

<form
action="store.php"
method="POST">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">

Danh mục <span class="text-danger">*</span>

</label>

<select
name="category_id"
class="form-select"
required>

<option value="">

-- Chọn danh mục --

</option>

<?php foreach($categories as $cat): ?>

<option value="<?= $cat['id']; ?>">

<?= htmlspecialchars($cat['category_name']); ?>

</option>

<?php endforeach; ?>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Thứ tự hiển thị

</label>

<input
type="number"
name="sort_order"
class="form-control"
value="0">

</div>
<div class="col-md-12 mb-3">

<label class="form-label">

Câu hỏi <span class="text-danger">*</span>

</label>

<input
type="text"
name="question"
class="form-control"
placeholder="Nhập câu hỏi..."
required>

</div>

<div class="col-md-12 mb-3">

<label class="form-label">

Câu trả lời <span class="text-danger">*</span>

</label>

<textarea
name="answer"
class="form-control"
rows="10"
placeholder="Nhập nội dung trả lời..."
required></textarea>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Trạng thái

</label>

<select
name="status"
class="form-select">

<option value="1" selected>

Hiển thị

</option>

<option value="0">

Ẩn

</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

&nbsp;

</label>

<div class="form-text">

Những trường có dấu <span class="text-danger">*</span> là bắt buộc.

</div>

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

<i class="bi bi-save"></i>

Lưu FAQ

</button>

</div>

</form>

</div>

</div>

</div>
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
</script>

<script>

document.addEventListener("DOMContentLoaded",function(){

const form=document.querySelector("form");

const question=document.querySelector("input[name='question']");

const answer=document.querySelector("textarea[name='answer']");

const category=document.querySelector("select[name='category_id']");

question.focus();

form.addEventListener("submit",function(e){

if(category.value==""){

alert("Vui lòng chọn danh mục.");

category.focus();

e.preventDefault();

return;

}

if(question.value.trim()==""){

alert("Vui lòng nhập câu hỏi.");

question.focus();

e.preventDefault();

return;

}

if(answer.value.trim()==""){

alert("Vui lòng nhập câu trả lời.");

answer.focus();

e.preventDefault();

return;

}

if(question.value.length>255){

alert("Câu hỏi không được vượt quá 255 ký tự.");

question.focus();

e.preventDefault();

return;

}

});

});
</script>
</body>

</html>