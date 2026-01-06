<?php
require '../module1/session.php';
require '../module1/db_connection.php';

requireLogin();

/* Filters */
$type   = $_GET['type']   ?? '';
$status = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

$sql = "
SELECT
    pa.areaID,
    pa.areaName,
    pa.type,
    COUNT(DISTINCT ps.spaceID) AS totalSpaces,
    COUNT(DISTINCT b.bookingID) AS bookedSpaces
FROM parkingarea pa
LEFT JOIN parkingspace ps
    ON pa.areaID = ps.areaID
LEFT JOIN booking b
    ON ps.spaceID = b.spaceID
    AND b.status = 'booked'
WHERE pa.status = 'active'
";

/* Apply filters */
$params = [];
if ($type !== '') {
    $sql .= " AND pa.type = ?";
    $params[] = $type;
}
if ($search !== '') {
    $sql .= " AND pa.areaName LIKE ?";
    $params[] = '%' . $search . '%';
}

$sql .= " GROUP BY pa.areaID";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$result = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Parking Spaces</title>

<style>
/* ===== Base ===== */
body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
}

/* ===== BLUE HEADER ===== */
.top-header {
    background: #0d6efd;
    padding: 14px 25px;
}

.back-link {
    color: #ffffff;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
}

.back-link:hover {
    text-decoration: underline;
}

/* ===== Page Layout ===== */
.container {
    max-width: 1100px;
    margin: 30px auto;
    padding: 20px;
}

h2 {
    margin-bottom: 20px;
}

/* ===== Filter Section ===== */
.filter-box {
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    margin-bottom: 30px;
}

.filter-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr) auto;
    gap: 15px;
}

label {
    font-weight: 600;
    margin-bottom: 5px;
    display: block;
}

select, input {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

button {
    background: #0d6efd;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    opacity: 0.9;
}

/* ===== Parking Cards ===== */
.parking-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
}

.parking-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 18px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.parking-title {
    font-weight: 700;
    font-size: 16px;
    margin-bottom: 6px;
}

/* ===== Badges ===== */
.badge {
    display: inline-block;
    font-size: 12px;
    padding: 4px 10px;
    border-radius: 12px;
    margin-right: 6px;
    color: white;
}

.badge-available {
    background: #198754;
}

.badge-full {
    background: #dc3545;
}

.badge-covered {
    background: #6c757d;
}

.badge-open {
    background: #0dcaf0;
}

/* ===== Progress Bar ===== */
.progress {
    background: #e9ecef;
    border-radius: 8px;
    height: 8px;
    margin-top: 10px;
}

.progress-bar {
    background: #0d6efd;
    height: 100%;
    border-radius: 8px;
}
</style>
</head>

<body>

<!-- 🔵 BLUE HEADER WITH BACK LINK -->
<div class="top-header">
    <a href="../module1/dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

<div class="container">

<h2>View Parking Spaces</h2>

<!-- FILTER SECTION -->
<div class="filter-box">
    <form method="GET" class="filter-grid">

        <div>
            <label>Parking Type</label>
            <select name="type">
                <option value="">All Types</option>
                <option value="covered" <?= ($type=='covered')?'selected':'' ?>>Covered</option>
                <option value="open" <?= ($type=='open')?'selected':'' ?>>Open</option>
            </select>
        </div>

        <div>
            <label>Availability</label>
            <select name="status">
                <option value="">All</option>
                <option value="available" <?= ($status=='available')?'selected':'' ?>>Available</option>
                <option value="full" <?= ($status=='full')?'selected':'' ?>>Full</option>
            </select>
        </div>

        <div>
            <label>Search Area</label>
            <input type="text" name="search" placeholder="Search by name..."
                   value="<?= htmlspecialchars($search) ?>">
        </div>

        <div style="align-self:end;">
            <button type="submit">Apply Filter</button>
        </div>

    </form>
</div>

<!-- PARKING CARDS -->
<div class="parking-grid">

<?php foreach ($result as $row):

    $total = $row['totalSpaces'];
    $used  = $row['bookedSpaces'];
    $available = $total - $used;
    $isFull = ($available <= 0);

    if ($status === 'available' && $isFull) continue;
    if ($status === 'full' && !$isFull) continue;

    $percentage = ($total > 0) ? ($available / $total) * 100 : 0;
?>

<div class="parking-card">
    <div class="parking-title"><?= htmlspecialchars($row['areaName']) ?></div>

    <span class="badge <?= $isFull ? 'badge-full' : 'badge-available' ?>">
        <?= $isFull ? 'Full' : 'Available' ?>
    </span>

    <span class="badge badge-<?= htmlspecialchars($row['type']) ?>">
        <?= ucfirst($row['type']) ?>
    </span>

    <p style="margin-top:10px;">
        🚗 <?= $available ?> / <?= $total ?> spaces available
    </p>

    <div class="progress">
        <div class="progress-bar" style="width:<?= $percentage ?>%"></div>
    </div>
</div>

<?php endforeach; ?>

</div>

</div>

</body>
</html>
