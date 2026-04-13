<?php
$conn = new mysqli("localhost", "root", "", "pillbox_db");

$id = $_POST['id'];

$sql = "DELETE FROM medicine_schedule WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: view_schedule.php");
} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>
