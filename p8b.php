<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "web";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql_create = "CREATE TABLE IF NOT EXISTS student1(
    usn VARCHAR(20),
    name VARCHAR(20),
    address VARCHAR(20)
)";
mysqli_query($conn, $sql_create);

$check = mysqli_query($conn, "SELECT COUNT(*) AS c FROM student1");
$rowc = mysqli_fetch_assoc($check);
if ($rowc["c"] == 0) {
    mysqli_query($conn, "INSERT INTO student1 VALUES ('4RA16CS002','name1','add1')");
    mysqli_query($conn, "INSERT INTO student1 VALUES ('4RA16CS001','name2','add2')");
    mysqli_query($conn, "INSERT INTO student1 VALUES ('4RA16CS005','name3','add3')");
}

$result = mysqli_query($conn, "SELECT * FROM student1");
$students = [];
while ($row = mysqli_fetch_assoc($result)) {
    $students[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Sort</title>
<style>
table, th, td{
    border: 1px solid black;
    border-collapse: collapse;
}
table{
    width: 50%;
    margin: 20px auto;
    background-color: lightblue;
}
th, td{
    padding: 8px;
    text-align: center;
}
h2{
    text-align: center;
}
</style>
</head>
<body>

<h2>BEFORE SORTING</h2>
<table>
<tr>
    <th>USN</th>
    <th>Name</th>
    <th>Address</th>
</tr>
<?php
if (count($students) == 0) {
    echo "<tr><td colspan='3'>Table is Empty</td></tr>";
} else {
    foreach ($students as $s) {
        echo "<tr>";
        echo "<td>".$s["usn"]."</td>";
        echo "<td>".$s["name"]."</td>";
        echo "<td>".$s["address"]."</td>";
        echo "</tr>";
    }
}
?>
</table>

<?php
$n = count($students);
for ($i = 0; $i < $n - 1; $i++) {
    $pos = $i;
    for ($j = $i + 1; $j < $n; $j++) {
        if ($students[$j]["usn"] < $students[$pos]["usn"]) {
            $pos = $j;
        }
    }
    if ($pos != $i) {
        $temp = $students[$i];
        $students[$i] = $students[$pos];
        $students[$pos] = $temp;
    }
}
?>

<h2>AFTER SORTING</h2>
<table>
<tr>
    <th>USN</th>
    <th>Name</th>
    <th>Address</th>
</tr>
<?php
if ($n == 0) {
    echo "<tr><td colspan='3'>Table is Empty</td></tr>";
} else {
    foreach ($students as $s) {
        echo "<tr>";
        echo "<td>".$s["usn"]."</td>";
        echo "<td>".$s["name"]."</td>";
        echo "<td>".$s["address"]."</td>";
        echo "</tr>";
    }
}
?>
</table>

</body>
</html>
<?php
mysqli_close($conn);
?>
