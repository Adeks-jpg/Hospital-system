<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
}
?>

<?php include("includes/header.php"); ?>
<?php include("includes/sidebar.php"); ?>

<div class="main">
    <h1>Dashboard</h1>

    <?php
    $patients = $conn->query("SELECT COUNT(*) as total FROM patients")->fetch_assoc()['total'];
    $appointments = $conn->query("SELECT COUNT(*) as total FROM appointments")->fetch_assoc()['total'];
    $reports = $conn->query("SELECT COUNT(*) as total FROM reports")->fetch_assoc()['total'];
    ?>

    <div class="cards">
        <div class="card">Patients: <?php echo $patients; ?></div>
        <div class="card">Appointments: <?php echo $appointments; ?></div>
        <div class="card">Reports: <?php echo $reports; ?></div>
    </div>
</div>

</body>
</html>