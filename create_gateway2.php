<?php
$content = '
/**
 * Verify payment with eSewa
 * Documentation: https://developer.esewa.com.np/
 */
function verifyEsewaPayment(array $config, string $transactionId, float $amount): array {
    $merchantId = $config[\'credentials\'][\'merchant_id\'] ?? \'\';
    $secretKey  = $config[\'credentials\'][\'secret_key\'] ?? \'\';
    $apiEndpoint = $config[\'credentials\'][\'api_endpoint\'] ?? \'https://uat.esewa.com.np\';
    $sandbox = $config[\'credentials\'][\'sandbox\'] ?? true;
    
    if (!$merchantId || !$secretKey) {
        return [\'success\' => false, \'message\' => \'eSewa credentials not configured\'];
    }
    
    $verifyUrl = rtrim($apiEndpoint, \'/\') . \'/api/epay/transaction/status/\';
    
    $data = [
        \'amt\' => number_format($amount, 2, \'.\', \'\'),
        \'rid\' => $transactionId,
        \'pid\' => $merchantId . \'_\' . $transactionId,
        \'scd\' => $merchantId,
    ];
    
    $ch = curl_init($verifyUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($data),
        CURLOPT_HTTPHEADER => [\'Content-Type: application/x-www-form-urlencoded\'],
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => !$sandbox,
    ]);
    
    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return [\'success\' => false, \'message\' => \'eSewa verification failed: \' . $error];
    }
    
    $xml = @simplexml_load_string($response);
    if ($xml === false) {
        return [\'success\' => false, \'message\' => \'Invalid eSewa response\'];
    }
    
    $status = (string)($xml->status ?? \'\');
    if ($status === \'Success\') {
        return [\'success\' => true, \'message\' => \'Payment verified successfully\', \'transaction_id\' => $transactionId, \'verified_amount\' => $amount];
    }
    
    return [\'success\' => false, \'message\' => \'eSewa payment verification failed: \' . $status];
}';
file_put_contents('d:/xampp/htdocs/appanpharmacy/public/admin/payment_gateways.php', $content, FILE_APPEND);
echo "Part 2a done\n";
?>
