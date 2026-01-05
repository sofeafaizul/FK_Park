<?php
require 'session.php';
require 'db_connection.php';
include 'header.php';

$spaceID = $_POST['spaceID'];
$date = $_POST['date'];
$startTime = $_POST['startTime'];
$endTime = $_POST['endTime'];

$space = $conn->query("
    SELECT spaceNo FROM parkingspace WHERE spaceID='$spaceID'
")->fetch_assoc();
?>

<div class="card">
    <h3>Confirm Booking</h3>

    <p><strong>Parking Space:</strong> <?= $space['spaceNo'] ?></p>
    <p><strong>Date:</strong> <?= $date ?></p>
    <p><strong>Time:</strong> <?= $startTime ?> - <?= $endTime ?></p>

    <form method="POST" action="save_booking.php">
        <input type="hidden" name="spaceID" value="<?= $spaceID ?>">
        <input type="hidden" name="date" value="<?= $date ?>">
        <input type="hidden" name="startTime" value="<?= $startTime ?>">
        <input type="hidden" name="endTime" value="<?= $endTime ?>">

        <button type="submit">Confirm & Checkout</button>
        <a href="makeBooking.php">Cancel</a>
    </form>
</div>

<?php include 'footer.php'; ?>
