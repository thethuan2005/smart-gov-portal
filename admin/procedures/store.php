<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/database.php";
require_once "../../config/session.php";

if (!isset($_SESSION['admin']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit;
}

$db   = new Database();
$conn = $db->connect();

// 1. Lấy dữ liệu post từ form
$category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
$title       = trim($_POST['title'] ?? $_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$documents   = trim($_POST['documents'] ?? '');
$time        = trim($_POST['processing_time'] ?? '');
$fee         = trim($_POST['fee'] ?? '');
$result      = trim($_POST['result'] ?? '');
$steps       = trim($_POST['steps'] ?? '');
$status      = isset($_POST['status']) ? (int)$_POST['status'] : 1;

// Validate cơ bản
if (empty($category_id) || empty($title)) {
    header("Location: create.php?error=missing_fields");
    exit;
}

try {
    $conn->beginTransaction();

    // -------------------------------------------------------------
    // A. LƯU VÀO BẢNG `procedures`
    // -------------------------------------------------------------
    $stmtColumnProc = $conn->prepare("DESCRIBE procedures");
    $stmtColumnProc->execute();
    $procColumns = $stmtColumnProc->fetchAll(PDO::FETCH_COLUMN);

    $insertData = [];
    
    if (in_array('category_id', $procColumns)) $insertData['category_id'] = $category_id;
    
    // Khớp tên cột tiêu đề
    if (in_array('title', $procColumns)) {
        $insertData['title'] = $title;
    } elseif (in_array('name', $procColumns)) {
        $insertData['name'] = $title;
    }

    if (in_array('description', $procColumns)) $insertData['description'] = $description;
    
    // Khớp tên cột giấy tờ
    if (in_array('required_documents', $procColumns)) {
        $insertData['required_documents'] = $documents;
    } elseif (in_array('documents', $procColumns)) {
        $insertData['documents'] = $documents;
    }

    // Khớp tên cột thời gian
    if (in_array('processing_time', $procColumns)) {
        $insertData['processing_time'] = $time;
    } elseif (in_array('time', $procColumns)) {
        $insertData['time'] = $time;
    }

    if (in_array('fee', $procColumns)) $insertData['fee'] = $fee;
    if (in_array('result', $procColumns)) $insertData['result'] = $result;

    // Khớp tên cột quy trình
    if (in_array('steps', $procColumns)) {
        $insertData['steps'] = $steps;
    } elseif (in_array('procedure_steps', $procColumns)) {
        $insertData['procedure_steps'] = $steps;
    } elseif (in_array('process_steps', $procColumns)) {
        $insertData['process_steps'] = $steps;
    }

    if (in_array('status', $procColumns)) $insertData['status'] = $status;
    if (in_array('created_at', $procColumns)) $insertData['created_at'] = date('Y-m-d H:i:s');
    if (in_array('updated_at', $procColumns)) $insertData['updated_at'] = date('Y-m-d H:i:s');

    // Ghép SQL động cho procedures
    $fields = array_keys($insertData);
    $placeholders = array_map(function($f) { return ":$f"; }, $fields);

    $sqlProc = "INSERT INTO procedures (" . implode(", ", $fields) . ") VALUES (" . implode(", ", $placeholders) . ")";
    
    $stmtProc = $conn->prepare($sqlProc);
    foreach ($insertData as $key => $val) {
        $stmtProc->bindValue(":$key", $val);
    }
    $stmtProc->execute();

    $procedure_id = $conn->lastInsertId(); // Lấy ID vừa tạo

    // -------------------------------------------------------------
    // B. LƯU FILE VÀO BẢNG `documents` (NẾU CÓ CHỌN FILE)
    // -------------------------------------------------------------
    if (isset($_FILES['document_file']) && $_FILES['document_file']['error'] === UPLOAD_ERR_OK) {
        
        $fileTmpPath   = $_FILES['document_file']['tmp_name'];
        $fileName      = $_FILES['document_file']['name'];
        $fileSize      = $_FILES['document_file']['size'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Thư mục lưu trữ file
        $uploadFileDir = '../../uploads/documents/';
        if (!is_dir($uploadFileDir)) {
            mkdir($uploadFileDir, 0755, true);
        }

        $newFileName = time() . '_' . md5($fileName) . '.' . $fileExtension;
        $destPath    = $uploadFileDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $fileUrl = 'uploads/documents/' . $newFileName;

            // Kiểm tra cấu trúc cột của bảng documents
            $stmtColumnDoc = $conn->prepare("DESCRIBE documents");
            $stmtColumnDoc->execute();
            $docColumns = $stmtColumnDoc->fetchAll(PDO::FETCH_COLUMN);

            $docData = [];
            if (in_array('procedure_id', $docColumns)) $docData['procedure_id'] = $procedure_id;
            if (in_array('title', $docColumns)) $docData['title'] = $fileName;
            
            if (in_array('file_path', $docColumns)) {
                $docData['file_path'] = $fileUrl;
            } elseif (in_array('path', $docColumns)) {
                $docData['path'] = $fileUrl;
            }

            if (in_array('file_size', $docColumns)) $docData['file_size'] = $fileSize;
            if (in_array('file_type', $docColumns)) $docData['file_type'] = $fileExtension;
            if (in_array('created_at', $docColumns)) $docData['created_at'] = date('Y-m-d H:i:s');

            // Ghép SQL động cho documents
            $docFields = array_keys($docData);
            $docPlaceholders = array_map(function($f) { return ":$f"; }, $docFields);

            $sqlDoc = "INSERT INTO documents (" . implode(", ", $docFields) . ") VALUES (" . implode(", ", $docPlaceholders) . ")";
            
            $stmtDoc = $conn->prepare($sqlDoc);
            foreach ($docData as $key => $val) {
                $stmtDoc->bindValue(":$key", $val);
            }
            $stmtDoc->execute();
        }
    }

    $conn->commit();
    header("Location: index.php?success=add");
    exit;

} catch (Exception $e) {
    $conn->rollBack();
    die("Lỗi xử lý hệ thống: " . $e->getMessage());
}