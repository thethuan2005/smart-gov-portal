<?php

$pageTitle = "Thủ tục hành chính";

require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

/* ===========================
   LẤY THAM SỐ TÌM KIẾM
=========================== */

$keyword = trim($_GET['keyword'] ?? '');
$category = (int)($_GET['category'] ?? 0);
$page = max(1, (int)($_GET['page'] ?? 1));

$limit = 9;
$offset = ($page - 1) * $limit;

/* ===========================
   ĐIỀU KIỆN WHERE
=========================== */

$where = " WHERE p.status = 1 ";
$params = [];

if ($keyword != '') {

    $where .= "
    AND
    (
        p.title LIKE ?
        OR p.description LIKE ?
        OR p.processing_time LIKE ?
        OR p.fee LIKE ?
        OR p.required_documents LIKE ?
        OR p.result LIKE ?
    )
    ";

    $like = "%{$keyword}%";

    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($category > 0) {

    $where .= " AND p.field_id = ? ";

    $params[] = $category;
}

/* ===========================
   DANH SÁCH THỦ TỤC
=========================== */

// SỬA: JOIN đúng bảng administrative_fields để lấy tên Lĩnh vực (Hộ tịch, Đất đai, Chứng thực...)
$sql = "
SELECT
    p.*,
    af.name AS category_name
FROM procedures p
LEFT JOIN administrative_fields af ON p.field_id = af.id
$where
ORDER BY p.created_at DESC
LIMIT $limit OFFSET $offset
";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

$procedures = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ===========================
   TỔNG SỐ BẢN GHI
=========================== */

$countSql = "
SELECT COUNT(*)
FROM procedures p
$where
";

$stmt = $conn->prepare($countSql);
$stmt->execute($params);

$totalRows = $stmt->fetchColumn();

$totalPages = ceil($totalRows / $limit);

/* ===========================
   DANH MỤC LĨNH VỰC THỦ TỤC HÀNH CHÍNH
=========================== */

// SỬA: Lấy từ bảng administrative_fields thay vì bảng categories
$categories = $conn->query("
SELECT *
FROM administrative_fields
WHERE status = 'active'
ORDER BY sort_order ASC, name ASC
")->fetchAll(PDO::FETCH_ASSOC);

/* ===========================
   HEADER
=========================== */

require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>
<section class="bg-primary text-white py-5">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <h1 class="display-5 fw-bold mb-3">
                    Thủ tục 
                </h1>

                <p class="lead mb-0">
                    Tra cứu thông tin thủ tục hồ sơ, thời gian giải quyết,
                    lệ phí và biểu mẫu một cách nhanh chóng.
                </p>

            </div>

            <div class="col-lg-4 text-end d-none d-lg-block">

                <i class="bi bi-file-earmark-text display-1 opacity-50"></i>

            </div>

        </div>

    </div>
</section>


<section class="py-4 bg-light border-bottom">

    <div class="container">

        <form method="GET" action="">

            <div class="row g-3">

                <div class="col-lg-5">

                    <input
                        type="text"
                        name="keyword"
                        value="<?= htmlspecialchars($keyword) ?>"
                        class="form-control form-control-lg"
                        placeholder="Nhập tên thủ tục cần tìm...">

                </div>

                <div class="col-lg-4">

                    <select
                        name="category"
                        class="form-select form-select-lg">

                        <option value="0">
                            Tất cả danh mục
                        </option>

                        <?php foreach($categories as $cat): ?>

                            <option
                                value="<?= $cat['id'] ?>"
                                <?= $category == $cat['id'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($cat['name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="col-lg-3 d-grid">

                    <button
                        type="submit"
                        class="btn btn-primary btn-lg">

                        <i class="bi bi-search me-2"></i>

                        Tra cứu

                    </button>

                </div>

            </div>

        </form>

    </div>

</section>


<section class="py-5">

<div class="container">

<div class="row g-4">
    <?php if (!empty($procedures)): ?>

    <?php foreach ($procedures as $row): ?>

        <?php
        $filePath = "../uploads/procedures/" . $row['document_file'];
        $fileUrl  = "/smart-gov-portal/uploads/procedures/" . $row['document_file'];
        ?>

        <div class="col-lg-4 col-md-6">

            <div class="card h-100 border-0 shadow-sm rounded-4 procedure-card">

                <div class="card-body d-flex flex-column">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <span class="badge bg-primary px-3 py-2">
                            <?= htmlspecialchars($row['category_name'] ?? 'Thủ tục hành chính') ?>
                        </span>

                        <?php if ($row['status'] == 1): ?>

                            <span class="badge bg-success">
                                Đang áp dụng
                            </span>

                        <?php else: ?>

                            <span class="badge bg-danger">
                                Ngừng áp dụng
                            </span>

                        <?php endif; ?>

                    </div>

                    <h5 class="fw-bold mb-3">

                        <?= htmlspecialchars($row['title']) ?>

                    </h5>

                    <p class="text-muted flex-grow-1">

                        <?= mb_substr(strip_tags($row['description']),0,120) ?>

                        ...

                    </p>

                    <hr>

                    <div class="mb-2">

                        <i class="bi bi-clock-history text-primary me-2"></i>

                        <strong>Thời gian:</strong>

                        <?= htmlspecialchars($row['processing_time']) ?>

                    </div>

                    <div class="mb-2">

                        <i class="bi bi-cash-stack text-success me-2"></i>

                        <strong>Lệ phí:</strong>

                        <?= htmlspecialchars($row['fee']) ?>

                    </div>

                    <div class="mb-2">

                        <i class="bi bi-folder2-open text-warning me-2"></i>

                        <strong>Hồ sơ:</strong>

                        <?= mb_substr(strip_tags($row['required_documents']),0,60) ?>

                        ...

                    </div>

                    <div class="mb-3">

                        <i class="bi bi-award text-info me-2"></i>

                        <strong>Kết quả:</strong>

                        <?= mb_substr(strip_tags($row['result']),0,60) ?>

                        ...

                    </div>

                    <div class="small text-muted mb-3">

                        <i class="bi bi-calendar-event"></i>

                        <?= date('d/m/Y', strtotime($row['created_at'])) ?>

                    </div>

                    <div class="mt-auto d-grid gap-2">

                        <a
                            href="/smart-gov-portal/pages/procedure-detail.php?id=<?= $row['id'] ?>"
                            class="btn btn-primary">

                            <i class="bi bi-eye"></i>

                            Xem chi tiết

                        </a>

                        <?php if (!empty($row['document_file']) && file_exists($filePath)): ?>

                            <a
                                href="<?= $fileUrl ?>"
                                target="_blank"
                                class="btn btn-outline-success">

                                <i class="bi bi-download"></i>

                                Tải biểu mẫu

                            </a>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

<?php else: ?>

<div class="col-12">

    <div class="alert alert-warning text-center rounded-4 p-5">

        <i class="bi bi-search display-4 d-block mb-3"></i>

        <h4>Không tìm thấy thủ tục</h4>

        <p class="mb-0">

            Không có dữ liệu phù hợp với điều kiện tìm kiếm.

        </p>

    </div>

</div>

<?php endif; ?>
</div>

<?php if ($totalPages > 1): ?>

<nav class="mt-5">

    <ul class="pagination justify-content-center">

        <?php if ($page > 1): ?>

            <li class="page-item">

                <a
                    class="page-link"
                    href="?page=<?= $page-1 ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>">

                    <i class="bi bi-chevron-left"></i>

                </a>

            </li>

        <?php endif; ?>

        <?php

        $start = max(1, $page - 2);
        $end   = min($totalPages, $page + 2);

        ?>

        <?php for ($i = $start; $i <= $end; $i++): ?>

            <li class="page-item <?= $page == $i ? 'active' : '' ?>">

                <a
                    class="page-link"
                    href="?page=<?= $i ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>">

                    <?= $i ?>

                </a>

            </li>

        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>

            <li class="page-item">

                <a
                    class="page-link"
                    href="?page=<?= $page+1 ?>&keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>">

                    <i class="bi bi-chevron-right"></i>

                </a>

            </li>

        <?php endif; ?>

    </ul>

</nav>

<?php endif; ?>

</div>

</section>

<style>

.procedure-card{
    transition:.3s;
    border-radius:18px;
}

.procedure-card:hover{

    transform:translateY(-8px);

    box-shadow:0 18px 40px rgba(0,0,0,.12);

}

.procedure-card .badge{

    font-size:.8rem;

}

.procedure-card h5{

    line-height:1.5;

    min-height:70px;

}

.procedure-card p{

    line-height:1.7;

}

.procedure-card .btn{

    border-radius:10px;

}

.pagination .page-link{

    color:#0d6efd;

    padding:10px 16px;

}

.pagination .page-item.active .page-link{

    background:#0d6efd;

    border-color:#0d6efd;

}

</style>

<?php require_once "../includes/footer.php"; ?>