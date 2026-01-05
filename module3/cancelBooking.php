<?php
require 'db_connection.php';

$id = $_GET['id'];

$conn->query("
    UPDATE booking
    SET status='cancelled'
    WHERE bookingID='$id'
");

header("Location: bookingList.php");
