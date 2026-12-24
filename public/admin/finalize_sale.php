<?php
/**
 * Appan Pharmacy Management System - Finalize Sale
 * Applies Nepal VAT classification for registered stores.
 * Developed by Appan Technology Pvt. Ltd.
 */
if (!defined('ROOT')) define('ROOT', dirname(dirname(dirname(__FILE__))));
require_once ROOT.'/config/app.php';
requireStaff();
verifyCsrf();

if (empty($_SESSION['cart'])) {
    setFlash('danger', 'Cart is empty.');
    header('Location: index.php?p=sales'); exit;
}

$cart  = $_SESSION['cart'];
$today = date('Y-m-d');

// Validate stock and expiry
foreach ($cart as $item) {
    $b = $db->findOne('batches', fn($b) => (int)$b['id'] === (int)$item['batch_id']);
    if (!$b) { setFlash('danger', $item['name'] . ' batch not found.'); header('Location: index.php?p=sales'); exit; }
    if (($b['expiry_date'] ?? '') < $today) { setFlash('danger', $item['name'] . ' is expired.'); header('Location: index.php?p=sales'); exit; }
    if (($b['quantity'] ?? 0) < $item['qty']) { setFlash('danger', 'Insufficient stock for ' . $item['name']); header('Location: index.php?p=sales'); exit; }
}

// Preserve MRP based customer total. VAT is a component of MRP for registered stores.
$inclTotal = 0; foreach ($cart as $ci) $inclTotal += (float)$ci['price'];
$inclTotal = round($inclTotal, 2);

// Discount
$discAmt = (float)post('discount_amt', 0);
$discId  = postInt('discount_id') ?: null;
// Also handle custom percentage discount
$discPct = (float)post('discount_pct', 0);
$discPct = max(0, min(100, $discPct));
if ($discPct > 0 && !$discId) $discAmt = round($inclTotal * ($discPct / 100), 2);
$discAmt = max(0, min($discAmt, $inclTotal));
$discPct = $inclTotal > 0 ? round(($discAmt / $inclTotal) * 100, 2) : 0;
$grand = max(0, round($inclTotal - $discAmt, 2));
$medicineMap=[]; foreach($db->table('medicines') as $medRow) $medicineMap[$medRow['id']]=$medRow;
$taxBreakdown=saleVatBreakdown($cart,$medicineMap,vatRegistered(getSettings()),$discAmt);
$sub=$taxBreakdown['subtotal']; $vatAmt=$taxBreakdown['vat']; $cart=$taxBreakdown['lines'];

$custId    = $_SESSION['cart_cust'] ?? null;
$pmeth     = post('payment_method', $cart[0]['payment_method'] ?? 'cash');
$upiRef    = post('upi_ref', $cart[0]['upi_ref'] ?? '');
$chequeNo  = post('cheque_no', $cart[0]['cheque_no'] ?? '');
$chequeBank= post('cheque_bank', $cart[0]['cheque_bank'] ?? '');
$chequeDate= post('cheque_date', $cart[0]['cheque_date'] ?? '') ?: null;
$transferRef = post('transfer_ref', $cart[0]['transfer_ref'] ?? '');
$cardRef     = post('card_ref', $cart[0]['card_ref'] ?? '');
$creditTerms = post('credit_terms', $cart[0]['credit_terms'] ?? '');
$fonepayTid  = post('fonepay_tid', $cart[0]['fonepay_tid'] ?? '');
$esewaTid    = post('esewa_tid', $cart[0]['esewa_tid'] ?? '');
$khaltiTid   = post('khalti_tid', $cart[0]['khalti_tid'] ?? '');

// Wrap the entire sale write in a transaction (MySQL only) to prevent
// race conditions where two simultaneous sales could oversell the same batch.
$useTransaction = ($db instanceof MySQLDB);
if ($useTransaction) {
    try {
        $db->pdo()->beginTransaction();
    } catch (Exception $e) {
        $useTransaction = false; // fall back to non-transactional
    }
}

// Insert sale
$saleId = $db->insert('sales', [
    'customer_id'     => $custId,
    'sale_date'       => $today,
    'total_amount'    => $sub,
    'gst_amount'      => $vatAmt,
    'vat_amount'      => $vatAmt,
    'discount_amount' => $discAmt,
    'discount_id'     => $discId,
    'grand_total'     => $grand,
    'payment_method'  => $pmeth,
    'upi_ref'         => $upiRef,
    'cheque_no'       => $chequeNo,
    'cheque_bank'     => $chequeBank,
    'cheque_date'     => $chequeDate,
    'transfer_ref'    => $transferRef,
    'card_ref'        => $cardRef,
    'credit_terms'    => $creditTerms,
    'fonepay_tid'     => $fonepayTid,
    'esewa_tid'       => $esewaTid,
    'khalti_tid'      => $khaltiTid,
    'created_by'      => $_SESSION['admin_id'] ?? 0,
    'created_at'      => date('Y-m-d H:i:s'),
]);

