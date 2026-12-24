<?php
$content = '
/**
 * Verify payment with Fonepay
 * Note: Requires official Fonepay merchant API documentation
 */
function verifyFonepayPayment(array $config, string $transactionId, float $amount): array {
    $merchantId = $config[\'credentials\'][\'merchant_id\'] ?? \'\';
    $appId = $config[\'credentials\'][\'app_id\'] ?? \'\';
    $appSecret = $config[\'credentials\'][\'app_secret\'] ?? \'\';
    $apiEndpoint = $config[\'credentials\'][\'api_endpoint\'] ?? \'https://api.fonepay.com\';
    $sandbox = $config[\'credentials\'][\'sandbox\'] ?? true;
    
    if (!$merchantId || !$appId || !$appSecret) {
        return [\'success\' => false, \'message\' => \'Fonepay credentials not configured\'];
    }
    
    return [\'success\' => false, \'message\' => \'Fonepay integration requires official merchant API. Please contact Fonepay for API access and documentation.\'];
}

/**
 * Initiate eSewa payment (redirect to eSewa)
 */
function initiateEsewaPayment(array $config, string $orderId, float $amount, string $returnUrl): string {
    $merchantId = $config[\'credentials\'][\'merchant_id\'] ?? \'\';
    $apiEndpoint = $config[\'credentials\'][\'api_endpoint\'] ?? \'https://uat.esewa.com.np\';
    $sandbox = $config[\'credentials\'][\'sandbox\'] ?? true;
    
    $formUrl = rtrim($apiEndpoint, \'/\') . \'/api/epay/main/v2/form\';
    
    $form = \'<form id="esewaForm" action="\' . e($formUrl) . \'" method="POST">\';
    $form .= \'<input type="hidden" name="amt" value="\' . number_format($amount, 2, \'.\', \'\') . \'">\';
    $form .= \'<input type="hidden" name="pdc" value="0">\';
    $form .= \'<input type="hidden" name="psc" value="0">\';
    $form .= \'<input type="hidden" name="txAmt" value="0">\';
    $form .= \'<input type="hidden" name="tAmt" value="\' . number_format($amount, 2, \'.\', \'\') . \'">\';
    $form .= \'<input type="hidden" name="pid" value="\' . e($merchantId . \'_\' . $orderId) . \'">\';
    $form .= \'<input type="hidden" name="scd" value="\' . e($merchantId) . \'">\';
    $form .= \'<input type="hidden" name="su" value="\' . e($returnUrl . \'?status=success\') . \'">\';
    $form .= \'<input type="hidden" name="fu" value="\' . e($returnUrl . \'?status=failed\') . \'">\';
    $form .= \'</form>\';
    $form .= \'<script>document.getElementById("esewaForm").submit();</script>\';
    
    return $form;
}

/**
 * Initiate Khalti payment (returns payment URL)
 */
function initiateKhaltiPayment(array $config, string $orderId, float $amount, string $returnUrl, string $customerName, string $customerPhone, string $customerEmail): array {
    $secretKey = $config[\'credentials\'][\'secret_key\'] ?? \'\';
    $apiEndpoint = $config[\'credentials\'][\'api_endpoint\'] ?? \'https://khalti.com/api/v2\';
    $sandbox = $config[\'credentials\'][\'sandbox\'] ?? true;
    
    if (!$secretKey) {
        return [\'success\' => false, \'message\' => \'Khalti secret key not configured\'];
    }
    
    $initiateUrl = rtrim($apiEndpoint, \'/\') . \'/payment/initiate/\';
    
    $data = json_encode([
        \'return_url\' => $returnUrl,
        \'website_url\' => $returnUrl,
        \'amount\' => (int)round($amount * 100),
        \'purchase_order_id\' => $orderId,
        \'purchase_order_name\' => \'Order \' . $orderId,
        \'customer_info\' => [
            \'name\' => $customerName,
            \'email\' => $customerEmail,
            \'phone\' => $customerPhone,
        ],
    ]);
    
    $ch = curl_init($initiateUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_HTTPHEADER => [
            \'Content-Type: application/json\',
            \'Authorization: Key \' . $secretKey,
        ],
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => !$sandbox,
    ]);
    
    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return [\'success\' => false, \'message\' => \'Khalti initiation failed: \' . $error];
    }
    
    $result = json_decode($response, true);
    if (!$result) {
        return [\'success\' => false, \'message\' => \'Invalid Khalti response\'];
    }
    
    if (isset($result[\'payment_url\'])) {
        return [\'success\' => true, \'payment_url\' => $result[\'payment_url\'], \'pidx\' => $result[\'pidx\'] ?? \'\'];
    }
    
    return [\'success\' => false, \'message\' => \'Khalti initiation failed: \' . ($result[\'detail\'] ?? \'Unknown error\')];
}';
file_put_contents('d:/xampp/htdocs/appanpharmacy/public/admin/payment_gateways.php', $content, FILE_APPEND);
echo "Part 4 done\n";
?>
