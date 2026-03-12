
<?php
include("../db.php");

if(isset($_POST['save'])){

$student_name = $_POST['student_name'];
$class = $_POST['class'];
$fingerprint_id = $_POST['fingerprint_id'];

$sql = "INSERT INTO students(student_name,class,fingerprint_id)
VALUES('$student_name','$class','$fingerprint_id')";

$conn->query($sql);

echo "Student Added Successfully";
}
?>
<form method="POST">

<input type="text" name="fingerprint_id" placeholder="Scan Fingerprint ID">

<button type="submit" name="scan">Scan</button>

</form>