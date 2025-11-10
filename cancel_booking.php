<?php
include 'database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "UPDATE bookings SET status='cancelled' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "Booking cancelled successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
<a href="view_bookings.php">Go Back</a>
