<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "pillbox_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$medicine_name = $_POST['medicine_name'];
$compartment = $_POST['compartment'];
$dosage = $_POST['dosage'];
$time = $_POST['time'];

$sql = "INSERT INTO medicine_schedule 
        (medicine_name, compartment, dosage, time, status)
        VALUES ('$medicine_name', '$compartment', '$dosage', '$time', 'pending')";

if ($conn->query($sql) === TRUE) {
    header("Location: add_medicine.php?success=1");
    exit();
} else {
    header("Location: add_medicine.php?error=1");
    exit();
}

$conn->close();
?>
