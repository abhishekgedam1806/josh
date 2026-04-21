<?php
require_once 'config/db.php';

$selected_month = '2026-04'; // Adjust as needed if current date is different

echo "Selected Month: $selected_month\n";

echo "--- MONTHLY BILLS (TRIAL) ---\n";
$stmt = $pdo->prepare("SELECT * FROM monthly_bills WHERE customer_type = 'trial'");
$stmt->execute();
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "ID: {$row['id']}, CID: {$row['customer_id']}, Month: {$row['billing_month']}, Total: {$row['total_amount']}, Status: {$row['status']}\n";
}

echo "\n--- TRIAL CUSTOMERS ---\n";
$stmt = $pdo->prepare("SELECT id, full_name, trial_commencement, trial_conclusion, trial_status, payment_status, total_amount FROM trial_customers ORDER BY id DESC LIMIT 20");
$stmt->execute();
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "ID: {$row['id']}, Name: {$row['full_name']}, From: {$row['trial_commencement']}, To: {$row['trial_conclusion']}, Status: {$row['trial_status']}, Pay: {$row['payment_status']}, Total: {$row['total_amount']}\n";
}
?>
