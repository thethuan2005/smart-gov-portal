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
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) { header("Location: index.php"); exit; }

// Lấy thông tin thủ tục & file hiện tại
$stmt = $conn->prepare("SELECT * FROM procedures WHERE id = ?");
$stmt->execute([$id]);
$procedure = $stmt->fetch(PDO::FETCH_ASSOC);

$currentDoc = null;
try {
    $docStmt = $conn->prepare("SELECT * FROM documents WHERE procedure_id = ? ORDER BY id DESC LIMIT 1");
    $docStmt->execute([$id]);
    $currentDoc = $docStmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {}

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

    if (empty($title)) {
        $error = "Vui lòng nhập tên thủ tục.";
    } else {
        $sqlUp = "UPDATE procedures SET category_id=?, title=?, description=?, required_documents=?, processing_time=?, status=? WHERE id=?";
        $conn->prepare($sqlUp)->execute([$categoryId, $title, $description, $requiredDocs, $processingTime, $status, $id]);

        // Upload file mới nếu có chọn
        if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
            $fileName      = $_FILES['document']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowed       = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'zip', 'rar'];

            if (in_array($fileExtension, $allowed)) {
                $uploadDir = '../../uploads/documents/';
                if (!is_dir($uploadDir)) { @mkdir($uploadDir, 0777, true); }

                $newFileName = time() . '_' . rand(1000, 9999) . '.' . $fileExtension;
                $destPath    = $uploadDir . $newFileName;
                $dbFilePath  = 'uploads/documents/' . $newFileName;

                if (move_uploaded_file($_FILES['document']['tmp_name'], $destPath)) {
                    if ($currentDoc) {
                        $conn->prepare("UPDATE documents SET title=?, file_name=?, file_path=?, file_type=?, document_type=? WHERE id=?")
                             ->execute([$fileName, $newFileName, $dbFilePath, $fileExtension, $documentType, $currentDoc['id']]);
                    } else {
                        $conn->prepare("INSERT INTO documents (procedure_id, title, file_name, file_path, file_type, document_type, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 1, NOW())")
                             ->execute([$id, $fileName, $newFileName, $dbFilePath, $fileExtension, $documentType]);
                    }
                }
            }
        } elseif ($currentDoc) {
            // Cập nhật lại loại file nếu chỉ sửa loại mà không đổi file
            $conn->prepare("UPDATE documents SET document_type=? WHERE id=?")->execute([$documentType, $currentDoc['id']]);
        }

        header("Location: index.php?success=update");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật thủ tục</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark fw-bold">Sửa thủ tục hành chính</div>
        <div class="card-body">
            <?php if ($error): ?><div class="alert alert-danger"><?= $error; ?></div><?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Danh mục (*)</label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id']; ?>" <?= ($procedure['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($cat['category_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tên thủ tục (*)</label>
                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($procedure['title'] ?? ''); ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Mô tả thủ tục</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($procedure['description'] ?? ''); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Hồ sơ cần chuẩn bị</label>
                    <textarea name="required_documents" class="form-control" rows="3"><?= htmlspecialchars($procedure['required_documents'] ?? ''); ?></textarea>
                </div>

                <div class="p-3 bg-light border rounded mb-3">
                    <?php if ($currentDoc): ?>
                        <div class="mb-2 text-success small fw-bold">
                            <i class="bi bi-file-earmark-check"></i> File hiện tại: <?= htmlspecialchars($currentDoc['file_name']); ?>
                        </div>
                    <?php endif; ?>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tải lên file mới (Nếu đổi file)</label>
                            <input type="file" name="document" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Loại tài liệu (*)</label>
                            <select name="document_type" class="form-select">
                                <option value="document" <?= ($currentDoc['document_type'] ?? '') === 'document' ? 'selected' : ''; ?>>VĂN BẢN QUY ĐỊNH (Nghị định, Quy chế...)</option>
                                <option value="form" <?= ($currentDoc['document_type'] ?? '') === 'form' ? 'selected' : ''; ?>>BIỂU MẪU THỦ TỤC (Tờ khai, Mẫu đơn...)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Thời gian giải quyết</label>
                        <input type="text" name="processing_time" class="form-control" value="<?= htmlspecialchars($procedure['processing_time'] ?? ''); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="1" <?= ($procedure['status'] == 1) ? 'selected' : ''; ?>>Hiển thị</option>
                            <option value="0" <?= ($procedure['status'] == 0) ? 'selected' : ''; ?>>Ẩn</option>
                        </select>
                    </div>
                </div>

                <div class="text-end">
                    <a href="index.php" class="btn btn-secondary me-2">Quay lại</a>
                    <button type="submit" class="btn btn-success">Cập nhật thủ tục</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>