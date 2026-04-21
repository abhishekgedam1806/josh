<?php
require 'config/db.php';
require 'config/billing_helper.php';

$res = $pdo->query("SELECT id FROM customers WHERE serial_no='TCM012'");
$cid = $res->fetchColumn();
echo "Customer ID for TCM012: $cid\n";

if ($cid) {
    calculateCustomerMonthlyBill($pdo, $cid, '2026-04');
    $row = $pdo->query("SELECT * FROM monthly_bills WHERE customer_id = $cid")->fetchAll(PDO::FETCH_ASSOC);
    print_r($row);
}
