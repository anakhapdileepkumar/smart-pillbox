<?php
$conn = new mysqli("localhost", "root", "", "pillbox_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['compartment'])) {
    die("No compartment received");
}

$compartment = intval($_GET['compartment']);

$sql = "UPDATE medicine_schedule 
        SET status='Taken' 
        WHERE compartment=$compartment AND LOWER(status)='pending'";

if ($conn->query($sql) === TRUE) {
    if ($conn->affected_rows > 0) {
        echo "Status updated successfully for compartment " . $compartment;
    } else {
        echo "No pending row found for this compartment";
    }
} else {
    echo "SQL Error: " . $conn->error;
}

$conn->close();
?>