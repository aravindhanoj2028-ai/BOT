<?php
header('Content-Type: application/json');
include 'db_connect.php';

// Get POST data
$customer = $_POST['customer'] ?? '';
$vehicle  = $_POST['vehicle'] ?? '';

if(!$customer || !$vehicle){
    echo json_encode(["status"=>"error","message"=>"All fields are required"]);
    exit;
}

// Prepare delete statement
$stmt = $conn->prepare("DELETE FROM service_appointments WHERE customer=? AND vehicle=?");
$stmt->bind_param("ss", $customer, $vehicle);

if($stmt->execute()){
    echo json_encode(["status"=>"success"]);
} else {
    echo json_encode(["status"=>"error","message"=>$stmt->error]);
}

$stmt->close();
$conn->close();
?>
