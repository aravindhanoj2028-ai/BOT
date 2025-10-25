<?php
header('Content-Type: application/json');
include 'db_connect.php';

// Get POST data
$customer = $_POST['customer'] ?? '';
$vehicle  = $_POST['vehicle'] ?? '';
$status   = $_POST['status'] ?? '';

if(!$customer || !$vehicle || !$status){
    echo json_encode(["status"=>"error","message"=>"All fields are required"]);
    exit;
}

// Prepare update statement
$stmt = $conn->prepare("UPDATE service_appointments SET status=? WHERE customer=? AND vehicle=?");
$stmt->bind_param("sss", $status, $customer, $vehicle);

if($stmt->execute()){
    echo json_encode(["status"=>"success"]);
} else {
    echo json_encode(["status"=>"error","message"=>$stmt->error]);
}

$stmt->close();
$conn->close();
?>
