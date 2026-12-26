<?php
/**
 * Appan Pharmacy Management System - Khalti Payment Callback
 * Developed by Appan Technology Pvt. Ltd.
 */
if (!defined('ROOT')) define('ROOT', dirname(dirname(dirname(__FILE__))));
require_once ROOT.'/config/app.php';
require_once ROOT.'/public/admin/payment_gateways.php';
requireStaff();

$pidx = get('pidx', '');
$status = get('status', '');
$transactionId = get('transaction_id', '');

$invoice = $_SESSION['last_invoice'] ?? null;
if (!$invoice) {
    setFlash('danger', 'No pending payment found.');
    header('Location: index.php?p=sales');
    exit;
}

$config = getPaymentMethodConfig('khalti');
if (!$config) {
    setFlash('danger', 'Khalti payment method not configured.');
    header('Location: index.php?p=sales');
    exit;
}

// Use pidx from query or session
$pidx = $pidx ?: ($_SESSION['khalti_pidx'] ?? '');

if ($status === 'Completed' && $pidx) {
    // Verify payment with Khalti
    $amount = $invoice['grand'] ?? 0;
    $verifyResult = verifyKhaltiPayment($config, $pidx, $amount);
    
    if ($verifyResult['success']) {
        // Payment verified - update sale
        $saleId = $invoice['sale_id'];
        $db->updateById('sales', $saleId, [
            'payment_method' => 'khalti',
            'khalti_tid' => $verifyResult['transaction_id'],
        ]);
        
        unset($_SESSION['khalti_pidx']);
        setFlash('success', 'Khalti payment verified successfully! Transaction ID: ' . $verifyResult['transaction_id']);
        header('Location: index.php?p=invoice');
        exit;
    } else {
        unset($_SESSION['khalti_pidx']);
        setFlash('danger', 'Khalti payment verification failed: ' . $verifyResult['message']);
        header('Location: index.php?p=sales');
        exit;
    }
} else {
    // Payment failed or cancelled
    unset($_SESSION['khalti_pidx']);
    setFlash('danger', 'Khalti payment was cancelled or failed.');
    header('Location: index.php?p=sales');
    exit;
}
