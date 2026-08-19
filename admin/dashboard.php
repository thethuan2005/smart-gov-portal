<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../config/database.php";
require_once "../config/session.php";

// 1. KÍCH HOẠT VÀ BẢO VỆ PHIÊN ĐĂNG NHẬP ADMIN (KHÔNG THỂ KHÓA)
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Luôn đảm bảo tài khoản Admin đang làm việc ở trạng thái hoạt động (Active)
if (isset($_SESSION['admin']['status'])) {
    $_SESSION['admin']['status'] = 'active'; 
}

$db = new Database();
$conn = $db->connect();

/*=====================================================
=        THỐNG KÊ (Đồng bộ theo CSDL gov_ai_db)        =
=====================================================*/
$totalNews = 0;
$totalFields = 0;
$totalMembers = 0;
$totalFaq = 0;
$totalChat = 0;

try {
    $totalNews = $conn->query("SELECT COUNT(*) FROM news")->fetchColumn();
} catch (Exception $e) {}

try {
    $totalFields = $conn->query("SELECT COUNT(*) FROM administrative_fields WHERE status='active'")->fetchColumn();
} catch (Exception $e) {}

try {
    $totalMembers = $conn->query("SELECT COUNT(*) FROM apparatus_members WHERE status='active'")->fetchColumn();
} catch (Exception $e) {}

try {
    $totalFaq = $conn->query("SELECT COUNT(*) FROM faqs")->fetchColumn();
} catch (Exception $e) {}

try {
    $totalChat = $conn->query("SELECT COUNT(*) FROM chat_history")->fetchColumn();
} catch (Exception $e) {}

