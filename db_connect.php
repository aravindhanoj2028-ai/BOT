<?php
$host = "localhost";
$user = "root";
$pass = "y3*Uucu-q1en
";
$dbname = "maruti_service";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
