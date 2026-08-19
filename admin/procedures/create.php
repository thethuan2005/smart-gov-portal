<?php
require_once "../../config/database.php";
require_once "../../config/session.php";

$db = new Database();
$conn = $db->connect();

// Lấy danh sách danh mục
try {
    $stmtCat = $conn->query("SELECT id, name FROM procedure_categories ORDER BY name ASC");
} catch (Exception $e) {
    $stmtCat = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
}
$categories = $stmtCat->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm thủ tục hành chính</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { min-height: 100vh; background-color: #f8f9fa; }
        .sidebar-wrapper { min-width: 250px; max-width: 250px; background-color: #212529; }
    </style>
</head>
<body>

<div class="d-flex min-vh-100">
    
    <!-- 1. Bọc Sidebar gọn gàng vào khung bên trái -->
    <div class="sidebar-wrapper text-white">
        <?php 
        if (file_exists("../includes/sidebar.php")) {
            require_once "../includes/sidebar.php"; 
        }
        ?>
    </div>

    <!-- 2. Nội dung chính bên phải -->
    <div class="flex-grow-1 p-4 overflow-auto">
        
        <!-- Nhúng Header nếu có -->
        <?php 
        if (file_exists("../includes/header.php")) {
            require_once "../includes/header.php"; 
        }
        ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?php 
                    if ($_GET['error'] == 'missing_fields') echo "Vui lòng chọn <strong>Danh mục</strong> và nhập <strong>Tên thủ tục</strong>!";
                    else echo "Thao tác thất bại, vui lòng thử lại!";
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0 text-primary">
                <i class="bi bi-file-earmark-plus-fill me-2"></i>Thêm thủ tục hành chính mới
            </h4>
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form action="store.php" method="POST" enctype="multipart/form-data">
                    
                    <div class="row g-3">
                        <!-- Danh mục -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Danh mục <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Chọn danh mục --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Tên thủ tục -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tên thủ tục <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="Nhập tên thủ tục hành chính..." required>
                        </div>

                        <!-- Mô tả thủ tục -->
                        <div class="col-12">
                            <label class="form-label fw-bold">Mô tả thủ tục</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Nhập mô tả ngắn về thủ tục..."></textarea>
                        </div>

                        <!-- Giấy tờ cần chuẩn bị -->
                        <div class="col-12">
                            <label class="form-label fw-bold">Giấy tờ cần chuẩn bị</label>
                            <textarea name="documents" class="form-control" rows="3" placeholder="Ví dụ: - CCCD/CMND..."></textarea>
                        </div>

                        <!-- Thời gian giải quyết -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Thời gian giải quyết</label>
                            <input type="text" name="processing_time" class="form-control" placeholder="Ví dụ: 03 ngày làm việc">
                        </div>

                        <!-- Lệ phí -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Lệ phí</label>
                            <input type="text" name="fee" class="form-control" placeholder="Ví dụ: Miễn phí">
                        </div>

                        <!-- Kết quả thực hiện -->
                        <div class="col-12">
                            <label class="form-label fw-bold">Kết quả thực hiện</label>
                            <textarea name="result" class="form-control" rows="2" placeholder="Ví dụ: Giấy khai sinh"></textarea>
                        </div>

                        <!-- Quy trình thực hiện -->
                        <div class="col-12">
                            <label class="form-label fw-bold">Quy trình thực hiện</label>
                            <textarea name="steps" class="form-control" rows="3" placeholder="Bước 1...&#10;Bước 2..."></textarea>
                        </div>

                        <!-- TẢI FILE: CHIA RÕ VĂN BẢN VÀ BIỂU MẪU -->
                        <div class="col-12">
                            <div class="p-3 bg-light border rounded">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bi bi-paperclip me-1"></i> Tài liệu đính kèm (.pdf, .doc, .docx, .xls, .xlsx)
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Chọn tập tin đính kèm</label>
                                        <input type="file" name="document_file" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.rar,.zip">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Phân loại tài liệu <span class="text-danger">*</span></label>
                                        <select name="document_type" class="form-select">
                                            <option value="document">📄 VĂN BẢN QUY ĐỊNH (Quyết định, Thông tư, Nghị định...)</option>
                                            <option value="form">📝 BIỂU MẪU THỦ TỤC (Mẫu đơn, Tờ khai, Mẫu đăng ký...)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-text mt-2">
                                    Dữ liệu file sẽ tự động phân loại và lưu thông tin vào bảng <strong>documents</strong> với giá trị `document_type` tương ứng.
                                </div>
                            </div>
                        </div>

                        <!-- Trạng thái -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Trạng thái hiển thị</label>
                            <select name="status" class="form-select">
                                <option value="1">Hiển thị công khai</option>
                                <option value="0">Ẩn (Tạm khóa)</option>
                            </select>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <button type="reset" class="btn btn-warning"><i class="bi bi-arrow-counterclockwise me-1"></i> Làm mới</button>
                        <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Quay lại</a>
                        <button type="submit" class="btn btn-success px-4"><i class="bi bi-check-lg me-1"></i> Lưu thủ tục</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>