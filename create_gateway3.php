<?php
$content = '
/**
 * Verify payment with Khalti
 * Documentation: https://docs.khalti.com/
 */
function verifyKhaltiPayment(array $config, string $pidx, float $amount): array {
    $secretKey = $config[\'credentials\'][\'secret_key\'] ?? \'\';
    $apiEndpoint = $config[\'credentials\'][\'api_endpoint\'] ?? \'https://khalti.com/api/v2\';
    $sandbox = $config[\'credentials\'][\'sandbox\'] ?? true;
    
    if (!$secretKey) {
        return [\'success\' => false, \'message\' => \'Khalti secret key not configured\'];
    }
    
    $verifyUrl = rtrim($apiEndpoint, \'/\') . \'/payment/verify/\';
    
    $data = json_encode([
        \'pidx\' => $pidx,
        \'amount\' => (int)round($amount * 100),
    ]);
    
    $ch = curl_init($verifyUrl);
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
        return [\'success\' => false, \'message\' => \'Khalti verification failed: \' . $error];
    }
    
    $result = json_decode($response, true);
    if (!$result) {
        return [\'success\' => false, \'message\' => \'Invalid Khalti response\'];
    }
    
    $state = $result[\'state\'] ?? \'\';
    if ($state === \'Completed\') {
        return [
            \'success\' => true,
            \'message\' => \'Payment verified successfully\',
            \'transaction_id\' => $result[\'transaction_id\'] ?? $pidx,
            \'verified_amount\' => ($result[\'amount\'] ?? 0) / 100,
        ];
    }
    
    return [\'success\' => false, \'message\' => \'Khalti payment not completed: \' . $state];
}';
file_put_contents('d:/xampp/htdocs/appanpharmacy/public/admin/payment_gateways.php', $content, FILE_APPEND);
echo "Part 3 done\n";
?>
