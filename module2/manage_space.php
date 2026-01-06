<?php
require '../module1/session.php';
require '../module1/db_connection.php';
include 'phpqrcode/qrlib.php';

requireLogin();

if ($_SESSION['user_role'] != 'admin') {
    header("Location: ../module1/dashboard.php");
    exit();
}

$error = "";
$success = "";

if (isset($_POST['add'])) {
    $areaID = $_POST['areaID'];
    $start = $_POST['startSpace'];
    $end = $_POST['endSpace'];

    // Get capacity
    $stmt = $conn->prepare("SELECT capacity FROM parkingarea WHERE areaID=?");
    $stmt->execute([$areaID]);
    $area = $stmt->fetch();
    $capacity = $area['capacity'];

    // Count existing spaces
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM parkingspace WHERE areaID=?");
    $stmt->execute([$areaID]);
    $count = $stmt->fetch()['total'];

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
            $stmt = $conn->prepare("INSERT INTO parkingspace
                (areaID, spaceNo, qrCode)
                VALUES (?, ?, ?)");
            $stmt->execute([$areaID, $spaceNo, $fileName]);
        }
        $success = "✅ Parking spaces & QR codes generated successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Parking Space</title>

<style>
body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
}

/* ===== BLUE HEADER (CONSISTENT STYLE) ===== */
.top-header {
    background: #0d6efd;
    padding: 14px 25px;
}

.top-header a {
    color: #ffffff;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
}

.top-header a:hover {
    text-decoration: underline;
}

/* ===== PAGE LAYOUT ===== */
.container {
    max-width: 1100px;
    margin: 30px auto;
    padding: 20px;
}

/* ===== CARD ===== */
.card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    margin-bottom: 25px;
}

h3 {
    margin-top: 0;
    color: #0d6efd;
}

/* ===== FORM ===== */
label {
    display: block;
    margin-top: 12px;
    font-weight: 600;
}

input, select {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

button {
    margin-top: 20px;
    background: #0d6efd;
    color: white;
    border: none;
    padding: 10px 16px;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    opacity: 0.9;
}

/* ===== TABLE ===== */
table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

th {
    background: #f1f1f1;
}
</style>
</head>

<body>

<!-- 🔵 BLUE HEADER WITH BACK LINK -->
<div class="top-header">
    <a href="../module1/dashboard.php">← Back to Dashboard</a>
</div>

<div class="container">

<!-- FORM CARD -->
<div class="card">
    <h3>Manage Parking Space</h3>

    <?php if ($error) echo "<p style='color:red;font-weight:600'>$error</p>"; ?>
    <?php if ($success) echo "<p style='color:green;font-weight:600'>$success</p>"; ?>

    <form method="POST">
        <label>Parking Area</label>
        <select name="areaID" required>
            <?php
            $areas = $conn->query("SELECT * FROM parkingarea");
            while ($a = $areas->fetch()) {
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
</div>

<!-- TABLE CARD -->
<div class="card">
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

$result = $conn->query($sql);
while ($row = $result->fetch()) {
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

</div>

</body>
</html>
