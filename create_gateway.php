<?php
$content = '<?php
/**
 * Appan Pharmacy Management System - Payment Gateway Handlers
 * Developed by Appan Technology Pvt. Ltd.
 */
if (!defined(\'ROOT\')) define(\'ROOT\', dirname(dirname(dirname(__FILE__))));
require_once ROOT.\'/config/app.php\';
requireStaff();

/**
 * Decrypt encrypted credential value
 */
function decryptCredential(string $value): string {
    if (!$value || !str_starts_with($value, \'ENC:\')) return $value;
    $blob = base64_decode(substr($value, 4));
    $iv   = substr($blob, 0, 12);
    $tag  = substr($blob, 12, 16);
    $enc  = substr($blob, 28);
    $dec  = openssl_decrypt($enc, \'aes-256-gcm\', SMTP_KEY, OPENSSL_RAW_DATA, $iv, $tag);
    return $dec !== false ? $dec : \'\';
}

/**
 * Get payment method configuration
 */
function getPaymentMethodConfig(string $methodId): ?array {
    $cfg = getSettings();
    $methods = json_decode($cfg[\'payment_methods\'] ?? \'[]\', true);
    if (!is_array($methods)) return null;
    foreach ($methods as $m) {
        if (($m[\'id\'] ?? \'\') === $methodId && !empty($m[\'enabled\'])) {
            if (isset($m[\'credentials\']) && is_array($m[\'credentials\'])) {
                foreach ($m[\'credentials\'] as $key => $value) {
                    $m[\'credentials\'][$key] = decryptCredential($value);
                }
            }
            return $m;
        }
    }
    return null;
}';
file_put_contents('d:/xampp/htdocs/appanpharmacy/public/admin/payment_gateways.php', $content);
echo "Part 1 done\n";
?>
