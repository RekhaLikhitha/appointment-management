<?php
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    $sql = "INSERT INTO appointments (name, date, time) VALUES ('$name', '$date', '$time')";
    if ($conn->query($sql) === TRUE) {
        echo "Appointment added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
