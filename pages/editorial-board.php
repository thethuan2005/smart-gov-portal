<?php
// 1. Bật hiển thị lỗi để debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. Nhúng file kết nối CSDL
if (file_exists(__DIR__ . '/config/database.php')) {
    require_once __DIR__ . '/config/database.php';
} elseif (file_exists(__DIR__ . '/../config/database.php')) {
    require_once __DIR__ . '/../config/database.php';
} else {
    die("Lỗi: Không tìm thấy file config/database.php");
}

try {
    $db = new Database();
    $conn = $db->connect();
} catch (Exception $e) {
    die("Lỗi kết nối CSDL: " . $e->getMessage());
}

$pageTitle = "Ban Biên Tập Cổng Thông Tin Điện Tử";

/*==================================================
=          LẤY DANH SÁCH BAN BIÊN TẬP TỪ DB        =
==================================================*/
$editorialMembers = [];
try {
    $sql = "SELECT * FROM apparatus_members 
            WHERE department = 'Ban Biên tập' AND status = 'active' 
            ORDER BY sort_order ASC, display_order ASC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $editorialMembers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $editorialMembers = [];
}

// Nhóm danh sách thành viên theo chức danh/chức vụ
$groupedMembers = [];
foreach ($editorialMembers as $member) {
    $pos = $member['position'];
    if (!isset($groupedMembers[$pos])) {
        $groupedMembers[$pos] = [];
    }
    $groupedMembers[$pos][] = $member;
}

// Nhúng Header & Navbar
if (file_exists(__DIR__ . '/includes/header.php')) {
    require_once __DIR__ . '/includes/header.php';
    require_once __DIR__ . '/includes/navbar.php';
} elseif (file_exists(__DIR__ . '/../includes/header.php')) {
    require_once __DIR__ . '/../includes/header.php';
    require_once __DIR__ . '/../includes/navbar.php';
}
?>

<style>
    body {
        background-color: #f4f6f9;
        color: #333333;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
    }

    /* Container bao ngoài */
    .editorial-wrapper {
        max-width: 960px;
        margin: 30px auto;
    }

    .editorial-card {
        background: #ffffff;
        border-radius: 12px;
        border: none;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    /* Header tiêu đề chính */
    .editorial-header {
        border-bottom: 2px solid #e9ecef;
        padding-bottom: 20px;
        margin-bottom: 30px;
    }

    .editorial-header-title {
        font-size: 1.35rem;
        font-weight: 700;
        color: #0f4c81;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Khối nhóm chức danh */
    .group-section {
        margin-bottom: 30px;
        background: #f8fafc;
        border-radius: 8px;
        padding: 20px 25px;
        border-left: 4px solid #0d6efd;
    }

    .group-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Lưới danh sách nhân sự */
    .member-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 12px;
    }

    /* Thẻ từng thành viên */
    .member-card-item {
        background: #ffffff;
        padding: 12px 16px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        font-size: 0.95rem;
        font-weight: 600;
        color: #334155;
        display: flex;
        align-items: center;
        transition: all 0.2s ease-in-out;
    }

    .member-card-item::before {
        content: "•";
        color: #0d6efd;
        font-size: 1.4rem;
        margin-right: 10px;
        line-height: 0;
    }

    .member-card-item:hover {
        border-color: #0d6efd;
        background-color: #f0f7ff;
        color: #0d6efd;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.08);
    }
</style>

<div class="container editorial-wrapper">

    <!-- Khung Nội Dung Ban Biên Tập -->
    <div class="editorial-card">
        
        <div class="editorial-header">
            <h1 class="editorial-header-title">
                 Ban Biên Tập Cổng Thông Tin Điện Tử
            </h1>
        </div>

        <?php if (!empty($groupedMembers)): ?>
            <?php foreach ($groupedMembers as $positionTitle => $members): ?>
                
                <div class="group-section">
                    <!-- Tiêu đề chức danh -->
                    <div class="group-title">
                        <?= htmlspecialchars($positionTitle) ?>
                    </div>

                    <!-- Lưới hiển thị danh sách nhân sự thuộc chức danh đó -->
                    <div class="member-grid">
                        <?php foreach ($members as $m): ?>
                            <div class="member-card-item">
                                <?= htmlspecialchars($m['full_name']) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info border-0 shadow-sm">
                Chưa có thông tin danh sách Ban biên tập trong cơ sở dữ liệu.
            </div>
        <?php endif; ?>

    </div>

</div>

<?php
// Nhúng Footer
if (file_exists(__DIR__ . '/includes/footer.php')) {
    require_once __DIR__ . '/includes/footer.php';
} elseif (file_exists(__DIR__ . '/../includes/footer.php')) {
    require_once __DIR__ . '/../includes/footer.php';
}
?>