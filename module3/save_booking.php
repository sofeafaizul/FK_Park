<?php
require '../module1/session.php';
require '../module1/db_connection.php';

requireLogin();

$studentID = $_SESSION['user_id'];
$spaceID   = $_POST['spaceID'];
$date      = $_POST['date'];

$startTime = $_POST['startTime'];
$endTime   = $_POST['endTime'];

$start = $date . ' ' . $startTime;
$end   = $date . ' ' . $endTime;

$qrCode = 'QR-' . uniqid();

/* ===============================
   1. CLASH CHECK (BEFORE INSERT)
   =============================== */
$checkStmt = $conn->prepare("
    SELECT *
    FROM booking
    WHERE spaceID = ?
      AND date = ?
      AND status = 'booked'
      AND (? < endTime AND ? > startTime)
");
$checkStmt->execute([$spaceID, $date, $start, $end]);

if ($checkStmt->rowCount() > 0) {
    echo "<script>
            alert('Booking clash detected! Please choose another time.');
            window.location.href = 'makeBooking.php';
          </script>";
    exit();
}

/* ===============================
   2. INSERT BOOKING (ONCE ONLY)
   =============================== */
$insertStmt = $conn->prepare("
    INSERT INTO booking
    (studentID, spaceID, startTime, endTime, status, date, qrBookingCode)
    VALUES
    (?, ?, ?, ?, 'booked', ?, ?)
");
$insertStmt->execute([$studentID, $spaceID, $start, $end, $date, $qrCode]);

/* ===============================
   3. REDIRECT
   =============================== */
header("Location: bookingList.php");
exit();
