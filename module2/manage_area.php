<?php
include 'db.php';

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
        mysqli_query($conn, "INSERT INTO parkingarea
            (areaName, type, status, capacity)
            VALUES ('$name','$type','$status','$capacity')");
    }
}

/* DELETE PARKING AREA */
if (isset($_GET['delete'])) {
    mysqli_query($conn, "DELETE FROM parkingarea WHERE areaID=".$_GET['delete']);
}

/* GET DATA FOR EDIT */
$editData = null;
if (isset($_GET['edit'])) {
    $result = mysqli_query($conn, "SELECT * FROM parkingarea WHERE areaID=".$_GET['edit']);
    $editData = mysqli_fetch_assoc($result);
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
        mysqli_query($conn, "UPDATE parkingarea SET
            areaName='$name',
            type='$type',
            status='$status',
            capacity='$capacity'
            WHERE areaID=$id");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Parking Area</title>
    <link rel="stylesheet" href="stylem2.css">
</head>
<body>

<div class="header">
    <h2>Manage Parking Area</h2>
</div>

<div class="container">

<a class="back" href="index.php">← Back to Dashboard</a>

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
        <option value="covered" <?= (isset($editData) && $editData['type']=='covered') ? 'selected' : ''; ?>>
            Covered
        </option>
        <option value="open" <?= (isset($editData) && $editData['type']=='open') ? 'selected' : ''; ?>>
            Open
        </option>
    </select>

    <label>Status</label>
    <select name="status">
        <option value="active" <?= (isset($editData) && $editData['status']=='active') ? 'selected' : ''; ?>>
            Active
        </option>
        <option value="inactive" <?= (isset($editData) && $editData['status']=='inactive') ? 'selected' : ''; ?>>
            Inactive
        </option>
    </select>

    <label>Capacity (Max 10)</label>
    <input type="number"
           name="capacity"
           min="1"
           max="10"
           required
           value="<?= $editData['capacity'] ?? ''; ?>">

    <?php if ($editData) { ?>
        <button type="submit" name="update">Update Parking Area</button>
    <?php } else { ?>
        <button type="submit" name="add">Add Parking Area</button>
    <?php } ?>

</form>

<!-- PARKING AREA TABLE -->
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
$result = mysqli_query($conn, "SELECT * FROM parkingarea");
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>{$row['areaID']}</td>
        <td>{$row['areaName']}</td>
        <td>{$row['type']}</td>
        <td>{$row['status']}</td>
        <td>{$row['capacity']}</td>
        <td>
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
</body>
</html>
