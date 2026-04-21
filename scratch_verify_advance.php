<?php
require 'config/db.php';
require 'config/billing_helper.php';

$cid = 12; // Example customer
$month1 = "2026-04";
$month2 = "2026-05";

echo "--- STEP 1: Setting up an advance payment ---\n";
// Add a high amount payment for April member
addPaymentAndSync($pdo, $cid, 5000, '2026-04-20', $month1, 'UPI', 'Overpayment Test');

echo "\n--- STEP 2: Checking April Bill Status ---\n";
$stmt = $pdo->prepare("SELECT * FROM monthly_bills WHERE customer_id = ? AND billing_month = ?");
$stmt->execute([$cid, $month1]);
$bill1 = $stmt->fetch(PDO::FETCH_ASSOC);
print_r($bill1);
echo "Pending for April: " . $bill1['pending_amount'] . "\n";

echo "\n--- STEP 3: Calculating May Bill (should include advance) ---\n";
calculateCustomerMonthlyBill($pdo, $cid, $month2);
$stmt->execute([$cid, $month2]);
$bill2 = $stmt->fetch(PDO::FETCH_ASSOC);
print_r($bill2);
echo "Carry Forward into May: " . $bill2['carry_forward'] . "\n";
echo "Total Amount for May: " . $bill2['total_amount'] . " (Should be Base - CarryForward)\n";
