<?php
require 'db_connection.php';

$id = $_POST['bookingID'];
$date = $_POST['date'];
$start = $date . ' ' . $_POST['startTime'];
$end = $date . ' ' . $_POST['endTime'];

$conn->query("
    UPDATE booking
    SET date='$date', startTime='$start', endTime='$end'
    WHERE bookingID='$id'
");

header("Location: bookingList.php");
