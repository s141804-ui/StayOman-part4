<?php
include "db.php";
?>
<html>
<head>
    <title>Search Stays</title>
</head>
<body>

<h2>Search for a Stay</h2>

<form method="post">
    Stay Name:
    <input type="text" name="search">
    <input type="submit" name="btnSearch" value="Search">
</form>

<br/>

<?php
if (isset($_POST['btnSearch'])) {
    $search = $_POST['search'];

    $sql = "SELECT * FROM stays WHERE stay_name LIKE '%$search%'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1'>";
        echo "<tr>
                <th>Stay Name</th>
                <th>Location</th>
                <th>Price</th>
              </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['stay_name']}</td>
                    <td>{$row['location']}</td>
                    <td>{$row['price']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "No results found.";
    }
}
?>

</body>
</html>