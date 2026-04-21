<?php
require 'config/db.php';
require 'config/billing_helper.php';

$res = calculateCustomerMonthlyBill($pdo, 12, '2026-04');
if ($res) {
    echo "Bill generated successfully for customer 12\n";
    $stmt = $pdo->prepare("SELECT * FROM monthly_bills WHERE customer_id = 12 AND billing_month = '2026-04'");
    $stmt->execute();
    print_r($stmt->fetch(PDO::FETCH_ASSOC));
} else {
    echo "Fail to generate bill\n";
}
