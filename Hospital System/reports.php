<?php
include("config/db.php");

if (isset($_POST['add'])) {
    $conn->query("INSERT INTO reports (patient_id, diagnosis, date)
    VALUES ('$_POST[patient_id]','$_POST[diagnosis]',NOW())");
}

$patients = $conn->query("SELECT * FROM patients");
?>

<h2>Reports</h2>

<form method="POST">
<select name="patient_id">
<?php while($p = $patients->fetch_assoc()) { ?>
<option value="<?php echo $p['id']; ?>"><?php echo $p['name']; ?></option>
<?php } ?>
</select>

<textarea name="diagnosis"></textarea>
<button name="add">Add</button>
</form>