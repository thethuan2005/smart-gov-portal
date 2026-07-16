<?php

require_once "../../config/database.php";

$id=$_GET['id'];

$db=new Database();

$conn=$db->connect();

$sql="DELETE FROM categories WHERE id=?";

$stmt=$conn->prepare($sql);

$stmt->execute([$id]);

header("Location:index.php?success=delete");

exit;