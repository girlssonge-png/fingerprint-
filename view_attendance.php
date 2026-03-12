
<?php
include '../db.php';

$sql = "SELECT student_name, date, time
FROM attendance";
$result = $conn->query($sql);

if($result && $result->num_rows > 0){

while($row = $result->fetch_assoc()){

echo $row['student_name']." - ".$row['date']." - ".$row['time']."<br>";

}

}else{

echo "No attendance records found";

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance Records</title>
</head>
<body>

<h2>Attendance Records</h2>

<table border="1">
<tr>
<th>student_name</th>
<th>Date</th>
<th>Time In</th>
<th>Time Out</th>
</tr>

<?php
while($row = $result->fetch_assoc()){
echo "<tr>
<td>".$row['student_name']."</td>
<td>".$row['date']."</td>
<td>".$row['time_in']."</td>
<td>".$row['time_out']."</td>
</tr>";
}
?>

</table>

</body>
</html>
