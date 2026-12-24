<?php
/**
 * Appan Pharmacy Management System - Fonepay Payment Callback
 * Developed by Appan Technology Pvt. Ltd.
 * Note: Requires official Fonepay merchant API documentation
 */
if (!defined('ROOT')) define('ROOT', dirname(dirname(dirname(__FILE__))));
require_once ROOT.'/config/app.php';
require_once ROOT.'/public/admin/payment_gateways.php';
requireStaff();

$invoice = $_SESSION['last_invoice'] ?? null;
if (!$invoice) {
    setFlash('danger', 'No pending payment found.');
    header('Location: index.php?p=sales');
    exit;
}

$config = getPaymentMethodConfig('fonepay');
if (!$config) {
    setFlash('danger', 'Fonepay payment method not configured.');
    header('Location: index.php?p=sales');
    exit;
}

setFlash('danger', 'Fonepay integration requires official merchant API. Please contact Fonepay for API access and documentation.');
header('Location: index.php?p=sales');
exit;
