<?php
session_start();
include("../config/db.php");
include("config.php");
include("stk_push.php");

// Check if student is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("Location: ../auth/login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Get student info
$student = $conn->query("SELECT * FROM students WHERE id='$student_id'")->fetch_assoc();

// Check if already paid
if($student['fee_status'] == 'paid'){
    echo "<script>alert('You have already paid your fees!'); window.location.href='../student/dashboard.php';</script>";
    exit();
}

$message = '';
$success = false;

if(isset($_POST['pay_fees'])){
    $phone_number = trim($_POST['phone_number']);
    $amount = $student['fee_amount'] ?? MpesaConfig::DEFAULT_FEE_AMOUNT;

    // Validate phone number (Kenyan format)
    if(!preg_match('/^(254|0)[17]\d{8}$/', $phone_number)){
        $message = "Please enter a valid Kenyan phone number (e.g., 0712345678 or 254712345678)";
    } else {
        // Format phone number to international format
        if(str_starts_with($phone_number, '0')){
            $phone_number = '254' . substr($phone_number, 1);
        }

        // Update student's phone number
        $conn->query("UPDATE students SET phone_number='$phone_number' WHERE id='$student_id'");

        // Initiate M-Pesa STK Push
        $stkResponse = initiateSTKPush($phone_number, $amount, 'MKU_FEES_' . $student_id);

        if($stkResponse['success']) {
            // Insert payment record
            $sql = "INSERT INTO payments (student_id, amount, phone_number, merchant_request_id, checkout_request_id, status)
                    VALUES ('$student_id', '$amount', '$phone_number', '{$stkResponse['merchant_request_id']}', '{$stkResponse['checkout_request_id']}', 'pending')";

            if($conn->query($sql)){
                $message = "Payment request sent! Please check your phone and enter your M-Pesa PIN to complete the payment.";
                $success = true;
            } else {
                $message = "Failed to record payment request. Please try again.";
            }
        } else {
            $message = "Failed to initiate payment: " . ($stkResponse['message'] ?? 'Unknown error');
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Fees - MKU System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 500px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 3px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 3px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .message { margin-top: 15px; padding: 10px; border-radius: 3px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .fee-info { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Pay School Fees</h2>

        <div class="fee-info">
            <h3>Fee Details</h3>
            <p><strong>Student:</strong> <?php echo htmlspecialchars($student['name']); ?></p>
            <p><strong>Amount:</strong> KES <?php echo number_format($student['fee_amount'] ?? MpesaConfig::DEFAULT_FEE_AMOUNT, 2); ?></p>
        </div>

        <?php if($message): ?>
            <div class="message <?php echo $success ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if(!$success): ?>
            <form method="POST">
                <div class="form-group">
                    <label for="phone_number">M-Pesa Phone Number:</label>
                    <input type="text" id="phone_number" name="phone_number"
                           placeholder="0712345678 or 254712345678"
                           value="<?php echo htmlspecialchars($student['phone_number'] ?? ''); ?>" required>
                    <small>Enter the phone number linked to your M-Pesa account</small>
                </div>

                <button type="submit" name="pay_fees">Pay Fees via M-Pesa</button>
            </form>
        <?php else: ?>
            <a href="../student/dashboard.php"><button>Return to Dashboard</button></a>
        <?php endif; ?>
    </div>
</body>
</html>