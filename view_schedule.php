<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$database = "pillbox_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Delete medicine
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM medicine_schedule WHERE id=$id");
    header("Location: view_schedule.php");
    exit();
}

// Mark as taken
if (isset($_GET['taken'])) {
    $id = $_GET['taken'];
    $conn->query("UPDATE medicine_schedule SET status='Taken' WHERE id=$id");
    header("Location: view_schedule.php");
    exit();
}

$result = $conn->query("SELECT * FROM medicine_schedule ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Medicine Schedule</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4CAF50, #2196F3);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 85%;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #4CAF50;
            color: white;
            padding: 12px;
        }

        td {
            padding: 12px;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .taken {
            background-color: #4CAF50;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .pending {
            background-color: orange;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .btn {
            padding: 6px 10px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }

        .btn-taken {
            background-color: #4CAF50;
        }

        .btn-delete {
            background-color: #f44336;
        }

        .btn-back {
            display: block;
            width: 200px;
            margin: 20px auto 0;
            padding: 10px;
            text-align: center;
            background: #2196F3;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-back:hover {
            background: #1976D2;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>💊 Smart Pillbox - Medicine Schedule</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Medicine</th>
            <th>Compartment</th>
            <th>Dosage</th>
            <th>Time</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['id']."</td>";
            echo "<td>".$row['medicine_name']."</td>";
            echo "<td>".$row['compartment']."</td>";
            echo "<td>".$row['dosage']."</td>";
            echo "<td>".$row['time']."</td>";

            if (strtolower($row['status']) == 'taken') {
                echo "<td><span class='taken'>Taken</span></td>";
                echo "<td>
                        <a href='?delete=".$row['id']."' class='btn btn-delete'>Delete</a>
                      </td>";
            } else {
                echo "<td><span class='pending'>Pending</span></td>";
                echo "<td>
                        <a href='?taken=".$row['id']."' class='btn btn-taken'>Mark as Taken</a>
                        <a href='?delete=".$row['id']."' class='btn btn-delete'>Delete</a>
                      </td>";
            }

            echo "</tr>";
        }
        ?>
    </table>

    <a href="dashboard.php" class="btn-back">⬅ Back to Dashboard</a>

</div>

</body>
</html>

<?php
$conn->close();
?>