<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

$id          = $_POST['id'];
$category_id = $_POST['category_id'];
$title       = trim($_POST['title']);
$summary     = trim($_POST['summary']);
$content     = trim($_POST['content']);
$status      = $_POST['status'];

$image = $_POST['old_image'];

/* Tạo slug */

$slug = strtolower($title);
$slug = preg_replace('/[^a-z0-9]+/','-',$slug);
$slug = trim($slug,'-');

/* Upload ảnh mới */

if(isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error']==0){

    if($image != "" && file_exists("../../uploads/news/".$image)){
        unlink("../../uploads/news/".$image);
    }

    $image = time()."_".$_FILES['thumbnail']['name'];

    move_uploaded_file(
        $_FILES['thumbnail']['tmp_name'],
        "../../uploads/news/".$image
    );
}

/* Update */

$sql = "UPDATE news SET

category_id=?,
title=?,
slug=?,
summary=?,
content=?,
thumbnail=?,
status=?,
updated_at=NOW()

WHERE id=?";

$stmt = $conn->prepare($sql);

$stmt->execute([

$category_id,
$title,
$slug,
$summary,
$content,
$image,
$status,
$id

]);

header("Location:index.php?success=update");
exit;