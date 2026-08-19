<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);

$db   = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("SELECT * FROM faqs WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    header("Location: index.php");
    exit;
}

$questionVal = $data['question'] ?? $data['title'] ?? '';
$answerVal   = $data['answer'] ?? $data['content'] ?? '';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Hỏi đáp (FAQ)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<?php require_once "../includes/sidebar.php"; ?>

<div class="main">
    <?php require_once "../includes/header.php"; ?>

    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-1">Cập nhật Hỏi đáp</h3>
                <p class="text-muted mb-0">Sửa thông tin bản ghi #<?= $data['id'] ?></p>
            </div>
            <a href="index.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark fw-bold py-3">
                <i class="bi bi-pencil-square me-1"></i> Cập nhật thông tin
            </div>
            <div class="card-body p-4">
                <form action="update.php" method="POST">
                    <input type="hidden" name="id" value="<?= $data['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Câu hỏi <span class="text-danger">*</span></label>
                        <input type="text" name="question" class="form-control" value="<?= htmlspecialchars($questionVal) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Câu trả lời / Giải đáp <span class="text-danger">*</span></label>
                        <textarea name="answer" class="form-control" rows="6" required><?= htmlspecialchars($answerVal) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="1" <?= $data['status'] == 1 ? 'selected' : '' ?>>Hiển thị</option>
                            <option value="0" <?= $data['status'] == 0 ? 'selected' : '' ?>>Ẩn</option>
                        </select>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex justify-content-end">
                        <a href="index.php" class="btn btn-secondary me-2">Hủy</a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-circle me-1"></i> Cập nhật
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>