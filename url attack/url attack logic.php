<?php
session_start();

$connection = new mysqli("localhost", "root", "", "url attack");

$username = $_POST['username'];
$id = $_POST['id'] ;

$sql = "SELECT role FROM users 
        WHERE username = '$username' 
        AND id = $id";

$result = $connection->query($sql);

if ($result && $result->num_rows === 1) {
    $row = $result->fetch_assoc();

   
    $_SESSION['role'] = $row['role'];

    header("Location: report.php");
    exit;
} else {
    echo "Login Failed";
}
?>
