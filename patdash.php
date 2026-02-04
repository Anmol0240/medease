<?php
session_start();
if (!isset($_SESSION['patient_id'])) {
    header("Location: login.html");
    exit();
}

include 'db_connect.php';

$patient_id = $_SESSION['patient_id'];
$username = $_SESSION['username'];

// Get patient's medical records
$sql = "SELECT * FROM medical_records WHERE patient_id = ? ORDER BY upload_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
$records = [];
while ($row = $result->fetch_assoc()) {
    $records[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Med-Ease - Patient Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600&display=swap" rel="stylesheet">
    <style>
        #app {
            max-width: 600px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1, h2 { color: #333; text-align: center; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 8px; }
        button {
            background-color: #4caf50;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <section class="headermin">
        <nav>
            <a href="index2.html"><img src="images/logo.png"></a>
            <div class="nav-links">
                <ul>
                    <li><a href="index2.html">HOME</a></li>
                    <li><a href="Booking.html">BOOKINGS</a></li>
                    <li><a href="medrec.html">MEDICAL RECORDS</a></li>
                    <li><a href="pharmaLocator.html">PHARMALOCATOR</a></li>
                    <li><a href="logout.php">LOG OUT</a></li>
                </ul>
            </div>
        </nav>
        <div class="text-box">
            <h1 style="color: white">Med-Ease</h1>
        </div>
    </section>

    <h1>Patient Dashboard</h1>
    <div id="app">
        <h2>Welcome, <?php echo htmlspecialchars($username); ?></h2>
        
        <h2>Your Records:</h2>
        <ul>
            <?php if (count($records) > 0): ?>
                <?php foreach ($records as $record): ?>
                    <li><?php echo htmlspecialchars($record['record_name']); ?> - <?php echo $record['upload_date']; ?></li>
                <?php endforeach; ?>
            <?php else: ?>
                <li>No records uploaded yet</li>
            <?php endif; ?>
        </ul>

        <h2>Upload Your Records:</h2>
        <form action="upload_record.php" method="POST" enctype="multipart/form-data">
            <input type="file" name="medical_file" required>
            <button type="submit">Upload</button>
        </form>
        
        <hr>
        <h3 style="text-align: center">Chat Box</h3>
        <a href="framead.html" style="margin-left: 40%"><img src="images/chat.jpg" style="height: 50px; width: 50px"></a>
        <br>
        <h3 style="text-align: center">Video Call</h3>
        <a href="meet.html" style="margin-left: 40%"><img src="zoom.jpg" style="height: 50px; width: 50px"></a>
        <br><br>
        
        <a href="logout.php"><button>Logout</button></a>
    </div>

    <section class="footer">
        <p><a href="terms.html">Terms & conditions &copy;</a></p>
    </section>
</body>
</html>