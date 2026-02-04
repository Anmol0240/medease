<?php
session_start();
if (!isset($_SESSION['patient_id'])) {
    header("Location: login.html");
    exit();
}

include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['medical_file'])) {
    $patient_id = $_SESSION['patient_id'];
    $file = $_FILES['medical_file'];
    
    // Create uploads directory if it doesn't exist
    $upload_dir = "uploads/";
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // Generate unique filename
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $unique_filename = $patient_id . "_" . time() . "." . $file_extension;
    $file_path = $upload_dir . $unique_filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        // Save to database
        $record_name = $file['name'];
        $sql = "INSERT INTO medical_records (patient_id, record_name, file_path) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $patient_id, $record_name, $file_path);
        
        if ($stmt->execute()) {
            header("Location: patdash.php");
            exit();
        } else {
            echo "Database error: " . $conn->error;
        }
    } else {
        echo "Failed to upload file";
    }
}
$conn->close();
?>