<?php
require_once 'config/db.php';
$id = 12;
$st = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$st->execute([$id]);
$row = $st->fetch(PDO::FETCH_ASSOC);
echo "CUSTOMER 12 DATA:\n";
print_r($row);

$st = $pdo->query("DESCRIBE customers");
echo "\n\nSCHEMA:\n";
print_r($st->fetchAll(PDO::FETCH_ASSOC));
