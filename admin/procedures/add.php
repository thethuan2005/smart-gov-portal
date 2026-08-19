<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

// Lấy danh mục
try {
    $catStmt = $conn->query("SELECT id, name AS category_name FROM procedure_categories ORDER BY name ASC");
} catch (Exception $e) {
    $catStmt = $conn->query("SELECT id, category_name FROM categories WHERE status=1 ORDER BY category_name ASC");
}
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoryId     = $_POST['category_id'] ?? '';
    $title          = trim($_POST['title'] ?? '');
    $description    = trim($_POST['description'] ?? '');
    $requiredDocs   = trim($_POST['required_documents'] ?? '');
    $processingTime = trim($_POST['processing_time'] ?? '');
    $status         = isset($_POST['status']) ? (int)$_POST['status'] : 1;
    $documentType   = $_POST['document_type'] ?? 'document';

    if (empty($title) || empty($categoryId)) {
        $error = "Vui lòng nhập tên thủ tục và chọn danh mục.";
    } else {
        // Thêm thủ tục
        $sqlProc = "INSERT INTO procedures (category_id, title, description, required_documents, processing_time, status, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW())";
        $stmtProc = $conn->prepare($sqlProc);
        $stmtProc->execute([$categoryId, $title, $description, $requiredDocs, $processingTime, $status]);
        $procedureId = $conn->lastInsertId();

        // Upload file nếu có
        if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
            $fileName      = $_FILES['document']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowed = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'zip', 'rar'];

            if (in_array($fileExtension, $allowed)) {
                $uploadDir = '../../uploads/documents/';
                if (!is_dir($uploadDir)) { @mkdir($uploadDir, 0777, true); }

                $newFileName = time() . '_' . rand(1000, 9999) . '.' . $fileExtension;
                $destPath    = $uploadDir . $newFileName;
                $dbFilePath  = 'uploads/documents/' . $newFileName;

                if (move_uploaded_file($_FILES['document']['tmp_name'], $destPath)) {
                    $sqlDoc = "INSERT INTO documents (procedure_id, title, file_name, file_path, file_type, document_type, status, created_at) 
                               VALUES (?, ?, ?, ?, ?, ?, 1, NOW())";
                    $conn->prepare($sqlDoc)->execute([$procedureId, $fileName, $newFileName, $dbFilePath, $fileExtension, $documentType]);
                }
            }
        }

        header("Location: index.php?success=add");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm mới thủ tục</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">Thêm thủ tục hành chính mới</div>
        <div class="card-body">
            <?php if ($error): ?><div class="alert alert-danger"><?= $error; ?></div><?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Danh mục (*)</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Chọn danh mục --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id']; ?>"><?= htmlspecialchars($cat['category_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tên thủ tục (*)</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Mô tả thủ tục</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Hồ sơ cần chuẩn bị</label>
                    <textarea name="required_documents" class="form-control" rows="3"></textarea>
                </div>

                <div class="p-3 bg-light border rounded mb-3">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tệp đính kèm (Word, PDF...)</label>
                            <input type="file" name="document" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Loại tài liệu (*)</label>
                            <select name="document_type" class="form-select">
                                <option value="document">VĂN BẢN QUY ĐỊNH (Quyết định, Thông tư...)</option>
                                <option value="form">BIỂU MẪU THỦ TỤC (Tờ khai, Mẫu đơn...)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Thời gian giải quyết</label>
                        <input type="text" name="processing_time" class="form-control" value="01 ngày làm việc">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="1">Hiển thị</option>
                            <option value="0">Ẩn</option>
                        </select>
                    </div>
                </div>

                <div class="text-end">
                    <a href="index.php" class="btn btn-secondary me-2">Hủy</a>
                    <button type="submit" class="btn btn-primary">Lưu thủ tục</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>