<?php
include 'db_connect.php';

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT password FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($hashed_password);
$stmt->fetch();

if ($hashed_password && password_verify($password, $hashed_password)) {
    echo "success";
} else {
    echo "invalid";
}
$stmt->close();
$conn->close();
?>