// Insert items and reduce stock
foreach ($cart as $item) {
    $db->insert('sales_items', [
        'sale_id'     => $saleId,
        'medicine_id' => $item['medicine_id'],
        'batch_id'    => $item['batch_id'],
        'quantity'    => $item['qty'],
        'mrp'         => $item['mrp'],
        'price'       => $item['price'],
        'vat_classification' => $item['vat_classification'],
        'vat_rate' => $item['vat_rate'],
        'vat_amount' => $item['vat_amount'],
        'vat_base' => $item['vat_base'],
    ]);
    $batch = $db->findOne('batches', fn($b) => (int)$b['id'] === (int)$item['batch_id']);
    if ($batch) {
        $batchQtyOld = (int)($batch['quantity'] ?? 0);
        $batchQtyNew = max(0, $batchQtyOld - (int)$item['qty']);
        $medId_s = (int)$item['medicine_id'];
        // Capture total BEFORE update
        $totalMedBefore = (int)array_sum(array_column($db->find('batches', fn($b) => (int)($b['medicine_id']??0) === $medId_s), 'quantity'));
        $totalMedAfter  = max(0, $totalMedBefore - (int)$item['qty']);
        $db->update('batches', fn($b) => (int)$b['id'] === (int)$item['batch_id'], [
            'quantity'   => $batchQtyNew,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $db->insert('stock_adjustments', [
            'batch_id'   => (int)$item['batch_id'],
            'medicine_id'=> $medId_s,
            'type'       => 'remove',
            'quantity'   => (int)$item['qty'],
            'reason'     => 'Sale: ' . invNo($saleId),
            'old_qty'    => $totalMedBefore,
            'new_qty'    => max(0, $totalMedAfter),
            'user_id'    => $_SESSION['admin_id'] ?? 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}

// Commit transaction — all sale inserts and stock deductions succeeded
if ($useTransaction) {
    try { $db->pdo()->commit(); } catch (Exception $e) {
        $db->pdo()->rollBack();
        setFlash('danger', 'Sale failed due to a database error. Please try again.');
        header('Location: index.php?p=sales'); exit;
    }
}

// Customer log + email receipt
if ($custId) {
    $db->insert('customer_purchase_log', ['customer_id'=>$custId,'sale_id'=>$saleId,'amount'=>$grand,'date'=>$today]);
    $cust = $db->findOne('customers', fn($c) => $c['id'] === $custId);
    if ($cust && !empty($cust['email'])) {
        $store    = storeName();
        $itemRows = '';
        foreach ($cart as $ci) {
            $itemRows .= "<tr><td style='padding:6px 10px;border-bottom:1px solid #e4e7ed'>" . e($ci['name']) . "</td><td style='padding:6px 10px;border-bottom:1px solid #e4e7ed;text-align:center'>" . $ci['qty'] . "</td><td style='padding:6px 10px;border-bottom:1px solid #e4e7ed;text-align:right'>" . money((float)($ci['vat_base']??0)+(float)($ci['vat_amount']??0)) . "</td></tr>";
        }
        $body = mailTemplate("Purchase Receipt", "
            <p>Dear <strong>" . e($cust['name']) . "</strong>,</p>
            <p>Thank you for your purchase at <strong>{$store}</strong>.</p>
            <table style='width:100%;border-collapse:collapse;margin:12px 0;font-size:13px'>
              <thead><tr style='background:#f1f3f6'><th style='padding:6px 10px;text-align:left'>Medicine</th><th style='padding:6px 10px'>Qty</th><th style='padding:6px 10px;text-align:right'>Amount</th></tr></thead>
              <tbody>{$itemRows}</tbody>
            </table>
            <p>Subtotal: <strong>" . money($sub) . "</strong><br>" . ($vatAmt > 0 ? "VAT Amount: <strong>" . money($vatAmt) . "</strong>" : "") . "" . ($discAmt > 0 ? "<br>Discount applied: <strong>" . money($discAmt) . "</strong>" : "") . "<br><strong style='font-size:15px'>Grand Total: " . money($grand) . "</strong></p>
            <p>Invoice: <strong>" . invNo($saleId) . "</strong> | Payment: " . ucfirst($pmeth) . "</p>
            <p>Visit us again soon!</p>");
        sendMail($cust['email'], "Purchase Receipt — " . invNo($saleId) . " | {$store}", $body);
    }
}

// Get discount name for invoice
$discName = '';
if ($discId) {
    $disc = $db->findOne('discounts', fn($d) => $d['id'] === $discId);
    $discName = $disc ? $disc['name'] . ' (' . ($disc['type']==='percent' ? $disc['value'].'%' : money($disc['value'])) . ')' : '';
}

$_SESSION['last_invoice'] = [
    'sale_id'     => $saleId,
    'cart'        => $cart,
    'sub'         => $sub,
    'vat'         => $vatAmt,
    'disc'        => $discAmt,
    'disc_name'   => $discName,
    'disc_pct'    => $discPct,
    'grand'       => $grand,
    'customer_id' => $custId,
    'payment'     => $pmeth,
    'upi_ref'     => $upiRef,
    'cheque_no'   => $chequeNo,
    'cheque_bank' => $chequeBank,
    'cheque_date' => $chequeDate ?: '',
    'transfer_ref'=> $transferRef,
    'card_ref'    => $cardRef,
    'credit_terms'=> $creditTerms,
    'fonepay_tid' => $fonepayTid,
    'esewa_tid'   => $esewaTid,
    'khalti_tid'  => $khaltiTid,
    'date'        => $today,
    'time'        => date('h:i A'),
    'datetime'    => date('Y-m-d H:i:s'),
];
$_SESSION['cart'] = [];
unset($_SESSION['cart_cust']);

header('Location: index.php?p=invoice'); exit;
