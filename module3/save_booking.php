<?php
require 'session.php';
require 'db_connection.php';

$studentID = $_SESSION['studentID'];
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
$check = $conn->query("
    SELECT *
    FROM booking
    WHERE spaceID = '$spaceID'
      AND date = '$date'
      AND status = 'booked'
      AND ('$start' < endTime AND '$end' > startTime)
");

if ($check->num_rows > 0) {
    echo "<script>
            alert('Booking clash detected! Please choose another time.');
            window.location.href = 'makeBooking.php';
          </script>";
    exit();
}

/* ===============================
   2. INSERT BOOKING (ONCE ONLY)
   =============================== */
$conn->query("
    INSERT INTO booking
    (studentID, spaceID, startTime, endTime, status, date, qrBookingCode)
    VALUES
    ('$studentID', '$spaceID', '$start', '$end', 'booked', '$date', '$qrCode')
");

/* ===============================
   3. REDIRECT
   =============================== */
header("Location: bookingList.php");
exit();
