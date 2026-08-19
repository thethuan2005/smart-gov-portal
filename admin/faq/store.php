<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if (!isset($_SESSION['admin']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit;
}

$question = trim($_POST['question'] ?? '');
$answer   = trim($_POST['answer'] ?? '');
$status   = isset($_POST['status']) ? (int)$_POST['status'] : 1;

if (empty($question) || empty($answer)) {
    header("Location: create.php?error=empty");
    exit;
}

$db   = new Database();
$conn = $db->connect();

try {
    // Tự động nhận diện cấu trúc tên cột bảng faqs
    $stmtColumn = $conn->prepare("DESCRIBE faqs");
    $stmtColumn->execute();
    $columns = $stmtColumn->fetchAll(PDO::FETCH_COLUMN);

    $qCol = in_array('question', $columns) ? 'question' : 'title';
    $aCol = in_array('answer', $columns) ? 'answer' : 'content';

    $sql = "INSERT INTO faqs ({$qCol}, {$aCol}, status) VALUES (:q, :a, :status)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':q'      => $question,
        ':a'      => $answer,
        ':status' => $status
    ]);

    header("Location: index.php?success=add");
    exit;

} catch (PDOException $e) {
    die("Lỗi lưu cơ sở dữ liệu: " . $e->getMessage());
}