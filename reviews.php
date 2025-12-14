<?php
include("db.php");

$result = mysqli_query($conn, "SELECT * FROM reviews");
?>

<!DOCTYPE html>
<html>
<body>

<h2>Customer Reviews</h2>

<table border="1">
<tr>
    <th>Reviewer Name</th>
    <th>Stay Name</th>
    <th>Rating</th>
    <th>Comment</th>
</tr>

<?php

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['reviewer_name']."</td>";
    echo "<td>".$row['stay_name']."</td>";
    echo "<td>".$row['rating']."</td>";
    echo "<td>".$row['comment']."</td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>