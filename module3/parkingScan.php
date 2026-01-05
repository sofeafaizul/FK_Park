<?php
require 'session.php';
require 'db_connection.php';

if (!isset($_GET['bookingID'])) {
    die("Invalid QR Code");
}

$bookingID = $_GET['bookingID'];

/* Redirect to parking page instead of inserting directly */
header("Location: parkingPage.php?bookingID=" . $bookingID);
exit();
