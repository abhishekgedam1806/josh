<?php
require 'config/db.php';
$stmt = $pdo->prepare("SELECT * FROM monthly_bills WHERE customer_id = 12 AND billing_month = '2026-04'");
$stmt->execute();
$bill = $stmt->fetch(PDO::FETCH_ASSOC);
if ($bill) {
    print_r($bill);
} else {
    echo "No bill found for customer 12 in 2026-04\n";
}
