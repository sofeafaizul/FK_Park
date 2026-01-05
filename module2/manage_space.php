<?php
include 'db.php';
include 'phpqrcode/qrlib.php';

$error = "";
$success = "";

if (isset($_POST['add'])) {
    $areaID = $_POST['areaID'];
    $start = $_POST['startSpace'];
    $end = $_POST['endSpace'];

    // Get capacity
    $area = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT capacity FROM parkingarea WHERE areaID='$areaID'")
    );
    $capacity = $area['capacity'];

    // Count existing spaces
    $count = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT COUNT(*) AS total FROM parkingspace WHERE areaID='$areaID'")
    )['total'];

    // Extract prefix & number
    preg_match('/([A-Za-z]*)(\d+)/', $start, $s);
    preg_match('/([A-Za-z]*)(\d+)/', $end, $e);

    $prefix = $s[1];
    $startNum = (int) $s[2];
    $endNum = (int) $e[2];
    $toAdd = ($endNum - $startNum) + 1;

    if ($count + $toAdd > $capacity) {
        $error = "❌ Exceeds max capacity of $capacity spaces.";
    } else {
        for ($i = $startNum; $i <= $endNum; $i++) {
            $spaceNo = $prefix . $i;
            $qrData = "AREA:$areaID SPACE:$spaceNo";

            // QR filename
            $fileName = "QR_" . uniqid() . ".png";
            $filePath = "qr_codes/" . $fileName;

            // Generate QR image
            QRcode::png($qrData, $filePath, QR_ECLEVEL_L, 5);

            // Save to DB
            mysqli_query($conn, "INSERT INTO parkingspace
                (areaID, spaceNo, qrCode)
                VALUES ('$areaID','$spaceNo','$fileName')");
        }
        $success = "✅ Parking spaces & QR codes generated successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Parking Space</title>
    <link rel="stylesheet" href="stylem2.css">
</head>
<body>

<div class="header">
    <h2>Manage Parking Space</h2>
</div>

<div class="container">

<a class="back" href="index.php">← Back to Dashboard</a>

<?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
<?php if ($success) echo "<p style='color:green'>$success</p>"; ?>

<form method="POST">
    <label>Parking Area</label>
    <select name="areaID" required>
        <?php
        $areas = mysqli_query($conn, "SELECT * FROM parkingarea");
        while ($a = mysqli_fetch_assoc($areas)) {
            echo "<option value='{$a['areaID']}'>{$a['areaName']}</option>";
        }
        ?>
    </select>

    <label>Start Space (e.g. A1)</label>
    <input type="text" name="startSpace" required>

    <label>End Space (e.g. A10)</label>
    <input type="text" name="endSpace" required>

    <button type="submit" name="add">Generate Spaces & QR</button>
</form>

<table>
<tr>
    <th>ID</th>
    <th>Area</th>
    <th>Space No</th>
    <th>QR Code</th>
</tr>

<?php
$sql = "SELECT parkingspace.*, parkingarea.areaName
        FROM parkingspace
        JOIN parkingarea ON parkingspace.areaID = parkingarea.areaID";

$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>{$row['spaceID']}</td>
        <td>{$row['areaName']}</td>
        <td>{$row['spaceNo']}</td>
        <td>
            <img src='qr_codes/{$row['qrCode']}' width='80'>
        </td>
    </tr>";
}
?>
</table>

</div>
</body>
</html>
