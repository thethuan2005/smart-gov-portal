<?php

require_once "../../config/database.php";

$db = new Database();
$conn = $db->connect();

$id=$_POST['id'];

$name=trim($_POST['category_name']);

$status=$_POST['status'];

$slug=strtolower($name);
$slug=str_replace(" ","-",$slug);

$sql="UPDATE categories

SET

category_name=?,
slug=?,
status=?

WHERE id=?";

$stmt=$conn->prepare($sql);

$stmt->execute([
$name,
$slug,
$status,
$id
]);

header("Location:index.php?success=edit");
exit;