<?php
include("db.php");

$result = mysqli_query($conn, "SELECT * FROM blogs");
?>

<!DOCTYPE html>
<html>
<body>

<h2>Travel Blog</h2>

<table border="1">
<tr>
    <th>Title</th>
    <th>Season</th>
    <th>Content</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['title']."</td>";
    echo "<td>".$row['season']."</td>";
    echo "<td>".$row['content']."</td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>