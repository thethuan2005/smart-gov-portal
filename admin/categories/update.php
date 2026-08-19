<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/database.php";
require_once "../../config/session.php";

// Kiểm tra quyền đăng nhập
if (!isset($_SESSION['admin']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit;
}

$tab       = $_POST['tab'] ?? 'news';
$id        = (int)($_POST['id'] ?? 0);
$tableName = ($tab === 'procedure') ? 'procedure_categories' : 'news_categories';

$name   = trim($_POST['name'] ?? '');
$slug   = trim($_POST['slug'] ?? '');
$status = isset($_POST['status']) ? (int)$_POST['status'] : 1;

if (empty($name) || $id <= 0) {
    header("Location: edit.php?id={$id}&tab={$tab}&error=empty");
    exit;
}

// Nếu để trống Slug thì tự động tạo Slug từ Tên
if (empty($slug)) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
}

$db   = new Database();
$conn = $db->connect();

try {
    // 1. Kiểm tra xem bảng có những cột nào
    $stmtColumn = $conn->prepare("DESCRIBE {$tableName}");
    $stmtColumn->execute();
    $columns = $stmtColumn->fetchAll(PDO::FETCH_COLUMN);

    // 2. Xác định tên cột lưu tiêu đề ('name' hay 'category_name')
    $nameColumn = in_array('category_name', $columns) ? 'category_name' : 'name';

    // 3. Xây dựng câu lệnh UPDATE động theo các cột hiện có trong DB
    $updateFields = ["{$nameColumn} = :name", "status = :status"];
    $params = [
        ':name'   => $name,
        ':status' => $status,
        ':id'     => $id
    ];

    // Nếu bảng có cột slug thì mới cập nhật slug
    if (in_array('slug', $columns)) {
        $updateFields[] = "slug = :slug";
        $params[':slug'] = $slug;
    }

    $sql = "UPDATE {$tableName} SET " . implode(", ", $updateFields) . " WHERE id = :id";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);

    // Chuyển hướng về trang danh sách kèm thông báo thành công
    header("Location: index.php?tab={$tab}&success=edit");
    exit;

} catch (PDOException $e) {
    // Nếu có lỗi SQL thì in ra màn hình để dễ bắt lỗi
    die("Lỗi cập nhật CSDL: " . $e->getMessage());
}