<?php
require 'config/db.php';

$cid = 12; // Sample customer
$month = '2026-04';

echo "--- Verifying Invoice Data Fetching for $month ---\n";

$stmt = $pdo->prepare("SELECT b.*, c.name FROM monthly_bills b JOIN customers c ON b.customer_id = c.id WHERE b.customer_id = ? AND b.billing_month = ?");
$stmt->execute([$cid, $month]);
$bill = $stmt->fetch(PDO::FETCH_ASSOC);

if ($bill) {
    echo "Customer: {$bill['name']}\n";
    echo "Month: {$bill['billing_month']}\n";
    echo "Total Tiffins: {$bill['total_tiffins']}\n";
    echo "Total Amount: ₹{$bill['total_amount']}\n";
    echo "Pending: ₹{$bill['pending_amount']}\n";
} else {
    echo "WARNING: No bill found for $month. Checking if any bill exists for this customer...\n";
    $stmt = $pdo->prepare("SELECT billing_month FROM monthly_bills WHERE customer_id = ?");
    $stmt->execute([$cid]);
    $months = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Bills exist for: " . implode(', ', $months) . "\n";
}

$stmt_pay = $pdo->prepare("SELECT SUM(amount) FROM payments WHERE customer_id = ? AND billing_month = ?");
$stmt_pay->execute([$cid, $month]);
$paid = $stmt_pay->fetchColumn();
echo "Total Payments Found: ₹" . ($paid ?: 0) . "\n";
