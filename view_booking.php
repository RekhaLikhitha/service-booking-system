<?php
include 'database.php';

echo "<h2>All Service Bookings</h2>";
$result = $conn->query("SELECT * FROM bookings");

if ($result->num_rows > 0) {
    echo "<table border='1'><tr><th>ID</th><th>Customer</th><th>Service</th><th>Date</th><th>Status</th><th>Action</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>".$row["id"]."</td>
            <td>".$row["customer"]."</td>
            <td>".$row["service"]."</td>
            <td>".$row["date"]."</td>
            <td>".$row["status"]."</td>
            <td><a href='cancel_booking.php?id=".$row["id"]."'>Cancel</a></td>
        </tr>";
    }
    echo "</table>";
} else {
    echo "No bookings found.";
}
$conn->close();
?>
