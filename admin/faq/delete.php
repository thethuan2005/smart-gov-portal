<?php
require_once "../../config/database.php";
require_once "../../config/session.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $db   = new Database();
    $conn = $db->connect();

    $stmt = $conn->prepare("DELETE FROM faqs WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php?success=delete");
exit;