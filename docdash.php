<?php
session_start();
if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.html");
    exit();
}

include 'db_connect.php';

$doctor_id = $_SESSION['doctor_id'];
$username = $_SESSION['username'];

// Get all patients and their records
$sql = "SELECT p.id, p.username, p.full_name, p.email, 
        COUNT(mr.id) as record_count
        FROM patients p
        LEFT JOIN medical_records mr ON p.id = mr.patient_id
        GROUP BY p.id
        ORDER BY p.full_name";
$result = $conn->query($sql);
$patients = [];
while ($row = $result->fetch_assoc()) {
    $patients[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Med-Ease - Doctor Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600&display=swap" rel="stylesheet">
    <style>
        #app {
            max-width: 800px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1, h2 { color: #333; text-align: center; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #4caf50;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        button {
            background-color: #4caf50;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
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
                    <li><a href="logout.php">LOG OUT</a></li>
                </ul>
            </div>
        </nav>
        <div class="text-box">
            <h1 style="color: white">Med-Ease</h1>
        </div>
    </section>

    <h1>Doctor Dashboard</h1>
    <div id="app">
        <h2>Welcome, Dr. <?php echo htmlspecialchars($username); ?></h2>
        
        <h2>All Patients:</h2>
        <?php if (count($patients) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Patient Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Records</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($patients as $patient): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($patient['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($patient['username']); ?></td>
                            <td><?php echo htmlspecialchars($patient['email']); ?></td>
                            <td><?php echo $patient['record_count']; ?> file(s)</td>
                            <td>
                                <a href="view_patient_records.php?patient_id=<?php echo $patient['id']; ?>">
                                    <button>View Records</button>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No patients registered yet.</p>
        <?php endif; ?>
        
        <br><br>
        <a href="logout.php"><button>Logout</button></a>
    </div>

    <section class="footer">
        <p><a href="terms.html">Terms & conditions &copy;</a></p>
    </section>
</body>
</html>