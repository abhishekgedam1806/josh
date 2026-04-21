<?php
require_once 'config/db.php';
$stmt = $pdo->query("DESCRIBE trial_customers");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo " - " . $row['Field'] . "\n";
}
?>
