<?php
require 'db_connection.php';
include 'header.php';

$id = $_GET['id'];
$b = $conn->query("
    SELECT * FROM booking WHERE bookingID='$id'
")->fetch_assoc();
?>

<div class="card">
    <h3>Update Booking</h3>

    <form method="POST" action="updateBookingSave.php">
        <input type="hidden" name="bookingID" value="<?= $id ?>">

        <label>Date</label>
        <input type="date" name="date" value="<?= $b['date'] ?>" required>

        <label>Start Time</label>
        <input type="time" name="startTime"
               value="<?= date('H:i', strtotime($b['startTime'])) ?>" required>

        <label>End Time</label>
        <input type="time" name="endTime"
               value="<?= date('H:i', strtotime($b['endTime'])) ?>" required>

        <button type="submit">Update</button>
    </form>
</div>

<?php include 'footer.php'; ?>
