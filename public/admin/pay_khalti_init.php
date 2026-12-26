<?php
/**
 * Appan Pharmacy Management System - Khalti Payment Initiation
 * Developed by Appan Technology Pvt. Ltd.
 */
if (!defined('ROOT')) define('ROOT', dirname(dirname(dirname(__FILE__))));
require_once ROOT.'/config/app.php';
require_once ROOT.'/public/admin/payment_gateways.php';
requireStaff();
verifyCsrf();

// Get the pending sale from session
$invoice = $_SESSION['last_invoice'] ?? null;
if (!$invoice) {
    setFlash('danger', 'No pending payment found.');
    header('Location: index.php?p=sales');
    exit;
}

$amount = $invoice['grand'] ?? 0;
$orderId = 'INV-' . $invoice['sale_id'];
$returnUrl = siteUrl('index.php?p=pay_khalti_callback');

// Get customer info for Khalti
$customerName = 'Walk-in Customer';
$customerPhone = '';
$customerEmail = '';
if ($invoice['customer_id']) {
    $cust = $db->findOne('customers', fn($c) => $c['id'] === $invoice['customer_id']);
    if ($cust) {
        $customerName = $cust['name'] ?? 'Customer';
        $customerPhone = $cust['phone'] ?? '';
        $customerEmail = $cust['email'] ?? '';
    }
}

// Get Khalti config
$config = getPaymentMethodConfig('khalti');
if (!$config) {
    setFlash('danger', 'Khalti payment method not configured.');
    header('Location: index.php?p=sales');
    exit;
}

// Initiate Khalti payment
$result = initiateKhaltiPayment($config, $orderId, $amount, $returnUrl, $customerName, $customerPhone, $customerEmail);

if ($result['success']) {
    // Store pidx in session for verification
    $_SESSION['khalti_pidx'] = $result['pidx'];
    header('Location: ' . $result['payment_url']);
    exit;
} else {
    setFlash('danger', 'Khalti payment initiation failed: ' . $result['message']);
    header('Location: index.php?p=sales');
    exit;
}
