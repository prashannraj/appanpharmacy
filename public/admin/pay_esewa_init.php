<?php
/**
 * Appan Pharmacy Management System - eSewa Payment Initiation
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
$returnUrl = siteUrl('index.php?p=pay_esewa_callback');

// Get eSewa config
$config = getPaymentMethodConfig('esewa');
if (!$config) {
    setFlash('danger', 'eSewa payment method not configured.');
    header('Location: index.php?p=sales');
    exit;
}

// Initiate eSewa payment
echo initiateEsewaPayment($config, $orderId, $amount, $returnUrl);
