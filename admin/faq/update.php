<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if (!isset($_SESSION['admin']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit;
}

$id       = (int)($_POST['id'] ?? 0);
$question = trim($_POST['question'] ?? '');
$answer   = trim($_POST['answer'] ?? '');
$status   = isset($_POST['status']) ? (int)$_POST['status'] : 1;

if (empty($question) || empty($answer) || $id <= 0) {
    header("Location: edit.php?id={$id}&error=empty");
    exit;
}

$db   = new Database();
$conn = $db->connect();

try {
    $stmtColumn = $conn->prepare("DESCRIBE faqs");
    $stmtColumn->execute();
    $columns = $stmtColumn->fetchAll(PDO::FETCH_COLUMN);

    $qCol = in_array('question', $columns) ? 'question' : 'title';
    $aCol = in_array('answer', $columns) ? 'answer' : 'content';

    $sql = "UPDATE faqs SET {$qCol} = :q, {$aCol} = :a, status = :status WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':q'      => $question,
        ':a'      => $answer,
        ':status' => $status,
        ':id'     => $id
    ]);

    header("Location: index.php?success=edit");
    exit;

} catch (PDOException $e) {
    die("Lỗi cập nhật CSDL: " . $e->getMessage());
}