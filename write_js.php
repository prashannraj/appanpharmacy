<?php
$js = '// Payment Methods Configuration
const PAYMENT_METHOD_DEFINITIONS = [
  {id: \'cash\', name: \'Cash\', type: \'manual\', icon: \'💵\', description: \'Physical cash payment\', credentials: {}},
  {id: \'bank_transfer\', name: \'Bank Transfer\', type: \'manual\', icon: \'🏦\', description: \'Direct bank transfer / NEFT / RTGS\', credentials: {account_name: \'\', account_number: \'\', bank_name: \'\', branch: \'\', ifsc: \'\'}},
  {id: \'bank_cheque\', name: \'Bank Cheque\', type: \'manual\', icon: \'📝\', description: \'Bank cheque payment\', credentials: {}},
  {id: \'card_pos\', name: \'Card / POS\', type: \'manual\', icon: \'💳\', description: \'Card swipe / POS terminal\', credentials: {terminal_id: \'\', merchant_id: \'\'}},
  {id: \'credit\', name: \'Credit / Pay Later\', type: \'manual\', icon: \'📋\', description: \'Customer credit / pay later\', credentials: {credit_limit: \'\', terms: \'\'}},
  {id: \'fonepay\', name: \'Fonepay QR\', type: \'gateway\', icon: \'📱\', description: \'Fonepay QR payment gateway\', credentials: {merchant_id: \'\', app_id: \'\', app_secret: \'\', api_endpoint: \'https://api.fonepay.com\', sandbox: true}},
  {id: \'esewa\', name: \'eSewa\', type: \'gateway\', icon: \'💰\', description: \'eSewa digital wallet\', credentials: {merchant_id: \'\', secret_key: \'\', api_endpoint: \'https://uat.esewa.com.np\', sandbox: true}},
  {id: \'khalti\', name: \'Khalti by IME\', type: \'gateway\', icon: \'🔵\', description: \'Khalti payment gateway (by IME)\', credentials: {public_key: \'\', secret_key: \'\', api_endpoint: \'https://khalti.com/api/v2\', sandbox: true}},
];';
file_put_contents('d:/xampp/htdocs/appanpharmacy/public/admin/payment_methods.js', $js);
echo "Part 1 done\n";
