<?php
include 'database.php';

echo "<h2>Welcome to Appointment Management System</h2>";

// Fetch all appointments
$result = $conn->query("SELECT * FROM appointments");

if ($result->num_rows > 0) {
    echo "<ul>";
    while($row = $result->fetch_assoc()) {
        echo "<li>" . $row["name"] . " - " . $row["date"] . " at " . $row["time"] . "</li>";
    }
    echo "</ul>";
} else {
    echo "No appointments found.";
}
$conn->close();
?>
