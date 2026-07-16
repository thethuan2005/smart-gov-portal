<?php
// Hiển thị lỗi để dễ debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Nạp file kết nối
require_once "config/database.php";

try {

    // Khởi tạo đối tượng Database
    $database = new Database();

    // Kết nối
    $conn = $database->connect();

    if ($conn) {
        echo "<h2 style='color:green;'>✅ Kết nối Database thành công!</h2>";
        echo "<p>Đã kết nối đến database: <strong>gov_ai_db</strong></p>";
    } else {
        echo "<h2 style='color:red;'>❌ Không thể kết nối Database.</h2>";
    }

} catch (Exception $e) {

    echo "<h2 style='color:red;'>Lỗi:</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";

}
?>