<?php
require '../module1/session.php';
require '../module1/db_connection.php';

requireLogin();

if ($_SESSION['user_role'] != 'admin') {
    header("Location: ../module1/dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Daily Parking Availability</title>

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
}

h3 {
    margin-top: 0;
    color: #0d6efd;
}

/* ===== TABLE ===== */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

th {
    background: #f1f1f1;
}

/* ===== STATUS BADGES ===== */
.status-badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    color: white;
}

.status-active {
    background: #198754;
}

.status-inactive {
    background: #dc3545;
}
</style>
</head>

<body>

<!-- 🔵 BLUE HEADER WITH BACK LINK -->
<div class="top-header">
    <a href="../module1/dashboard.php">← Back to Dashboard</a>
</div>

<div class="container">

<div class="card">
    <h3>Daily Parking Availability</h3>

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
        $areas = $conn->query("SELECT * FROM parkingarea");

        while ($a = $areas->fetch()) {

            // Count parking spaces for each area
            $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM parkingspace WHERE areaID=?");
            $stmt->execute([$a['areaID']]);
            $total = $stmt->fetch()['total'];
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($a['areaName']); ?></td>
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

</div>

</body>
</html>
