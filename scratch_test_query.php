<?php
require 'config/db.php';
$bills_q = $pdo->prepare("SELECT b.*, c.name, c.phone, c.serial_no FROM monthly_bills b JOIN customers c ON b.customer_id = c.id WHERE b.billing_month = '2026-04'");
$bills_q->execute();
print_r($bills_q->fetchAll(PDO::FETCH_ASSOC));
