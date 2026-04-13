<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "pillbox_db";

$conn = new mysqli($servername, $username, $password, $database);

$message = "";

if (!isset($_GET['token'])) {
    die("Invalid request!");
}

$token = $_GET['token'];

// Check if token exists
$result = $conn->query("SELECT * FROM users WHERE reset_token='$token'");

if ($result->num_rows == 0) {
    die("Invalid or expired token!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $new_password = $_POST['new_password'];

    // Update password and clear token
    $conn->query("UPDATE users SET password='$new_password', reset_token=NULL WHERE reset_token='$token'");

    $message = "Password updated successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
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

        .box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 300px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
            text-align: center;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .success {
            color: green;
            margin-bottom: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Reset Password</h2>

    <?php if($message != "") echo "<div class='success'>$message</div>"; ?>

    <form method="POST">
        <input type="password" name="new_password" placeholder="Enter New Password" required>
        <button type="submit">Update Password</button>
    </form>

</div>

</body>
</html>
