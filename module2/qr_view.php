<?php
include 'db.php';

$code = $_GET['code'];

$sql = "SELECT parkingspace.*, parkingarea.areaName 
        FROM parkingspace 
        JOIN parkingarea ON parkingspace.areaID = parkingarea.areaID
        WHERE qrCode='$code'";

$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);
?>

<h2>Parking Space Info</h2>

<p><strong>Area:</strong> <?= $data['areaName']; ?></p>
<p><strong>Space No:</strong> <?= $data['spaceNo']; ?></p>
<p><strong>Status:</strong> Available</p>
