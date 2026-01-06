<?php
require '../module1/session.php';
require '../module1/db_connection.php';

requireLogin();

if ($_SESSION['user_role'] != 'admin') {
    header("Location: ../module1/dashboard.php");
    exit();
}

$error = "";

/* ADD PARKING AREA */
if (isset($_POST['add'])) {
    $name = $_POST['areaName'];
    $type = $_POST['type'];
    $status = $_POST['status'];
    $capacity = (int) $_POST['capacity'];

    if ($capacity > 10 || $capacity < 1) {
        $error = "❌ Capacity must be between 1 and 10 only.";
    } else {
        $stmt = $conn->prepare("INSERT INTO parkingarea
            (areaName, type, status, capacity)
            VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $type, $status, $capacity]);
    }
}

/* DELETE PARKING AREA */
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM parkingarea WHERE areaID=?");
    $stmt->execute([$_GET['delete']]);
}

/* GET DATA FOR EDIT */
$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM parkingarea WHERE areaID=?");
    $stmt->execute([$_GET['edit']]);
    $editData = $stmt->fetch();
}

/* UPDATE PARKING AREA */
if (isset($_POST['update'])) {
    $id = $_POST['areaID'];
    $name = $_POST['areaName'];
    $type = $_POST['type'];
    $status = $_POST['status'];
    $capacity = (int) $_POST['capacity'];

    if ($capacity > 10 || $capacity < 1) {
        $error = "❌ Capacity must be between 1 and 10 only.";
    } else {
        $stmt = $conn->prepare("UPDATE parkingarea SET
            areaName=?,
            type=?,
            status=?,
            capacity=?
            WHERE areaID=?");
        $stmt->execute([$name, $type, $status, $capacity, $id]);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Parking Area</title>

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
    max-width: 1100px;
    margin: 30px auto;
    padding: 20px;
}

/* ===== FORM & TABLE ===== */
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

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

th {
    background: #f1f1f1;
}

.action-links a {
    color: #0d6efd;
    text-decoration: none;
    font-weight: 600;
}

.action-links a:hover {
    text-decoration: underline;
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
    <h3>Manage Parking Area</h3>

    <!-- ERROR MESSAGE -->
    <?php if ($error) { ?>
        <p style="color:red; font-weight:bold;"><?= $error ?></p>
    <?php } ?>

    <!-- ADD / EDIT FORM -->
    <form method="POST">

        <?php if ($editData) { ?>
            <input type="hidden" name="areaID" value="<?= $editData['areaID']; ?>">
        <?php } ?>

        <label>Area Name</label>
        <input type="text" name="areaName" required
               value="<?= $editData['areaName'] ?? ''; ?>">

        <label>Type</label>
        <select name="type">
            <option value="covered" <?= ($editData && $editData['type']=='covered')?'selected':'' ?>>
                Covered
            </option>
            <option value="open" <?= ($editData && $editData['type']=='open')?'selected':'' ?>>
                Open
            </option>
        </select>

        <label>Status</label>
        <select name="status">
            <option value="active" <?= ($editData && $editData['status']=='active')?'selected':'' ?>>
                Active
            </option>
            <option value="inactive" <?= ($editData && $editData['status']=='inactive')?'selected':'' ?>>
                Inactive
            </option>
        </select>

        <label>Capacity (Max 10)</label>
        <input type="number" name="capacity" min="1" max="10" required
               value="<?= $editData['capacity'] ?? ''; ?>">

        <?php if ($editData) { ?>
            <button type="submit" name="update">Update Parking Area</button>
        <?php } else { ?>
            <button type="submit" name="add">Add Parking Area</button>
        <?php } ?>

    </form>
</div>

<!-- PARKING AREA TABLE -->
<div class="card">
<table>
<tr>
    <th>ID</th>
    <th>Area Name</th>
    <th>Type</th>
    <th>Status</th>
    <th>Capacity</th>
    <th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM parkingarea");
while ($row = $result->fetch()) {
    echo "<tr>
        <td>{$row['areaID']}</td>
        <td>{$row['areaName']}</td>
        <td>{$row['type']}</td>
        <td>{$row['status']}</td>
        <td>{$row['capacity']}</td>
        <td class='action-links'>
            <a href='manage_area.php?edit={$row['areaID']}'>Edit</a> |
            <a href='manage_area.php?delete={$row['areaID']}'
               onclick=\"return confirm('Delete this area?')\">
               Delete
            </a>
        </td>
    </tr>";
}
?>
</table>
</div>

</div>

</body>
</html>
