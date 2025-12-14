<?php
include "db.php";


if (isset($_POST['delete'])) {
    $name = $_POST['name'];

    if ($name != "") {
        $sql = "DELETE FROM stays WHERE stay_name = '$name'";
        $result = mysqli_query($conn, $sql);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Stay</title>
</head>
<body>

<h2>Delete Stay by Name</h2>

<form method="post">
    Stay Name:
    <input type="text" name="name">
    <br/><br/>
    <input type="submit" name="delete" value="Delete Stay">
</form>


</body>
</html>