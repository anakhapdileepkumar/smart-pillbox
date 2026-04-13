<?php
session_start();



if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart Pillbox Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4CAF50, #2196F3);
            text-align: center;
            color: white;
        }

        .container {
            margin-top: 100px;
        }

        h1 {
            font-size: 32px;
        }

        .card {
            display: inline-block;
            background: white;
            color: #333;
            padding: 30px;
            margin: 20px;
            border-radius: 10px;
            width: 200px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.05);
        }

        a {
            text-decoration: none;
            font-weight: bold;
            color: #4CAF50;
        }

        .logout {
            background: #f44336;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            position: absolute;
            top: 20px;
            right: 20px;
        }

    </style>
</head>
<body>

<a href="logout.php" class="logout">Logout</a>

<div class="container">
    <h1>💊 Welcome, <?php echo $_SESSION['username']; ?>!</h1>
    <p>Smart Medicine Reminder System</p>

    <div class="card">
        <h3>Add Medicine</h3>
        <p>Add new medicine schedule</p>
        <a href="add_medicine.php">Go →</a>
    </div>

    <div class="card">
        <h3>View Schedule</h3>
        <p>Check medicine status</p>
        <a href="view_schedule.php">Go →</a>
    </div>
</div>

</body>
</html>
