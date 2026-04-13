<?php
$conn = new mysqli("localhost", "root", "", "pillbox_db");

if ($conn->connect_error) {
    die("Connection failed");
}

$sql = "SELECT time FROM medicine_schedule LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo $row['time'];
} else {
    echo "No Time Found";
}

$conn->close();
?>