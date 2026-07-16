<?php

require_once "../../config/database.php";
require_once "../../config/session.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

$id = (int)$_GET['id'];

/* Lấy tên ảnh */

$stmt = $conn->prepare("
    SELECT thumbnail
    FROM news
    WHERE id = ?
");

$stmt->execute([$id]);

$news = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news) {
    header("Location: index.php");
    exit;
}

/* Xóa ảnh */

if (!empty($news['thumbnail'])) {

    $file = "../../uploads/news/" . $news['thumbnail'];

    if (file_exists($file)) {
        unlink($file);
    }

}

/* Xóa dữ liệu */

$stmt = $conn->prepare("
    DELETE FROM news
    WHERE id = ?
");

$stmt->execute([$id]);

header("Location:index.php?success=delete");
exit;