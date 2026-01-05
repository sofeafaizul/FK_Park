<?php
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daily Parking Availability</title>
    <link rel="stylesheet" href="stylem2.css">
</head>
<body>

<div class="header">
    <h2>Daily Parking Availability</h2>
</div>

<div class="container">

<a class="back" href="index.php">← Back to Dashboard</a>

<table>
    <tr>
        <th>No</th>
        <th>Parking Area</th>
        <th>Type</th>
        <th>Status</th>
        <th>Total Spaces</th>
    </tr>

<?php
$no = 1;
$areas = mysqli_query($conn, "SELECT * FROM parkingarea");

while ($a = mysqli_fetch_assoc($areas)) {

    // Count parking spaces for each area
    $count = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM parkingspace WHERE areaID={$a['areaID']}"
    );
    $total = mysqli_fetch_assoc($count)['total'];
?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $a['areaName']; ?></td>
    <td><?= ucfirst($a['type']); ?></td>
    <td>
        <?php if ($a['status'] == 'active') { ?>
            <span class="status-badge status-active">✔ Active</span>
        <?php } else { ?>
            <span class="status-badge status-inactive">✖ Inactive</span>
        <?php } ?>
    </td>
    <td><?= $total; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>
