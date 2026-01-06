<?php
require '../module1/session.php';
require '../module1/db_connection.php';

requireLogin();

$spaceID = $_POST['spaceID'];
$date = $_POST['date'];
$startTime = $_POST['startTime'];
$endTime = $_POST['endTime'];

$stmt = $conn->prepare("
    SELECT spaceNo FROM parkingspace WHERE spaceID=?
");
$stmt->execute([$spaceID]);
$space = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Booking</title>

    <!-- PAGE-SPECIFIC CSS -->
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        /* BLUE HEADER */
        .topbar {
            background: #0d6efd;
            color: white;
            padding: 15px 25px;
            font-size: 18px;
            font-weight: bold;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 20px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin: 40px auto;
            max-width: 500px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .card h3 {
            margin-top: 0;
            color: #0d6efd;
            text-align: center;
        }

        p {
            margin: 10px 0;
            font-size: 15px;
        }

        /* BUTTONS & LINKS */
        button {
            background: #0d6efd;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            opacity: 0.9;
        }

        .cancel-link {
            margin-left: 15px;
            color: #dc3545;
            font-weight: 600;
            text-decoration: none;
        }

        .cancel-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<!-- BLUE HEADER BAR -->
<div class="topbar">
    
</div>

<div class="container">

    <div class="card">
        <h3>Confirm Booking</h3>

        <p><strong>Parking Space:</strong> <?= htmlspecialchars($space['spaceNo']) ?></p>
        <p><strong>Date:</strong> <?= htmlspecialchars($date) ?></p>
        <p><strong>Time:</strong> <?= htmlspecialchars($startTime) ?> - <?= htmlspecialchars($endTime) ?></p>

        <form method="POST" action="save_booking.php">
            <input type="hidden" name="spaceID" value="<?= htmlspecialchars($spaceID) ?>">
            <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">
            <input type="hidden" name="startTime" value="<?= htmlspecialchars($startTime) ?>">
            <input type="hidden" name="endTime" value="<?= htmlspecialchars($endTime) ?>">

            <button type="submit">Confirm & Checkout</button>
            <a href="makeBooking.php" class="cancel-link">Cancel</a>
        </form>
    </div>

</div>

<?php include 'footer.php'; ?>

</body>
</html>
