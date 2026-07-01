<?php
// Send email notification function
// Uses PHP mail() - you can upgrade to PHPMailer or SendGrid later

function sendEmailNotification($recipient_email, $recipient_name, $subject, $message) {
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    $headers .= "From: noreply@mku-system.local" . "\r\n";

    $html_message = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #0d6efd; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
            .content { background: #f8f9fa; padding: 20px; border: 1px solid #dee2e6; }
            .footer { background: #f8f9fa; padding: 10px 20px; font-size: 12px; color: #666; text-align: center; border-top: 1px solid #dee2e6; }
            .button { display: inline-block; padding: 10px 20px; background: #0d6efd; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>Mount Kenya University - Student Portal</h2>
            </div>
            <div class='content'>
                <p>Dear $recipient_name,</p>
                <p>$message</p>
            </div>
            <div class='footer'>
                <p>&copy; 2026 Mount Kenya University. All rights reserved.</p>
                <p>This is an automated email. Please do not reply.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    return mail($recipient_email, $subject, $html_message, $headers);
}

/**
 * Send registration approval email
 */
function sendRegistrationApprovalEmail($student_email, $student_name) {
    $subject = "Registration Approved - MKU Student Portal";
    $message = "Your registration has been approved by the administration. 
    You can now log in to your student portal and proceed with course registration. 
    Please note that you must pay your registration fees before you can register for courses.";
    
    return sendEmailNotification($student_email, $student_name, $subject, $message);
}

/**
 * Send registration rejection email
 */
function sendRegistrationRejectionEmail($student_email, $student_name, $reason = "") {
    $rejection_reason = $reason ? "Reason: " . htmlspecialchars($reason) : "";
    $subject = "Registration Status - MKU Student Portal";
    $message = "Unfortunately, your registration has not been approved at this time. 
    $rejection_reason
    Please contact the admissions office for more information.";
    
    return sendEmailNotification($student_email, $student_name, $subject, $message);
}

/**
 * Send fee payment notification
 */
function sendPaymentNotification($student_email, $student_name, $amount) {
    $subject = "Payment Received - MKU Student Portal";
    $message = "Thank you for your payment of KES " . number_format($amount, 2) . ". 
    Your fee has been recorded in the system. You can now proceed with course registration.";
    
    return sendEmailNotification($student_email, $student_name, $subject, $message);
}

/**
 * Send admin notification for new registration
 */
function sendAdminNotification($admin_email, $student_name, $student_email) {
    $subject = "New Student Registration - MKU System";
    $message = "A new student has registered in the system.<br><br>
    <strong>Student Name:</strong> $student_name<br>
    <strong>Student Email:</strong> $student_email<br><br>
    Please review and approve/reject this registration in the admin panel.";
    
    return mail($admin_email, $subject, $message, "MIME-Version: 1.0\r\nContent-type: text/html; charset=UTF-8\r\n");
}
?>