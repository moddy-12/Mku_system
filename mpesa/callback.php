<?php
// M-Pesa Payment Callback Handler
// This endpoint receives payment notifications from Safaricom

include("../config/db.php");
include("config.php");

// Get the callback data
$callbackData = file_get_contents('php://input');

// Log the callback for debugging
file_put_contents('callback_log.txt', date('Y-m-d H:i:s') . " - Callback received: " . $callbackData . "\n", FILE_APPEND);

if($callbackData) {
    $data = json_decode($callbackData);

    if(isset($data->Body->stkCallback)) {
        $callback = $data->Body->stkCallback;

        $merchantRequestId = $callback->MerchantRequestID;
        $checkoutRequestId = $callback->CheckoutRequestID;
        $resultCode = $callback->ResultCode;
        $resultDesc = $callback->ResultDesc;

        // Find the payment record
        $payment = $conn->query("SELECT * FROM payments WHERE merchant_request_id='$merchantRequestId' AND checkout_request_id='$checkoutRequestId'");

        if($payment->num_rows > 0) {
            $paymentData = $payment->fetch_assoc();
            $student_id = $paymentData['student_id'];

            if($resultCode == 0) {
                // Payment successful
                $conn->query("UPDATE payments SET status='completed', result_code='$resultCode', result_desc='$resultDesc' WHERE merchant_request_id='$merchantRequestId'");

                // Update student fee status
                $conn->query("UPDATE students SET fee_status='paid' WHERE id='$student_id'");

                // Log success
                file_put_contents('callback_log.txt', date('Y-m-d H:i:s') . " - Payment successful for student ID: $student_id\n", FILE_APPEND);
            } else {
                // Payment failed
                $conn->query("UPDATE payments SET status='failed', result_code='$resultCode', result_desc='$resultDesc' WHERE merchant_request_id='$merchantRequestId'");

                // Log failure
                file_put_contents('callback_log.txt', date('Y-m-d H:i:s') . " - Payment failed for student ID: $student_id - $resultDesc\n", FILE_APPEND);
            }
        }
    }
}

// Always return success to M-Pesa
header('Content-Type: application/json');
echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
?>