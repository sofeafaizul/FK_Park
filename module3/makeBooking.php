<?php
require 'session.php';
require 'db_connection.php';
include 'header.php';
?>

<div class="card">
    <h3>Make Parking Booking</h3>

    <form method="POST" action="confirmBooking.php">

        <label>Parking Space</label>
        <select name="spaceID" required>
            <?php
            $q = $conn->query("SELECT * FROM parkingspace");
            while ($s = $q->fetch_assoc()) {
                echo "<option value='{$s['spaceID']}'>{$s['spaceNo']}</option>";
            }
            ?>
        </select>

        <label>Date</label>
        <input type="date" name="date" required>

        <label>Start Time</label>
        <input type="time" name="startTime" required>

        <label>End Time</label>
        <input type="time" name="endTime" required>

        <button type="submit">Confirm Booking</button>
    </form>
</div>

<a href="bookingList.php">View My Bookings</a>

<?php include 'footer.php'; ?>
