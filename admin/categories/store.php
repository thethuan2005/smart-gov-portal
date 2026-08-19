<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/database.php";
require_once "../../config/session.php";

// Kiểm tra quyền đăng nhập & phương thức gửi dữ liệu
if (!isset($_SESSION['admin']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit;
}

$tab       = $_POST['tab'] ?? 'news';
$tableName = ($tab === 'procedure') ? 'procedure_categories' : 'news_categories';

$name   = trim($_POST['name'] ?? '');
$slug   = trim($_POST['slug'] ?? '');
$status = isset($_POST['status']) ? (int)$_POST['status'] : 1;

if (empty($name)) {
    header("Location: create.php?tab={$tab}&error=empty");
    exit;
}

// Nếu để trống Slug thì tự động tạo Slug từ Tên
if (empty($slug)) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
}

$db   = new Database();
$conn = $db->connect();

try {
    // 1. Kiểm tra danh sách các cột thực tế trong bảng CSDL
    $stmtColumn = $conn->prepare("DESCRIBE {$tableName}");
    $stmtColumn->execute();
    $columns = $stmtColumn->fetchAll(PDO::FETCH_COLUMN);

    // 2. Xác định tên cột lưu tiêu đề ('name' hay 'category_name')
    $nameColumn = in_array('category_name', $columns) ? 'category_name' : 'name';

    // 3. Xây dựng danh sách cột và giá trị chèn động theo CSDL
    $insertFields = [$nameColumn, 'status'];
    $placeholders = [':name', ':status'];
    $params = [
        ':name'   => $name,
        ':status' => $status
    ];

    // Nếu bảng có cột slug thì mới chèn slug
    if (in_array('slug', $columns)) {
        $insertFields[] = 'slug';
        $placeholders[] = ':slug';
        $params[':slug'] = $slug;
    }

    $sql = "INSERT INTO {$tableName} (" . implode(", ", $insertFields) . ") VALUES (" . implode(", ", $placeholders) . ")";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);

    // Chuyển hướng về trang danh sách kèm thông báo thành công
    header("Location: index.php?tab={$tab}&success=add");
    exit;

} catch (PDOException $e) {
    // In thông báo nếu có lỗi SQL
    die("Lỗi thêm dữ liệu CSDL: " . $e->getMessage());
}