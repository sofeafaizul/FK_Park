<?php
require '../module1/session.php';
require '../module1/db_connection.php';

requireLogin();

if (!isset($_POST['bookingID'], $_POST['plateNo'])) {
    die("Invalid access");
}

$bookingID = $_POST['bookingID'];
$plateNo   = trim($_POST['plateNo']);
$studentID = $_SESSION['user_id'];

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
$plateCheck->execute([$plateNo, $studentID]);

if ($plateCheck->rowCount() == 0) {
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
$check->execute([$bookingID]);

if ($check->rowCount() > 0) {
    die("Parking already recorded");
}

/* ===============================
   3. INSERT PARKING RECORD
   =============================== */
$stmt = $conn->prepare("
    INSERT INTO parkingstatus (bookingID, date, timeIn)
    VALUES (?, ?, ?)
");
$stmt->execute([$bookingID, $date, $timeIn]);

/* ===============================
   4. UPDATE BOOKING STATUS
   =============================== */
$updateStmt = $conn->prepare("
    UPDATE booking
    SET status = 'completed'
    WHERE bookingID = ?
");
$updateStmt->execute([$bookingID]);

/* ===============================
   5. REDIRECT
   =============================== */
header("Location: bookingList.php");
exit();
