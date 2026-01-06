<?php
require '../module1/session.php';
require '../module1/db_connection.php';

requireLogin();

$id = $_POST['bookingID'];
$date = $_POST['date'];
$start = $date . ' ' . $_POST['startTime'];
$end = $date . ' ' . $_POST['endTime'];

$stmt = $conn->prepare("
    UPDATE booking
    SET date=?, startTime=?, endTime=?
    WHERE bookingID=?
");
$stmt->execute([$date, $start, $end, $id]);

header("Location: bookingList.php");
