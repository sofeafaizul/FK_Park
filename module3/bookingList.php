<?php
/* ===============================
   Booking List – Student
   Latest Booking on Top
   =============================== */

require '../module1/session.php';
require '../module1/db_connection.php';

requireLogin();

if ($_SESSION['user_role'] != 'student') {
    header("Location: ../module1/dashboard.php");
    exit();
}

$studentID = $_SESSION['user_id'];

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
    WHERE b.studentID = ?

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

    ORDER BY 
        b.date DESC,
        b.startTime DESC,
        b.bookingID DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute([$studentID]);
$result = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Booking List</title>

<style>
body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
}

/* ===== BLUE HEADER ===== */
.top-header {
    background: #0d6efd;
    padding: 14px 25px;
}

.top-header a {
    color: #ffffff;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
}

.top-header a:hover {
    text-decoration: underline;
}

/* ===== PAGE LAYOUT ===== */
.container {
    max-width: 1100px;
    margin: 30px auto;
    padding: 20px;
}

.card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.card h3 {
    margin-top: 0;
    color: #0d6efd;
}

/* ===== TABLE ===== */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

th {
    background: #f1f1f1;
}

/* ===== STATUS ===== */
.status-booked {
    color: #0d6efd;
    font-weight: 600;
}

.status-completed {
    color: green;
    font-weight: 600;
}

.status-cancelled {
    color: #dc3545;
    font-weight: 600;
}

/* ===== BACK LINK ===== */
.back-link {
    display: inline-block;
    margin-top: 15px;
    color: #0d6efd;
    text-decoration: none;
    font-weight: 600;
}

.back-link:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<!-- 🔵 BLUE HEADER -->
<div class="top-header">
    <a href="../module1/dashboard.php">← Back to Dashboard</a>
</div>

<div class="container">

<div class="card">
<h3>My Booking List</h3>

<?php if (empty($result)) { ?>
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

<?php foreach ($result as $row) { ?>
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

<a class="back-link" href="makeBooking.php">← Back to Make Booking</a>

</div>

<?php include 'footer.php'; ?>

</body>
</html>
