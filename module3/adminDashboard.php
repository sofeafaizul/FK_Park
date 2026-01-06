<?php
require '../module1/session.php';
require '../module1/db_connection.php';

requireLogin();

if ($_SESSION['user_role'] != 'admin') {
    header("Location: ../module1/login.php");
    exit();
}

/* Booking statistics */
$total = $conn->query("SELECT COUNT(*) as t FROM booking")->fetch()['t'];
$booked = $conn->query("SELECT COUNT(*) as t FROM booking WHERE status='booked'")->fetch()['t'];
$completed = $conn->query("SELECT COUNT(*) as t FROM booking WHERE status='completed'")->fetch()['t'];
$cancelled = $conn->query("SELECT COUNT(*) as t FROM booking WHERE status='cancelled'")->fetch()['t'];

/* Parking usage by area */
$usage = $conn->query("
    SELECT pa.areaName, COUNT(b.bookingID) as total
    FROM parkingarea pa
    LEFT JOIN parkingspace ps ON pa.areaID = ps.areaID
    LEFT JOIN booking b ON ps.spaceID = b.spaceID
    GROUP BY pa.areaID
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Administrator Dashboard</title>

<style>
body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
}

/* ===== BLUE HEADER (SAME STYLE) ===== */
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
    max-width: 1200px;
    margin: 30px auto;
    padding: 20px;
}

h2 {
    margin-bottom: 20px;
}

/* ===== DASHBOARD GRID ===== */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

/* ===== STAT CARDS ===== */
.stat-card {
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    text-align: center;
}

.stat-card strong {
    font-size: 28px;
    display: block;
    margin-top: 10px;
}

/* ===== CHART CARDS ===== */
.chart-card {
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.chart-card h4 {
    text-align: center;
    margin-bottom: 15px;
}
</style>
</head>

<body>

<!-- 🔵 BLUE HEADER -->
<div class="top-header">
    <a href="../module1/dashboard.php">← Back to Dashboard</a>
</div>

<div class="container">

<h2>Administrator Dashboard</h2>

<!-- SUMMARY CARDS -->
<div class="dashboard-grid">
    <div class="stat-card">Total Bookings<br><strong><?= $total ?></strong></div>
    <div class="stat-card">Active Bookings<br><strong><?= $booked ?></strong></div>
    <div class="stat-card">Completed<br><strong><?= $completed ?></strong></div>
    <div class="stat-card">Cancelled<br><strong><?= $cancelled ?></strong></div>
</div>

<!-- CHARTS -->
<div class="dashboard-grid">
    <div class="chart-card">
        <h4>Booking Status Distribution</h4>
        <canvas id="statusChart"></canvas>
    </div>

    <div class="chart-card">
        <h4>Parking Usage by Area</h4>
        <canvas id="areaChart"></canvas>
    </div>
</div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
/* Pie Chart */
new Chart(document.getElementById('statusChart'), {
    type: 'pie',
    data: {
        labels: ['Booked', 'Completed', 'Cancelled'],
        datasets: [{
            data: [<?= $booked ?>, <?= $completed ?>, <?= $cancelled ?>],
            backgroundColor: ['#0d6efd','#198754','#dc3545']
        }]
    }
});

/* Bar Chart */
new Chart(document.getElementById('areaChart'), {
    type: 'bar',
    data: {
        labels: [
            <?php foreach ($usage as $u) {
                echo "'" . $u['areaName'] . "',";
            } ?>
        ],
        datasets: [{
            label: 'Total Bookings',
            data: [
                <?php foreach ($usage as $u) {
                    echo $u['total'] . ",";
                } ?>
            ],
            backgroundColor: '#0d6efd'
        }]
    }
});
</script>

</body>
</html>
