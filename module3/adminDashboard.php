<?php
require 'session.php';
require 'db_connection.php';
include 'header.php';

/* Booking statistics */
$total = $conn->query("SELECT COUNT(*) t FROM booking")->fetch_assoc()['t'];
$booked = $conn->query("SELECT COUNT(*) t FROM booking WHERE status='booked'")->fetch_assoc()['t'];
$completed = $conn->query("SELECT COUNT(*) t FROM booking WHERE status='completed'")->fetch_assoc()['t'];
$cancelled = $conn->query("SELECT COUNT(*) t FROM booking WHERE status='cancelled'")->fetch_assoc()['t'];

/* Parking usage by area */
$usage = $conn->query("
SELECT pa.areaName, COUNT(b.bookingID) total
FROM parkingarea pa
LEFT JOIN parkingspace ps ON pa.areaID = ps.areaID
LEFT JOIN booking b ON ps.spaceID = b.spaceID
GROUP BY pa.areaID
");
?>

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
        <h4>LOLOLOO Booking Status Distribution</h4>
        <canvas id="statusChart"></canvas>
    </div>

    <div class="chart-card">
        <h4>Parking Usage by Area</h4>
        <canvas id="areaChart"></canvas>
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
            <?php while($u = $usage->fetch_assoc()) {
                echo "'" . $u['areaName'] . "',";
            } ?>
        ],
        datasets: [{
            label: 'Total Bookings',
            data: [
                <?php
                $usage->data_seek(0);
                while($u = $usage->fetch_assoc()) {
                    echo $u['total'] . ",";
                } ?>
            ],
            backgroundColor: '#0d6efd'
        }]
    }
});
</script>

<?php include 'footer.php'; ?>
