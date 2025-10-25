<?php
// Turn off extra output
ob_start();
header('Content-Type: application/json');

include 'db_connect.php';

// Collect POST data safely
$customer = $_POST['customer'] ?? '';
$vehicle  = $_POST['vehicle'] ?? '';
$service  = $_POST['service'] ?? '';
$mechanic = $_POST['mechanic'] ?? '';
$date     = $_POST['date'] ?? '';
$status   = 'Scheduled';

// Validate required fields
if(!$customer || !$vehicle || !$service || !$mechanic || !$date){
    echo json_encode(["status"=>"error","message"=>"All fields are required"]);
    exit;
}

// Prepare statement without email
$stmt = $conn->prepare("INSERT INTO service_appointments (customer, vehicle, service, mechanic, date, status) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $customer, $vehicle, $service, $mechanic, $date, $status);

// Execute and return JSON
if ($stmt->execute()) {
    echo json_encode(["status"=>"success"]);
} else {
    echo json_encode(["status"=>"error","message"=>$stmt->error]);
}

$stmt->close();
$conn->close();
ob_end_flush();
?>
