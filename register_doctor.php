<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $full_name = $_POST['full_name'];
    $specialization = $_POST['specialization'];
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $check_sql = "SELECT * FROM doctors WHERE username = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo "Username already exists";
    } else {
        $insert_sql = "INSERT INTO doctors (username, password, email, full_name, specialization) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("sssss", $username, $hashed_password, $email, $full_name, $specialization);
        
        if ($stmt->execute()) {
            header("Location: login.html");
            exit();
        } else {
            echo "Error: " . $conn->error;
        }
    }
    
    $stmt->close();
}
$conn->close();
?>