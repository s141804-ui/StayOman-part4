<?php
include("db.php");

$name = $_POST['name'];
$location = $_POST['location'];
$price = $_POST['price'];
$contact = $_POST['contact'];

mysqli_query($conn,
"INSERT INTO stays (stay_name, location, price, contact_number)
 VALUES ('$name','$location','$price','$contact')");
?>

<!DOCTYPE html>
<html>
<body>

<h3>Stay Added Successfully</h3>

<a href="allStay.php">View All Stays</a>

</body>
</html>