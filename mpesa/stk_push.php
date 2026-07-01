<?php
/**
 * Initiate M-Pesa STK Push
 */
function initiateSTKPush($phoneNumber, $amount, $accountReference = null) {
    $accessToken = getAccessToken();

    if(!$accessToken) {
        return ['success' => false, 'message' => 'Failed to get access token'];
    }

    $passwordData = generatePassword();
    $timestamp = $passwordData['timestamp'];
    $password = $passwordData['password'];

    $url = MpesaConfig::BASE_URL . MpesaConfig::STK_PUSH_URL;

    $curl_post_data = array(
        'BusinessShortCode' => MpesaConfig::SHORTCODE,
        'Password' => $password,
        'Timestamp' => $timestamp,
        'TransactionType' => MpesaConfig::TRANSACTION_TYPE,
        'Amount' => $amount,
        'PartyA' => $phoneNumber,
        'PartyB' => MpesaConfig::SHORTCODE,
        'PhoneNumber' => $phoneNumber,
        'CallBackURL' => MpesaConfig::CALLBACK_URL,
        'AccountReference' => $accountReference ?: MpesaConfig::ACCOUNT_REFERENCE,
        'TransactionDesc' => 'School Fees Payment'
    );

    $data_string = json_encode($curl_post_data);

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Authorization: Bearer ' . $accessToken
    ));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data_string);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

    $curl_response = curl_exec($curl);
    $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if($http_code == 200) {
        $response = json_decode($curl_response);

        if(isset($response->ResponseCode) && $response->ResponseCode == '0') {
            return [
                'success' => true,
                'merchant_request_id' => $response->MerchantRequestID,
                'checkout_request_id' => $response->CheckoutRequestID,
                'response_code' => $response->ResponseCode,
                'response_description' => $response->ResponseDescription,
                'customer_message' => $response->CustomerMessage
            ];
        } else {
            return [
                'success' => false,
                'message' => $response->ResponseDescription ?? 'STK Push failed',
                'response_code' => $response->ResponseCode ?? null
            ];
        }
    }

    return ['success' => false, 'message' => 'HTTP request failed with code: ' . $http_code];
}

/**
 * Query STK Push payment status
 */
function querySTKPush($checkoutRequestId) {
    $accessToken = getAccessToken();

    if(!$accessToken) {
        return ['success' => false, 'message' => 'Failed to get access token'];
    }

    $passwordData = generatePassword();
    $timestamp = $passwordData['timestamp'];
    $password = $passwordData['password'];

    $url = MpesaConfig::BASE_URL . MpesaConfig::STK_QUERY_URL;

    $curl_post_data = array(
        'BusinessShortCode' => MpesaConfig::SHORTCODE,
        'Password' => $password,
        'Timestamp' => $timestamp,
        'CheckoutRequestID' => $checkoutRequestId
    );

    $data_string = json_encode($curl_post_data);

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Authorization: Bearer ' . $accessToken
    ));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data_string);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

    $curl_response = curl_exec($curl);
    $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if($http_code == 200) {
        $response = json_decode($curl_response);

        return [
            'success' => true,
            'response' => $response
        ];
    }

    return ['success' => false, 'message' => 'Query failed with HTTP code: ' . $http_code];
}
?>