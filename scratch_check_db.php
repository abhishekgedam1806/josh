<?php
require 'config/db.php';
$stmt = $pdo->query("SHOW COLUMNS FROM customers");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['Field'] . "\n";
}
