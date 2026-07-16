<?php
session_start();

header("Content-Type: application/json; charset=utf-8");

require_once "../config/database.php";
require_once "filter_badword.php";


$db = new Database();
$conn = $db->connect();

if(!isset($_SESSION['user'])){
    echo json_encode([
        "status"=>"login",
        "message"=>"Vui lòng đăng nhập để sử dụng AI."
    ]);
    exit;
}

$message = trim($_POST['message'] ?? '');

if($message==""){
    echo json_encode([
        "status"=>"error",
        "message"=>"Bạn chưa nhập nội dung."
    ]);
    exit;
}

$user_id=$_SESSION['user']['id'];


if(checkBadWord($message)){

    $stmt=$conn->prepare("
    INSERT INTO chat_history(user_id,message,type,created_at)
    VALUES(?,?, 'badword',NOW())
    ");

    $stmt->execute([
        $user_id,
        $message
    ]);

    echo json_encode([
        "status"=>"warning",
        "message"=>"Tin nhắn chứa nội dung không phù hợp."
    ]);

    exit;
}
$stmt=$conn->prepare("
SELECT answer
FROM faq
WHERE question LIKE ?
LIMIT 1
");

$stmt->execute([
"%".$message."%"
]);

$faq=$stmt->fetch(PDO::FETCH_ASSOC);

if($faq){

    echo json_encode([
        "status"=>"success",
        "message"=>$faq['answer']
    ]);

    exit;
}
$stmt=$conn->prepare("
SELECT *
FROM procedures
WHERE
title LIKE ?
OR description LIKE ?
LIMIT 1
");

$stmt->execute([
"%".$message."%",
"%".$message."%"
]);

$row=$stmt->fetch(PDO::FETCH_ASSOC);

if($row){

    $reply="";

    $reply.="📌 ".$row['title']."\n\n";

    $reply.="".$row['description']."\n\n";

    $reply.="Thời gian: ".$row['processing_time']."\n";

    $reply.="Lệ phí: ".$row['fee'];

    echo json_encode([
        "status"=>"success",
        "message"=>$reply
    ]);

    exit;
}
$stmt=$conn->prepare("
SELECT title,summary
FROM news
WHERE
title LIKE ?
OR summary LIKE ?
LIMIT 1
");

$stmt->execute([
"%".$message."%",
"%".$message."%"
]);

$news=$stmt->fetch(PDO::FETCH_ASSOC);

if($news){

    echo json_encode([
        "status"=>"success",
        "message"=>$news['title']."\n\n".$news['summary']
    ]);

    exit;
}


require_once "gemini.php";

$answer = askGemini($message);

echo json_encode([
    "status"=>"success",
    "message"=>$answer
]);