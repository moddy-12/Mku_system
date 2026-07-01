<?php
// M-Pesa Daraja API Configuration
// Replace these with your actual Daraja API credentials

class MpesaConfig {
    // Daraja API credentials
    const CONSUMER_KEY = 'your_consumer_key_here';
    const CONSUMER_SECRET = 'your_consumer_secret_here';

    // API endpoints
    const BASE_URL = 'https://sandbox.safaricom.co.ke'; // Change to live URL for production
    const STK_PUSH_URL = '/mpesa/stkpush/v1/processrequest';
    const STK_QUERY_URL = '/mpesa/stkpushquery/v1/query';
    const C2B_REGISTER_URL = '/mpesa/c2b/v1/register';
    const C2B_SIMULATE_URL = '/mpesa/c2b/v1/simulate';

    // Business details
    const SHORTCODE = '174379'; // Your M-Pesa shortcode
    const PASSKEY = 'your_passkey_here'; // Your M-Pesa passkey
    const CALLBACK_URL = 'https://yourdomain.com/mpesa/callback.php'; // Your callback URL

    // Fee amount (can be customized per student)
    const DEFAULT_FEE_AMOUNT = 50000.00;

    // Transaction type
    const TRANSACTION_TYPE = 'CustomerPayBillOnline';

    // Account reference
    const ACCOUNT_REFERENCE = 'MKU_FEES';
}

/**
 * Get M-Pesa access token
 */
function getAccessToken() {
    $url = MpesaConfig::BASE_URL . '/oauth/v1/generate?grant_type=client_credentials';

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array('Authorization: Basic ' . base64_encode(MpesaConfig::CONSUMER_KEY . ':' . MpesaConfig::CONSUMER_SECRET)));
    curl_setopt($curl, CURLOPT_HEADER, false);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

    $curl_response = curl_exec($curl);
    $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if ($http_code == 200) {
        $response = json_decode($curl_response);
        return $response->access_token;
    }

    return false;
}

/**
 * Generate password for STK push
 */
function generatePassword() {
    $timestamp = date('YmdHis');
    $password = base64_encode(MpesaConfig::SHORTCODE . MpesaConfig::PASSKEY . $timestamp);
    return array('password' => $password, 'timestamp' => $timestamp);
}
?>