<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "pillbox_db";

$conn = new mysqli($servername, $username, $password, $database);

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user = $_POST['username'];

    $result = $conn->query("SELECT * FROM users WHERE username='$user'");

    if ($result->num_rows > 0) {

        // Generate random token
        $token = bin2hex(random_bytes(16));

        // Store token in database
        $conn->query("UPDATE users SET reset_token='$token' WHERE username='$user'");

        // Redirect to reset page with token
        header("Location: reset_password.php?token=$token");
        exit();

    } else {
        $message = "Username not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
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

        .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Forgot Password</h2>

    <?php if($message != "") echo "<div class='error'>$message</div>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>
        <button type="submit">Reset Password</button>
    </form>

</div>

</body>
</html>
