<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/database.php";
require_once "../../config/session.php";


$db = new Database();
$conn = $db->connect();
$user_id = $_SESSION['admin']['id'];
$field_id = $_POST['field_id'];
$title = trim($_POST['title']);
$summary = trim($_POST['summary']);
$content = trim($_POST['content']);
$status = $_POST['status'];

$slug = strtolower($title);
$slug = str_replace(" ", "-", $slug);

$image = "";

if(isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error']==0){

    $image = time()."_".$_FILES['thumbnail']['name'];

    move_uploaded_file(

        $_FILES['thumbnail']['tmp_name'],

        "../../uploads/news/".$image

    );

}

$sql = "INSERT INTO news
(
field_id,
user_id,
title,
slug,
summary,
content,
thumbnail,
views,
status,
published_at
)
VALUES
(
?,?,?,?,?,?,?,?,?,NOW()
)";

$stmt = $conn->prepare($sql);

$stmt->execute([
    $field_id,
    $user_id,
    $title,
    $slug,
    $summary,
    $content,
    $image,
    0,
    $status
]);

header("Location:index.php?success=add");

exit;