<?php
session_start();

/* Simulated login */
if (!isset($_SESSION['studentID'])) {
    $_SESSION['studentID'] = 23056; // valid student
}
?>
