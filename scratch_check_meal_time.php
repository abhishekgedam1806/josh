<?php
require_once 'config/db.php';
$st = $pdo->query("SELECT id, name, meal_time FROM customers WHERE id = 12");
$row = $st->fetch(PDO::FETCH_ASSOC);
echo "ID: " . $row['id'] . "\n";
echo "NAME: " . $row['name'] . "\n";
echo "MEAL_TIME: [" . $row['meal_time'] . "]\n";
echo "HEX: " . bin2hex($row['meal_time']) . "\n";
