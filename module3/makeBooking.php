<?php
require '../module1/session.php';
require '../module1/db_connection.php';
requireLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Make Parking Booking</title>

<style>
body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
}

.top-header {
    background: #0d6efd;
    padding: 14px 25px;
}

.top-header a {
    color: white;
    text-decoration: none;
    font-weight: 600;
}

.card {
    background: white;
    max-width: 500px;
    margin: 40px auto;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

h3 {
    text-align: center;
    color: #0d6efd;
}

label {
    margin-top: 12px;
    display: block;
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
    width: 100%;
    background: #0d6efd;
    color: white;
    border: none;
    padding: 10px;
    font-size: 16px;
    border-radius: 6px;
    cursor: pointer;
}
</style>
</head>

<body>

<div class="top-header">
    <a href="../module1/dashboard.php">← Back to Dashboard</a>
</div>

<div class="card">
<h3>Make Parking Booking</h3>

<form method="POST" action="confirmBooking.php" onsubmit="return validateBooking();">

<label>Parking Space</label>
<select name="spaceID" required>
<?php
$q = $conn->query("SELECT * FROM parkingspace");
while ($s = $q->fetch()) {
    echo "<option value='{$s['spaceID']}'>{$s['spaceNo']}</option>";
}
?>
</select>

<label>Date</label>
<input type="date" name="date" id="date"
       min="<?= date('Y-m-d') ?>" required>

<label>Start Time</label>
<input type="time" name="startTime" id="startTime" required>

<label>End Time</label>
<input type="time" name="endTime" id="endTime" required>

<button type="submit">Confirm Booking</button>
</form>
</div>

<script>
function validateBooking() {
    const date = document.getElementById('date').value;
    const start = document.getElementById('startTime').value;
    const end = document.getElementById('endTime').value;

    if (!date || !start || !end) return false;

    if (end <= start) {
        alert("End time must be later than start time.");
        return false;
    }

    const today = new Date().toISOString().split('T')[0];
    if (date === today) {
        const now = new Date().toTimeString().slice(0,5);
        if (start <= now) {
            alert("Start time must be later than current time.");
            return false;
        }
    }
    return true;
}
</script>

</body>
</html>
