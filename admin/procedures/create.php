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

<title>Thêm thủ tục hành chính</title>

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

Thêm thủ tục hành chính

</h3>

<p class="text-muted">

Thêm mới thủ tục hành chính vào hệ thống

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

<i class="bi bi-file-earmark-plus"></i>

Thông tin thủ tục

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

Tên thủ tục <span class="text-danger">*</span>

</label>

<input
type="text"
name="title"
class="form-control"
required>

</div>
<div class="col-md-12 mb-3">

<label class="form-label">

Mô tả thủ tục

</label>

<textarea
name="description"
class="form-control"
rows="4"
placeholder="Nhập mô tả ngắn về thủ tục..."></textarea>

</div>

<div class="col-md-12 mb-3">

<label class="form-label">

Giấy tờ cần chuẩn bị

</label>

<textarea
name="required_documents"
class="form-control"
rows="5"
placeholder="Ví dụ:

- CCCD/CMND
- Sổ hộ khẩu
- Đơn đề nghị..."></textarea>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Thời gian giải quyết

</label>

<input
type="text"
name="processing_time"
class="form-control"
placeholder="Ví dụ: 03 ngày làm việc">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Lệ phí

</label>

<input
type="text"
name="fee"
class="form-control"
placeholder="Ví dụ: Miễn phí">

</div>

<div class="col-md-12 mb-3">

<label class="form-label">

Kết quả thực hiện

</label>

<textarea
name="result"
class="form-control"
rows="4"
placeholder="Ví dụ:

- Giấy khai sinh
- Giấy xác nhận
- Giấy phép..."></textarea>

</div>

<div class="col-md-12 mb-3">

<label class="form-label">

Quy trình thực hiện

</label>

<textarea
name="process"
class="form-control"
rows="8"
placeholder="Bước 1...

Bước 2...

Bước 3..."></textarea>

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

Các trường có dấu <span class="text-danger">*</span> là bắt buộc.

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

Lưu thủ tục

</button>

</div>

</form>

</div>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function(){

    const title = document.querySelector("input[name='title']");

    const description = document.querySelector("textarea[name='description']");

    title.focus();

    document.querySelector("form").addEventListener("submit", function(e){

        if(title.value.trim()==""){

            alert("Vui lòng nhập tên thủ tục.");

            title.focus();

            e.preventDefault();

            return;

        }

        if(description.value.trim()==""){

            alert("Vui lòng nhập mô tả thủ tục.");

            description.focus();

            e.preventDefault();

            return;

        }

    });

});

</script>

</body>

</html>