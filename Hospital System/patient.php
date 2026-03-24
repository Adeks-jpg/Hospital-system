<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
}

$patients = $conn->query("SELECT COUNT(*) as total FROM patients")->fetch_assoc()['total'];
$appointments = $conn->query("SELECT COUNT(*) as total FROM appointments")->fetch_assoc()['total'];
$reports = $conn->query("SELECT COUNT(*) as total FROM reports")->fetch_assoc()['total'];
?>

<link rel="stylesheet" href="assets/style.css">

<h1>Dashboard</h1>

<div class="cards">
    <div class="card">Patients: <?php echo $patients; ?></div>
    <div class="card">Appointments: <?php echo $appointments; ?></div>
    <div class="card">Reports: <?php echo $reports; ?></div>
</div>

<a href="patients.php">Patients</a> |
<a href="appointments.php">Appointments</a> |
<a href="reports.php">Reports</a> |
<a href="logout.php">Logout</a>