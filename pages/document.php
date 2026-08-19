<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "config/database.php";

$db = new Database();
$conn = $db->connect();

// Truy vấn lấy danh sách file kèm theo thông tin Thủ tục hoặc Tin tức liên kết
$sql = "
    SELECT 
        d.*, 
        p.title AS procedure_title, 
        n.title AS news_title 
    FROM documents d
    LEFT JOIN procedures p ON d.procedure_id = p.id
    LEFT JOIN news n ON d.news_id = n.id
    WHERE d.status = 1
    ORDER BY d.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute();
$documents = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tra cứu Văn bản & Biểu mẫu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .table-hover tbody tr:hover { background-color: #f1f5f9; }
    </style>
</head>

<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-file-earmark-text text-primary me-2"></i>Tra cứu Văn bản & Biểu mẫu</h3>
            <p class="text-muted mb-0">Tổng hợp danh sách các tệp đính kèm, biểu mẫu thuộc thủ tục hành chính và thông báo</p>
        </div>
        <a href="index.php" class="btn btn-secondary">
            <i class="bi bi-house me-1"></i> Trang chủ
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-4" style="width: 5%;">STT</th>
                            <th scope="col" style="width: 40%;">Tên tài liệu / Tệp tin</th>
                            <th scope="col" style="width: 30%;">Nguồn liên kết (Thủ tục / Tin tức)</th>
                            <th scope="col" style="width: 10%;">Định dạng</th>
                            <th scope="col" class="text-end pe-4" style="width: 15%;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($documents)): ?>
                            <?php $stt = 1; foreach ($documents as $doc): 
                                $ext = strtolower($doc['file_type'] ?? pathinfo($doc['file_path'], PATHINFO_EXTENSION));
                                
                                $iconClass = 'bi-file-earmark-text text-secondary';
                                if ($ext === 'pdf') $iconClass = 'bi-file-earmark-pdf text-danger';
                                elseif (in_array($ext, ['doc', 'docx'])) $iconClass = 'bi-file-earmark-word text-primary';
                                elseif (in_array($ext, ['xls', 'xlsx'])) $iconClass = 'bi-file-earmark-excel text-success';
                                elseif (in_array($ext, ['zip', 'rar'])) $iconClass = 'bi-file-earmark-zip text-warning';
                            ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-muted"><?= $stt++; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi <?= $iconClass; ?> fs-3 me-3"></i>
                                            <div>
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($doc['title'] ?? basename($doc['file_path'])); ?></div>
                                                <small class="text-muted">Ngày tạo: <?= date("d/m/Y", strtotime($doc['created_at'] ?? 'now')); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if (!empty($doc['procedure_title'])): ?>
                                            <a href="procedure-detail.php?id=<?= $doc['procedure_id']; ?>" class="badge bg-primary-subtle text-primary text-decoration-none p-2 text-wrap">
                                                <i class="bi bi-gear-wide-connected me-1"></i> <?= htmlspecialchars($doc['procedure_title']); ?>
                                            </a>
                                        <?php elseif (!empty($doc['news_title'])): ?>
                                            <a href="news-detail.php?id=<?= $doc['news_id']; ?>" class="badge bg-info-subtle text-info-emphasis text-decoration-none p-2 text-wrap">
                                                <i class="bi bi-newspaper me-1"></i> <?= htmlspecialchars($doc['news_title']); ?>
                                            </a>
                                        <?php else: ?>
                                            <span class="badge bg-secondary-subtle text-secondary p-2">Văn bản chung</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border"><?= strtoupper($ext); ?></span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="<?= htmlspecialchars($doc['file_path']); ?>" download class="btn btn-sm btn-primary rounded-pill px-3">
                                            <i class="bi bi-download me-1"></i> Tải về
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                                    Chưa có văn bản hay biểu mẫu nào trong dữ liệu.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>