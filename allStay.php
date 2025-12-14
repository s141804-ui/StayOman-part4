<?php
include("db.php");

/* 1. Class */
class Stay {
    public $name;
    public $location;
    public $price;
    public $contact;

    function __construct($n, $l, $p, $c) {
        $this->name = $n;
        $this->location = $l;
        $this->price = $p;
        $this->contact = $c;
    }
}

/* 2. Array of Objects */
$stays = array();

$result = mysqli_query($conn, "SELECT * FROM stays");

while ($row = mysqli_fetch_assoc($result)) {
    $stays[] = new Stay(
        $row['stay_name'],
        $row['location'],
        $row['price'],
        $row['contact_number']
    );
}

/* 3. Function */
function displayStays($list) {
    echo "<table border='1'>";
    echo "<tr>
            <th>Name</th>
            <th>Location</th>
            <th>Price</th>
            <th>Contact</th>
          </tr>";

    foreach ($list as $s) {
        echo "<tr>";
        echo "<td>$s->name</td>";
        echo "<td>$s->location</td>";
        echo "<td>$s->price</td>";
        echo "<td>$s->contact</td>";
        echo "</tr>";
    }

    echo "</table>";
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>All Stays</h2>

<?php
displayStays($stays);
?>

</body>
</html>