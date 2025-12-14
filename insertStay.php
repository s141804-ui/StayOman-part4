<?php
include "db.php";

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $location = $_POST['location'];
    $price = $_POST['price'];
    $contact_number=$_POST['contact_number'];

    $sql = "INSERT INTO stays (stay_name, location, price, contact_number)
            VALUES ('$name', '$location', '$price','$contact_number')";

    mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Stay</title>
</head>
<body>

<h2>Add New Stay</h2>

<form method="post">
    Stay Name: <input type="text" name="name"><br/><br/>
    Location: <input type="text" name="location"><br/><br/>
    Price: <input type="text" name="price"><br/><br/>
    contact number: <input type="text" name="contact_number"></br></br>
    <input type="submit" name="add" value="Add Stay">
</form>

</body>
</html>