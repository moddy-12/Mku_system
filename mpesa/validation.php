<?php
// M-Pesa Validation Endpoint (Optional)
// This endpoint validates C2B transactions before processing

include("../config/db.php");

// Get the validation data
$validationData = file_get_contents('php://input');
$data = json_decode($validationData);

// Log validation request
file_put_contents('validation_log.txt', date('Y-m-d H:i:s') . " - Validation request: " . $validationData . "\n", FILE_APPEND);

// For C2B validation, you can perform additional checks here
// For example, check if the amount is valid, if the account exists, etc.

if(isset($data->TransAmount) && isset($data->BillRefNumber)) {
    $amount = $data->TransAmount;
    $account = $data->BillRefNumber;

    // Perform validation logic here
    // For example, check if the account exists and amount is valid

    // If validation passes
    $response = array(
        'ResultCode' => 0,
        'ResultDesc' => 'Accepted'
    );
} else {
    // If validation fails
    $response = array(
        'ResultCode' => 1,
        'ResultDesc' => 'Rejected'
    );
}

// Return validation response
header('Content-Type: application/json');
echo json_encode($response);
?>