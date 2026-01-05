<?php
require 'session.php';
require 'db_connection.php';

if (!isset($_POST['bookingID'], $_POST['plateNo'])) {
    die("Invalid access");
}

$bookingID = $_POST['bookingID'];
$plateNo   = trim($_POST['plateNo']);
$studentID = $_SESSION['studentID'];

$date   = date("Y-m-d");
$timeIn = date("H:i:s");

/* ===============================
   1. VALIDATE PLATE NUMBER
   =============================== */
$plateCheck = $conn->prepare("
    SELECT *
    FROM vehicle
    WHERE plateNo = ?
      AND studentID = ?
      AND grantStatus = 'approved'
");
$plateCheck->bind_param("si", $plateNo, $studentID);
$plateCheck->execute();

if ($plateCheck->get_result()->num_rows == 0) {
    echo "<script>
            alert('Invalid car plate number. This vehicle is not registered under your account.');
            window.history.back();
          </script>";
    exit();
}

/* ===============================
   2. PREVENT DUPLICATE PARKING
   =============================== */
$check = $conn->prepare("
    SELECT *
    FROM parkingstatus
    WHERE bookingID = ?
      AND timeOut IS NULL
");
$check->bind_param("i", $bookingID);
$check->execute();

if ($check->get_result()->num_rows > 0) {
    die("Parking already recorded");
}

/* ===============================
   3. INSERT PARKING RECORD
   =============================== */
$stmt = $conn->prepare("
    INSERT INTO parkingstatus (bookingID, date, timeIn)
    VALUES (?, ?, ?)
");
$stmt->bind_param("iss", $bookingID, $date, $timeIn);
$stmt->execute();

/* ===============================
   4. UPDATE BOOKING STATUS
   =============================== */
$conn->query("
    UPDATE booking
    SET status = 'completed'
    WHERE bookingID = $bookingID
");

/* ===============================
   5. REDIRECT
   =============================== */
header("Location: bookingList.php");
exit();
