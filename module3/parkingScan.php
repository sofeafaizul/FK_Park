<?php
require '../module1/session.php';
require '../module1/db_connection.php';

requireLogin();

if (!isset($_GET['bookingID'])) {
    die("Invalid QR Code");
}

$bookingID = $_GET['bookingID'];

/* Redirect to parking page instead of inserting directly */
header("Location: parkingPage.php?bookingID=" . $bookingID);
exit();
