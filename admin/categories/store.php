<?php

require_once "../../config/database.php";

$name = trim($_POST['category_name']);

$slug = strtolower($name);

$slug = str_replace(" ","-",$slug);

$db = new Database();

$conn = $db->connect();

$sql = "INSERT INTO categories(category_name,slug,status)

VALUES(?,?,1)";

$stmt = $conn->prepare($sql);

$stmt->execute([$name,$slug]);

header("Location:index.php?success=add");
exit;