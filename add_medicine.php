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

$success = "";
$error = "";

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $medicine_name = $_POST['medicine_name'];
    $compartment = $_POST['compartment'];
    $dosage = $_POST['dosage'];
    $time = $_POST['time'];

    $sql = "INSERT INTO medicine_schedule 
            (medicine_name, compartment, dosage, time, status)
            VALUES ('$medicine_name', '$compartment', '$dosage', '$time', 'pending')";

    if ($conn->query($sql) === TRUE) {
        $success = "Medicine Saved Successfully!";
    } else {
        $error = "Something went wrong!";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Medicine</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4CAF50, #2196F3);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-box {
            background: white;
            padding: 40px;
            width: 350px;
            border-radius: 10px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        input[type="text"],
        input[type="number"],
        input[type="time"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background: #4CAF50;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        input[type="submit"]:hover {
            background: #45a049;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #2196F3;
            font-weight: bold;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
        }

        .title {
            text-align: center;
            font-size: 18px;
            color: #2196F3;
            font-weight: bold;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>

<div class="form-box">
    <div class="title">💊 Smart Pillbox</div>
    <h2>Add Medicine</h2>

    <?php
    if ($success != "") {
        echo "<div class='success'>$success</div>";
    }
    if ($error != "") {
        echo "<div class='error'>$error</div>";
    }
    ?>

    <form method="POST">
        <input type="text" name="medicine_name" placeholder="Medicine Name" required>
        <input type="number" name="compartment" placeholder="Compartment Number" required>
        <input type="text" name="dosage" placeholder="Dosage" required>
        <input type="time" name="time" required>
        <input type="submit" value="Save Medicine">
    </form>

    <a href="dashboard.php" class="back">⬅ Back to Dashboard</a>
</div>

</body>
</html>
