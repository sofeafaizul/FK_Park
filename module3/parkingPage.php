<?php
require 'session.php';
require 'db_connection.php';

if (!isset($_GET['bookingID'])) {
    die("Booking ID missing");
}

$bookingID = $_GET['bookingID'];
$startTime = date("H:i:s");

/* Get plate number */
$stmt = $conn->prepare("
    SELECT v.plateNo
    FROM booking b
    JOIN vehicle v ON b.studentID = v.studentID
    WHERE b.bookingID = ?
");
$stmt->bind_param("i", $bookingID);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Parking Page</title>
    <link rel="stylesheet" href="stylesM2.css">
</head>
<body>

<div class="container">
    <div class="card" style="max-width:400px;margin:auto;text-align:center;">
        <h3>Welcome to the Parking Page</h3>
        <p>Please insert the expected parking duration and other details</p>

        <form method="post" action="saveParking.php">
            <input type="hidden" name="bookingID" value="<?= $bookingID ?>">

            <label>Expected Parking Duration (hours)</label>
            <input type="number" name="duration" min="1" required>

            <label>Car Plate Number</label>
            <input type="text" name="plateNo"
                   value="<?= $data['plateNo'] ?>" required>

            <label>Parking Start Time</label>
            <input type="text" value="<?= $startTime ?>" readonly>

            <button type="submit">Submit</button>
        </form>
    </div>
</div>

</body>
</html>
