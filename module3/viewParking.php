<?php
require 'session.php';
require 'db_connection.php';
include 'header.php';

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
if ($type !== '') {
    $sql .= " AND pa.type = '$type'";
}
if ($search !== '') {
    $sql .= " AND pa.areaName LIKE '%$search%'";
}

$sql .= " GROUP BY pa.areaID";

$result = $conn->query($sql);
?>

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

<?php while ($row = $result->fetch_assoc()) {

    $total = $row['totalSpaces'];
    $used  = $row['bookedSpaces'];
    $available = $total - $used;
    $isFull = ($available <= 0);

    /* Availability filter */
    if ($status === 'available' && $isFull) continue;
    if ($status === 'full' && !$isFull) continue;

    $percentage = ($total > 0) ? ($available / $total) * 100 : 0;
?>

<div class="parking-card">
    <div class="parking-title"><?= $row['areaName'] ?></div>

    <span class="badge <?= $isFull ? 'badge-full' : 'badge-available' ?>">
        <?= $isFull ? 'Full' : 'Available' ?>
    </span>

    <span class="badge badge-<?= $row['type'] ?>">
        <?= ucfirst($row['type']) ?>
    </span>

    <p style="margin-top:10px;">
        🚗 <?= $available ?> / <?= $total ?> spaces available
    </p>

    <div class="progress">
        <div class="progress-bar" style="width:<?= $percentage ?>%"></div>
    </div>
</div>

<?php } ?>

</div>

<?php include 'footer.php'; ?>
