<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_type = $_POST['user_type'];
    
    if ($user_type == 'patient') {
        include 'login_patient.php';
    } elseif ($user_type == 'doctor') {
        include 'login_doctor.php';
    } else {
        echo "Please select a user type";
    }
}
?>