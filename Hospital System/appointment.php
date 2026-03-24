<?php
include("config/db.php");

if (isset($_POST['add'])) {
    $conn->query("INSERT INTO patients (name, age, gender, contact)
    VALUES ('$_POST[name]','$_POST[age]','$_POST[gender]','$_POST[contact]')");
}

$patients = $conn->query("SELECT * FROM patients");
?>

<h2>Patients</h2>

<form method="POST">
    <input name="name" placeholder="Name" required>
    <input name="age" placeholder="Age" required>
    <input name="gender" placeholder="Gender" required>
    <input name="contact" placeholder="Contact" required>
    <button name="add">Add</button>
</form>

<table border ="1">
<tr><th>Name</th><th>Age</th><th>Gender</th><th>Contact</th></tr>

<?php while($row = $patients->fetch_assoc()) { ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['age']; ?></td>
<td><?php echo $row['gender']; ?></td>
<td><?php echo $row['contact']; ?></td>
</tr>
<?php } ?>
</table>