<?php
/**
 * Appan Pharmacy Management System - Payment Gateway Handlers
 * Developed by Appan Technology Pvt. Ltd.
 */
if (!defined('ROOT')) define('ROOT', dirname(dirname(dirname(__FILE__))));
require_once ROOT.'/config/app.php';
requireStaff();

/**
 * Decrypt encrypted credential value
 */
function decryptCredential(string $value): string {
    if (!$value || !str_starts_with($value, 'ENC:')) return $value;
    $blob = base64_decode(substr($value, 4));
    $iv   = substr($blob, 0, 12);
    $tag  = substr($blob, 12, 16);
    $enc  = substr($blob, 28);
    $dec  = openssl_decrypt($enc, 'aes-256-gcm', SMTP_KEY, OPENSSL_RAW_DATA, $iv, $tag);
    return $dec !== false ? $dec : '';
}

/**
 * Get payment method configuration
 */
function getPaymentMethodConfig(string $methodId): ?array {
    $cfg = getSettings();
    $methods = json_decode($cfg['payment_methods'] ?? '[]', true);
    if (!is_array($methods)) return null;
    foreach ($methods as $m) {
        if (($m['id'] ?? '') === $methodId && !empty($m['enabled'])) {
            if (isset($m['credentials']) && is_array($m['credentials'])) {
                foreach ($m['credentials'] as $key => $value) {
                    $m['credentials'][$key] = decryptCredential($value);
                }
            }
            return $m;
        }
    }
    return null;
}
/**
 * Verify payment with eSewa
 * Documentation: https://developer.esewa.com.np/
 */
function verifyEsewaPayment(array $config, string $transactionId, float $amount): array {
    $merchantId = $config['credentials']['merchant_id'] ?? '';
    $secretKey  = $config['credentials']['secret_key'] ?? '';
    $apiEndpoint = $config['credentials']['api_endpoint'] ?? 'https://uat.esewa.com.np';
    $sandbox = $config['credentials']['sandbox'] ?? true;
    
    if (!$merchantId || !$secretKey) {
        return ['success' => false, 'message' => 'eSewa credentials not configured'];
    }
    
    $verifyUrl = rtrim($apiEndpoint, '/') . '/api/epay/transaction/status/';
    
    $data = [
        'amt' => number_format($amount, 2, '.', ''),
        'rid' => $transactionId,
        'pid' => $merchantId . '_' . $transactionId,
        'scd' => $merchantId,
    ];
    
    $ch = curl_init($verifyUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($data),
        CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => !$sandbox,
    ]);
    
    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return ['success' => false, 'message' => 'eSewa verification failed: ' . $error];
    }
    
    $xml = @simplexml_load_string($response);
    if ($xml === false) {
        return ['success' => false, 'message' => 'Invalid eSewa response'];
    }
    
    $status = (string)($xml->status ?? '');
    if ($status === 'Success') {
        return ['success' => true, 'message' => 'Payment verified successfully', 'transaction_id' => $transactionId, 'verified_amount' => $amount];
    }
    
    return ['success' => false, 'message' => 'eSewa payment verification failed: ' . $status];
}
/**
 * Verify payment with Khalti
 * Documentation: https://docs.khalti.com/
 */
function verifyKhaltiPayment(array $config, string $pidx, float $amount): array {
    $secretKey = $config['credentials']['secret_key'] ?? '';
    $apiEndpoint = $config['credentials']['api_endpoint'] ?? 'https://khalti.com/api/v2';
    $sandbox = $config['credentials']['sandbox'] ?? true;
    
    if (!$secretKey) {
        return ['success' => false, 'message' => 'Khalti secret key not configured'];
    }
    
    $verifyUrl = rtrim($apiEndpoint, '/') . '/payment/verify/';
    
    $data = json_encode([
        'pidx' => $pidx,
        'amount' => (int)round($amount * 100),
    ]);
    
    $ch = curl_init($verifyUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Key ' . $secretKey,
        ],
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => !$sandbox,
    ]);
    
    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return ['success' => false, 'message' => 'Khalti verification failed: ' . $error];
    }
    
    $result = json_decode($response, true);
    if (!$result) {
        return ['success' => false, 'message' => 'Invalid Khalti response'];
    }
    
    $state = $result['state'] ?? '';
    if ($state === 'Completed') {
        return [
            'success' => true,
            'message' => 'Payment verified successfully',
            'transaction_id' => $result['transaction_id'] ?? $pidx,
            'verified_amount' => ($result['amount'] ?? 0) / 100,
        ];
    }
    
    return ['success' => false, 'message' => 'Khalti payment not completed: ' . $state];
}
/**
 * Verify payment with Fonepay
 * Note: Requires official Fonepay merchant API documentation
 */
