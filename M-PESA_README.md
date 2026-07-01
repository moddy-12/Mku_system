# M-Pesa Integration Setup Guide

This guide will help you set up M-Pesa integration for the MKU System using Safaricom's Daraja API.

## Prerequisites

1. A Safaricom Developer Account
2. M-Pesa API credentials (Consumer Key, Consumer Secret, Passkey)
3. A publicly accessible server for callbacks
4. SSL certificate (required for production)

## Setup Steps

### 1. Database Setup

Run the SQL script to create the payments table:

```sql
-- Run the contents of mpesa_schema.sql in your MySQL database
```

This will:
- Create a `payments` table to store M-Pesa transactions
- Add `phone_number` and `fee_amount` columns to the `students` table

### 2. Configure API Credentials

Edit `mpesa/config.php` and replace the placeholder values:

```php
const CONSUMER_KEY = 'your_actual_consumer_key';
const CONSUMER_SECRET = 'your_actual_consumer_secret';
const SHORTCODE = 'your_paybill_number'; // Your M-Pesa PayBill/Till number
const PASSKEY = 'your_actual_passkey';
const CALLBACK_URL = 'https://yourdomain.com/mpesa/callback.php'; // Your callback URL
```

### 3. Daraja API Setup

1. **Create App**: Go to [Safaricom Developer Portal](https://developer.safaricom.co.ke/) and create a new app
2. **Get Credentials**: Note down your Consumer Key and Consumer Secret
3. **Generate Passkey**: Use the online tool to generate your passkey
4. **Configure URLs**:
   - **Callback URL**: `https://yourdomain.com/mpesa/callback.php`
   - **Validation URL**: `https://yourdomain.com/mpesa/validation.php` (optional)

### 4. Testing

1. **Sandbox Environment**: Use sandbox credentials for testing
2. **Test Phone Numbers**: Use the test phone numbers provided by Safaricom
3. **STK Push Simulation**: Test the payment flow

### 5. Production Deployment

1. **Switch to Live URLs**: Change `BASE_URL` to production endpoint
2. **Use Live Credentials**: Replace sandbox credentials with production ones
3. **SSL Certificate**: Ensure your callback URL uses HTTPS
4. **Security**: Implement proper validation and security measures

## File Structure

```
mpesa/
├── config.php          # API configuration and credentials
├── stk_push.php        # STK Push implementation
├── pay_fees.php        # Student payment interface
├── callback.php        # M-Pesa callback handler
└── validation.php      # Optional validation endpoint
```

## API Endpoints

- **Payment Initiation**: `mpesa/pay_fees.php`
- **Callback Handler**: `mpesa/callback.php`
- **Validation** (optional): `mpesa/validation.php`

## Features

- ✅ STK Push integration
- ✅ Automatic fee status updates
- ✅ Payment history tracking
- ✅ Callback processing
- ✅ Phone number validation
- ✅ Transaction logging

## Troubleshooting

### Common Issues

1. **Invalid Access Token**: Check your Consumer Key and Secret
2. **STK Push Fails**: Verify Shortcode and Passkey
3. **Callback Not Received**: Ensure callback URL is publicly accessible
4. **Payment Not Processed**: Check phone number format (254XXXXXXXXX)

### Logs

- Callback logs are stored in `mpesa/callback_log.txt`
- Check server logs for PHP errors
- Monitor M-Pesa API responses

## Security Considerations

1. **Validate Callbacks**: Always validate incoming callback data
2. **Secure Credentials**: Store API keys securely, not in code
3. **HTTPS Only**: Use HTTPS for all API communications
4. **Input Validation**: Validate all user inputs
5. **Rate Limiting**: Implement rate limiting for API calls

## Support

For issues with:
- **Daraja API**: Check Safaricom Developer documentation
- **Integration**: Review the callback logs and server logs
- **Database**: Ensure the schema is correctly applied

## Next Steps

1. Test thoroughly in sandbox environment
2. Implement additional security measures
3. Add payment notifications (SMS/Email)
4. Consider implementing C2B (Customer to Business) for other payment methods