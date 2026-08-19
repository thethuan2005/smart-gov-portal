<?php
require_once "../../config/database.php";
require_once "../../config/session.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

$tab = $_GET['tab'] ?? 'news';
$id = (int)($_GET['id'] ?? 0);
$tableName = ($tab === 'procedure') ? 'procedure_categories' : 'news_categories';

if ($id > 0) {
    $db = new Database();
    $conn = $db->connect();

    $stmt = $conn->prepare("DELETE FROM {$tableName} WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php?tab={$tab}&success=delete");
exit;