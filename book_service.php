<?php
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer = $_POST['customer'];
    $service = $_POST['service'];
    $date = $_POST['date'];

    $sql = "INSERT INTO bookings (customer, service, date, status) VALUES ('$customer', '$service', '$date', 'booked')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Service booked successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>

<form method="POST">
    <h2>Book a Service</h2>
    Name: <input type="text" name="customer" required><br><br>
    Service: <input type="text" name="service" required><br><br>
    Date: <input type="date" name="date" required><br><br>
    <input type="submit" value="Book Service">
</form>
