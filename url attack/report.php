<?php
session_start();

$connection = new mysqli("localhost", "root", "", "url attack");


if (!isset($_SESSION['role'])) {
    die("Access Denied");
}

if ($_SESSION['role'] !== 'admin') {
    die("Admins Only");
}

$sql = "SELECT username, role FROM users WHERE role = 'admin'";
$result = $connection->query($sql);
?>

<h2>Admin Reports</h2>

<?php
while ($row = $result->fetch_assoc()) {
    echo $row['username'] . " - " . $row['role'] . "<br>";
}
?>
