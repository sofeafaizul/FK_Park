<?php
require '../module1/session.php';
require '../module1/db_connection.php';

requireLogin();

if ($_SESSION['user_role'] != 'admin') {
    header("Location: ../module1/dashboard.php");
    exit();
}

$code = $_GET['code'];

$sql = "SELECT parkingspace.*, parkingarea.areaName 
        FROM parkingspace 
        JOIN parkingarea ON parkingspace.areaID = parkingarea.areaID
        WHERE qrCode=?";

$stmt = $conn->prepare($sql);
$stmt->execute([$code]);
$data = $stmt->fetch();
?>

<h2>Parking Space Info</h2>

<p><strong>Area:</strong> <?= $data['areaName']; ?></p>
<p><strong>Space No:</strong> <?= $data['spaceNo']; ?></p>
<p><strong>Status:</strong> Available</p>
