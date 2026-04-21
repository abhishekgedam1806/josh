<?php
require_once 'config/db.php';
$st = $pdo->query("SHOW COLUMNS FROM customers LIKE 'meal_time'");
print_r($st->fetch(PDO::FETCH_ASSOC));