/*=====================================================
=                   TIN MỚI NHẤT                      =
=====================================================*/
$latestNews = [];
try {
    $latestNews = $conn->query("
        SELECT title, views, status, created_at 
        FROM news 
        ORDER BY id DESC 
        LIMIT 5
    ")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {}

/*=====================================================
=             CÁN BỘ / THÀNH VIÊN BỘ MÁY MỚI          =
=====================================================*/
$latestMembers = [];
try {
    $latestMembers = $conn->query("
        SELECT full_name, position, department, avatar, created_at 
        FROM apparatus_members 
        ORDER BY id DESC 
        LIMIT 5
    ")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {}

/*=====================================================
=                 THỐNG KÊ HÔM NAY                     =
=====================================================*/
$todayChat = 0;
try {
    $stmt = $conn->query("SELECT COUNT(*) FROM chat_history WHERE DATE(created_at) = CURDATE()");
    $todayChat = $stmt->fetchColumn();
} catch (Exception $e) {}

/*=====================================================
=             HÀM HIỂN THỊ AVATAR AN TOÀN             =
=====================================================*/
function getMemberAvatarDashboard($fileName) {
    if (!empty($fileName)) {
        if (file_exists("../uploads/apparatus/members/" . $fileName)) {
            return "../uploads/apparatus/members/" . $fileName;
        } elseif (file_exists("../uploads/avatar/" . $fileName)) {
            return "../uploads/avatar/" . $fileName;
        }
    }
    return null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Quản Trị - Cổng Thông Tin Điện Tử</title>
    
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary-color: #2563eb;
            --dark-bg: #0f172a;
            --card-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #334155;
        }

        /* Metric Cards Modern */
        .stat-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px;
            border: 1px solid #e2e8f0;
            box-shadow: var(--card-shadow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* Dashboard Tables */
        .card-custom {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .card-custom .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            padding: 18px 24px;
            font-weight: 700;
        }

        .table > :not(caption) > * > * {
            padding: 14px 20px;
        }

        /* Avatar Member */
        .avatar-circle {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            background-color: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #475569;
        }

        /* System Info Cards */
        .sys-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            background: #ffffff;
            text-align: center;
            transition: 0.2s;
        }
        
        .sys-card:hover {
            border-color: var(--primary-color);
            background: #f8fafc;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <?php require "includes/sidebar.php"; ?>

    <div class="main w-100" style="min-height: 100vh;">
        <?php require "includes/header.php"; ?>

        <div class="content p-4">
            
            <!-- Header Welcome & Live Clock -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Tổng Quan Hệ Thống SMART GOV</h4>
                    <p class="text-muted small mb-0">Chào mừng quay trở lại. Dưới đây là tình hình hoạt động của cổng thông tin.</p>
                </div>
                <div class="bg-white px-3 py-2 rounded-3 border shadow-sm d-flex align-items-center gap-2">
                    <i class="bi bi-clock text-primary"></i>
                    <span id="liveClock" class="fw-bold text-dark">00:00:00</span>
                </div>
            </div>

            <!-- Row 1: Thống Kê Metric Cards -->
            <div class="row g-3 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-uppercase text-muted fw-semibold fs-7">TIN TỨC</span>
                                <h2 class="fw-bold my-1"><?= number_format($totalNews) ?></h2>
                                <span class="text-success fs-8"><i class="bi bi-check-circle"></i> Đã xuất bản</span>
                            </div>
                            <div class="stat-icon bg-primary-subtle text-primary">
                                <i class="bi bi-newspaper"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-uppercase text-muted fw-semibold fs-7">LĨNH VỰC HÀNH CHÍNH</span>
                                <h2 class="fw-bold my-1"><?= number_format($totalFields) ?></h2>
                                <span class="text-info fs-8"><i class="bi bi-folder2-open"></i> Đang hoạt động</span>
                            </div>
                            <div class="stat-icon bg-info-subtle text-info">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-uppercase text-muted fw-semibold fs-7">CÁN BỘ BỘ MÁY</span>
                                <h2 class="fw-bold my-1"><?= number_format($totalMembers) ?></h2>
                                <span class="text-warning fs-8"><i class="bi bi-person-badge"></i> Nhân sự hành chính</span>
                            </div>
                            <div class="stat-icon bg-warning-subtle text-warning">
                                <i class="bi bi-people"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-uppercase text-muted fw-semibold fs-7">HỢP THOẠI AI CHAT</span>
                                <h2 class="fw-bold my-1"><?= number_format($totalChat) ?></h2>
                                <span class="text-danger fs-8"><i class="bi bi-lightning-charge"></i> <?= $todayChat ?> lượt hôm nay</span>
                            </div>
                            <div class="stat-icon bg-danger-subtle text-danger">
                                <i class="bi bi-cpu"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 2: Biểu Đồ & Thống Kê Tổng Quan -->
            <div class="row g-4 mb-4">
                <div class="col-lg-8">
                    <div class="card-custom">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span class="fs-6"><i class="bi bi-bar-chart-line-fill text-primary me-2"></i>Thống Kê Dữ Liệu Tổng Quan</span>
                        </div>
                        <div class="card-body p-4">
                            <canvas id="dashboardChart" height="110"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card-custom h-100">
                        <div class="card-header">
                            <span class="fs-6"><i class="bi bi-pie-chart-fill text-success me-2"></i>Tỷ Lệ Phân Nhóm Dữ Liệu</span>
                        </div>
                        <div class="card-body p-4 d-flex align-items-center justify-content-center">
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 3: Bảng Dữ Liệu Mới -->
            <div class="row g-4 mb-4">
                <!-- Tin Tức Mới -->
                <div class="col-lg-6">
                    <div class="card-custom">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span class="fs-6"><i class="bi bi-newspaper me-2 text-primary"></i>Tin Tức Mới Nhất</span>
                            <a href="news/index.php" class="btn btn-sm btn-light border text-dark fw-semibold">Xem tất cả</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light fs-7">
                                        <tr>
                                            <th>TIÊU ĐỀ</th>
                                            <th width="110">NGÀY ĐĂNG</th>
                                            <th width="100" class="text-center">TRẠNG THÁI</th>
                                        </tr>
                                    </thead>
                                    <tbody class="fs-7">
                                        <?php if (count($latestNews) > 0): ?>
                                            <?php foreach ($latestNews as $news): ?>
                                                <tr>
                                                    <td>
                                                        <div class="fw-semibold text-dark text-truncate" style="max-width: 250px;">
                                                            <?= htmlspecialchars($news['title']) ?>
                                                        </div>
                                                        <small class="text-muted"><i class="bi bi-eye"></i> <?= $news['views'] ?> lượt xem</small>
                                                    </td>
                                                    <td class="text-muted"><?= date("d/m/Y", strtotime($news['created_at'])) ?></td>
                                                    <td class="text-center">
                                                        <?php if ($news['status'] == 1): ?>
                                                            <span class="badge bg-success-subtle text-success border border-success-subtle">Hiển thị</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Ẩn</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr><td colspan="3" class="text-center py-4 text-muted">Chưa có dữ liệu bài viết.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cán Bộ / Bộ Máy Mới -->
                <div class="col-lg-6">
                    <div class="card-custom">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span class="fs-6"><i class="bi bi-person-badge me-2 text-info"></i>Thành Viên Bộ Máy Tổ Chức</span>
                            <a href="apparatus/index.php" class="btn btn-sm btn-light border text-dark fw-semibold">Xem tất cả</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <tbody class="fs-7">
                                        <?php if (count($latestMembers) > 0): ?>
                                            <?php foreach ($latestMembers as $m): ?>
                                                <?php $avatarPath = getMemberAvatarDashboard($m['avatar'] ?? ''); ?>
                                                <tr>
                                                    <td width="60">
                                                        <?php if (!empty($avatarPath)): ?>
                                                            <img src="<?= $avatarPath ?>" class="avatar-circle">
                                                        <?php else: ?>
                                                            <div class="avatar-circle">
                                                                <?= mb_substr($m['full_name'], 0, 1, 'UTF-8') ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <strong class="text-dark d-block"><?= htmlspecialchars($m['full_name']) ?></strong>
                                                        <small class="text-primary fw-medium"><?= htmlspecialchars($m['position']) ?></small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark border"><?= htmlspecialchars($m['department'] ?? 'Chưa phân phòng') ?></span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr><td class="text-center py-4 text-muted">Chưa có dữ liệu cán bộ.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 4: Hệ Thống & Bảo Mật Info -->
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="sys-card">
                        <i class="bi bi-shield-check display-6 text-success"></i>
                        <h6 class="mt-2 fw-bold">An Toàn Bảo Mật</h6>
                        <small class="text-muted">Đã bảo vệ tài khoản Admin tuyệt đối</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sys-card">
                        <i class="bi bi-cloud-arrow-up display-6 text-primary"></i>
                        <h6 class="mt-2 fw-bold">Sao Lưu Dữ Liệu</h6>
                        <small class="text-muted">Đã đồng bộ tự động</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sys-card">
                        <i class="bi bi-cpu display-6 text-warning"></i>
                        <h6 class="mt-2 fw-bold">Trợ Lý AI GOV</h6>
                        <small class="text-muted">Sẵn sàng phản hồi 24/7</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sys-card">
                        <i class="bi bi-globe2 display-6 text-info"></i>
                        <h6 class="mt-2 fw-bold">Trạng Thái Portal</h6>
                        <small class="text-muted">Hoạt động ổn định</small>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="mt-5 text-center text-muted fs-7 py-3 border-top">
                <strong>CỔNG THÔNG TIN ĐIỆN TỬ XÃ MỸ HƯƠNG</strong> — Hệ Thống Quản Trị Hành Chính Công
            </footer>

        </div>
    </div>
</div>

<!-- JS Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Đồng hồ Thời gian thực
setInterval(function() {
    const now = new Date();
    const h = String(now.getHours()).padStart(2, '0');
    const m = String(now.getMinutes()).padStart(2, '0');
    const s = String(now.getSeconds()).padStart(2, '0');
    const clock = document.getElementById("liveClock");
    if (clock) {
        clock.innerHTML = h + ":" + m + ":" + s;
    }
}, 1000);

// Render Biểu đồ Bar Chart
const ctx = document.getElementById('dashboardChart');
if (ctx) {
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Tin tức', 'Lĩnh vực HC', 'Cán bộ', 'Hỏi đáp FAQ', 'Lượt AI Chat'],
            datasets: [{
                label: 'Số lượng ghi nhận',
                data: [
                    <?= $totalNews ?>,
                    <?= $totalFields ?>,
                    <?= $totalMembers ?>,
                    <?= $totalFaq ?>,
                    <?= $totalChat ?>
                ],
                backgroundColor: [
                    '#2563eb',
                    '#06b6d4',
                    '#f59e0b',
                    '#8b5cf6',
                    '#ef4444'
                ],
                borderWidth: 0,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
}

// Render Biểu đồ Doughnut Chart
const pie = document.getElementById('pieChart');
if (pie) {
    new Chart(pie, {
        type: 'doughnut',
        data: {
            labels: ['Tin tức', 'Lĩnh vực HC', 'Cán bộ', 'Hỏi đáp FAQ'],
            datasets: [{
                data: [
                    <?= $totalNews ?>,
                    <?= $totalFields ?>,
                    <?= $totalMembers ?>,
                    <?= $totalFaq ?>
                ],
                backgroundColor: [
                    '#2563eb',
                    '#06b6d4',
                    '#f59e0b',
                    '#8b5cf6'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
}
</script>
</body>
</html>