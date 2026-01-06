<?php
require '../module1/session.php';
require '../module1/db_connection.php';

requireLogin();

$id = $_GET['id'];

$stmt = $conn->prepare("
    UPDATE booking
    SET status='cancelled'
    WHERE bookingID=?
");
$stmt->execute([$id]);

header("Location: bookingList.php");
