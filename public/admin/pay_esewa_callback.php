<?php
/**
 * Appan Pharmacy Management System - eSewa Payment Callback
 * Developed by Appan Technology Pvt. Ltd.
 */
if (!defined('ROOT')) define('ROOT', dirname(dirname(dirname(__FILE__))));
require_once ROOT.'/config/app.php';
require_once ROOT.'/public/admin/payment_gateways.php';
requireStaff();

$status = get('status', '');
$transactionId = get('oid', ''); // eSewa returns oid as transaction ID
$refId = get('refId', ''); // eSewa reference ID
$amt = get('amt', '');

$invoice = $_SESSION['last_invoice'] ?? null;
if (!$invoice) {
    setFlash('danger', 'No pending payment found.');
    header('Location: index.php?p=sales');
    exit;
}

$config = getPaymentMethodConfig('esewa');
if (!$config) {
    setFlash('danger', 'eSewa payment method not configured.');
    header('Location: index.php?p=sales');
    exit;
}

if ($status === 'success' && $transactionId) {
    // Verify payment with eSewa
    $amount = $invoice['grand'] ?? 0;
    $verifyResult = verifyEsewaPayment($config, $transactionId, $amount);
    
    if ($verifyResult['success']) {
        // Payment verified - finalize the sale
        // The sale was already finalized when added to cart, we just need to update payment reference
        $saleId = $invoice['sale_id'];
        $db->updateById('sales', $saleId, [
            'payment_method' => 'esewa',
            'esewa_tid' => $transactionId,
        ]);
        
        setFlash('success', 'eSewa payment verified successfully! Transaction ID: ' . $transactionId);
        header('Location: index.php?p=invoice');
        exit;
    } else {
        setFlash('danger', 'eSewa payment verification failed: ' . $verifyResult['message']);
        header('Location: index.php?p=sales');
        exit;
    }
} else {
    // Payment failed or cancelled
    setFlash('danger', 'eSewa payment was cancelled or failed.');
    header('Location: index.php?p=sales');
    exit;
}
