<?php
// Detect current page
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FKPark | Parking Booking</title>
    <link rel="stylesheet" href="stylesM2.css">
</head>
<body>

<div class="top-nav">
    <div class="nav-left">
        <span class="app-logo">🅿️ FKPark</span>

        <a href="adminDashboard.php"
           class="nav-link <?= ($currentPage == 'adminDashboard.php') ? 'active' : '' ?>">
           Dashboard
        </a>

        <a href="viewParking.php"
        class="nav-link <?= ($currentPage == 'viewParking.php') ? 'active' : '' ?>">
        View Parking Spaces
        </a>


        <a href="makeBooking.php"
           class="nav-link <?= ($currentPage == 'makeBooking.php') ? 'active' : '' ?>">
           Make Booking
        </a>

        <a href="bookingList.php"
           class="nav-link <?= ($currentPage == 'bookingList.php') ? 'active' : '' ?>">
           My Bookings
        </a>

        
    </div>

    <div class="nav-right">
        <span class="user-name">Sarah Zul Azri</span>
    </div>
</div>

<div class="container">
