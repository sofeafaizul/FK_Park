<?php
/* ===============================
   Booking List – Student
   Hide Clashing Bookings
   =============================== */

require 'session.php';
require 'db_connection.php';
include 'header.php';

$studentID = $_SESSION['studentID'];

/*
  This query:
  - Shows only this student's bookings
  - Hides bookings that clash with another booking
    (same space, same date, overlapping time)
*/
$sql = "
    SELECT 
        b.bookingID,
        b.date,
        b.startTime,
        b.endTime,
        b.status,
        b.qrBookingCode,
        p.spaceNo
    FROM booking b
    JOIN parkingspace p ON b.spaceID = p.spaceID
    WHERE b.studentID = '$studentID'

    AND NOT EXISTS (
        SELECT 1
        FROM booking b2
        WHERE b2.spaceID = b.spaceID
          AND b2.date = b.date
          AND b2.bookingID <> b.bookingID
          AND b2.status = 'booked'
          AND b.startTime < b2.endTime
          AND b.endTime > b2.startTime
    )

    ORDER BY b.date DESC
";

$result = $conn->query($sql);
?>

<div class="card">
    <h3>My Booking List</h3>

    <?php if ($result->num_rows == 0) { ?>
        <p>No bookings found.</p>
    <?php } else { ?>

    <table>
        <tr>
            <th>Parking Space</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>QR Code</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['spaceNo']) ?></td>
            <td><?= htmlspecialchars($row['date']) ?></td>
            <td>
                <?= date('H:i', strtotime($row['startTime'])) ?> -
                <?= date('H:i', strtotime($row['endTime'])) ?>
            </td>
            <td class="status-<?= htmlspecialchars($row['status']) ?>">
                <?= ucfirst($row['status']) ?>
            </td>
            <td><?= htmlspecialchars($row['qrBookingCode']) ?></td>
            <td>
                <?php if ($row['status'] == 'booked') { ?>
                    <a href="updateBooking.php?id=<?= $row['bookingID'] ?>">Update</a> |
                    <a href="cancelBooking.php?id=<?= $row['bookingID'] ?>"
                       onclick="return confirm('Cancel this booking?');">
                       Cancel
                    </a> |
                    <a href="parkingScan.php?bookingID=<?= $row['bookingID'] ?>">
                        Park
                    </a>
                <?php } else { ?>
                    -
                <?php } ?>
            </td>
        </tr>
        <?php } ?>

    </table>
    <?php } ?>
</div>

<a href="makeBooking.php">← Back to Make Booking</a>

<?php include 'footer.php'; ?>