function verifyFonepayPayment(array $config, string $transactionId, float $amount): array {
    $merchantId = $config['credentials']['merchant_id'] ?? '';
    $appId = $config['credentials']['app_id'] ?? '';
    $appSecret = $config['credentials']['app_secret'] ?? '';
    $apiEndpoint = $config['credentials']['api_endpoint'] ?? 'https://api.fonepay.com';
    $sandbox = $config['credentials']['sandbox'] ?? true;
    
    if (!$merchantId || !$appId || !$appSecret) {
        return ['success' => false, 'message' => 'Fonepay credentials not configured'];
    }
    
    return ['success' => false, 'message' => 'Fonepay integration requires official merchant API. Please contact Fonepay for API access and documentation.'];
}

/**
 * Initiate eSewa payment (redirect to eSewa)
 */
function initiateEsewaPayment(array $config, string $orderId, float $amount, string $returnUrl): string {
    $merchantId = $config['credentials']['merchant_id'] ?? '';
    $apiEndpoint = $config['credentials']['api_endpoint'] ?? 'https://uat.esewa.com.np';
    $sandbox = $config['credentials']['sandbox'] ?? true;
    
    $formUrl = rtrim($apiEndpoint, '/') . '/api/epay/main/v2/form';
    
    $form = '<form id="esewaForm" action="' . e($formUrl) . '" method="POST">';
    $form .= '<input type="hidden" name="amt" value="' . number_format($amount, 2, '.', '') . '">';
    $form .= '<input type="hidden" name="pdc" value="0">';
    $form .= '<input type="hidden" name="psc" value="0">';
    $form .= '<input type="hidden" name="txAmt" value="0">';
    $form .= '<input type="hidden" name="tAmt" value="' . number_format($amount, 2, '.', '') . '">';
    $form .= '<input type="hidden" name="pid" value="' . e($merchantId . '_' . $orderId) . '">';
    $form .= '<input type="hidden" name="scd" value="' . e($merchantId) . '">';
    $form .= '<input type="hidden" name="su" value="' . e($returnUrl . '?status=success') . '">';
    $form .= '<input type="hidden" name="fu" value="' . e($returnUrl . '?status=failed') . '">';
    $form .= '</form>';
    $form .= '<script>document.getElementById("esewaForm").submit();</script>';
    
    return $form;
}

/**
 * Initiate Khalti payment (returns payment URL)
 */
function initiateKhaltiPayment(array $config, string $orderId, float $amount, string $returnUrl, string $customerName, string $customerPhone, string $customerEmail): array {
    $secretKey = $config['credentials']['secret_key'] ?? '';
    $apiEndpoint = $config['credentials']['api_endpoint'] ?? 'https://khalti.com/api/v2';
    $sandbox = $config['credentials']['sandbox'] ?? true;
    
    if (!$secretKey) {
        return ['success' => false, 'message' => 'Khalti secret key not configured'];
    }
    
    $initiateUrl = rtrim($apiEndpoint, '/') . '/payment/initiate/';
    
    $data = json_encode([
        'return_url' => $returnUrl,
        'website_url' => $returnUrl,
        'amount' => (int)round($amount * 100),
        'purchase_order_id' => $orderId,
        'purchase_order_name' => 'Order ' . $orderId,
        'customer_info' => [
            'name' => $customerName,
            'email' => $customerEmail,
            'phone' => $customerPhone,
        ],
    ]);
    
    $ch = curl_init($initiateUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Key ' . $secretKey,
        ],
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => !$sandbox,
    ]);
    
    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return ['success' => false, 'message' => 'Khalti initiation failed: ' . $error];
    }
    
    $result = json_decode($response, true);
    if (!$result) {
        return ['success' => false, 'message' => 'Invalid Khalti response'];
    }
    
    if (isset($result['payment_url'])) {
        return ['success' => true, 'payment_url' => $result['payment_url'], 'pidx' => $result['pidx'] ?? ''];
    }
    
    return ['success' => false, 'message' => 'Khalti initiation failed: ' . ($result['detail'] ?? 'Unknown error')];
}
