<!DOCTYPE html>
<html>
<head>
    <title>FKPark Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
        }

        .header {
            background: #1e3a8a;
            color: white;
            padding: 15px;
            text-align: center;
        }

        .container {
            padding: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            margin: 15px 0;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .card h3 {
            margin-top: 0;
        }

        .card a {
            display: inline-block;
            padding: 8px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .card a:hover {
            background: #1d4ed8;
        }

        .footer {
            text-align: center;
            padding: 10px;
            color: #555;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>FKPark Administrator Dashboard</h2>
    <p>Manage Parking Areas and Spaces</p>
</div>

<div class="container">

    <div class="card">
        <h3>Manage Parking Areas</h3>
        <p>Create, update, activate or deactivate parking areas.</p>
        <a href="manage_area.php">Go</a>
    </div>

    <div class="card">
        <h3>Manage Parking Spaces</h3>
        <p>Create parking spaces and generate QR codes.</p>
        <a href="manage_space.php">Go</a>
    </div>

    <div class="card">
        <h3>Daily Parking Availability</h3>
        <p>View daily parking availability for users.</p>
        <a href="view_availability.php">Go</a>
    </div>

</div>

<div class="footer">
    FKPark System © 2025
</div>

</body>
</html>
