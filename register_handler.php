<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_type = $_POST['user_type'];
    
    if ($user_type == 'patient') {
        include 'register_patient.php';
    } elseif ($user_type == 'doctor') {
        include 'register_doctor.php';
    } else {
        echo "Please select a user type";
    }
}
?>