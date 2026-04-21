<?php
require_once 'config/db.php';
try {
    $st = $pdo->query("SHOW CREATE TABLE settings");
    $row = $st->fetch();
    echo "SCHEMA:\n";
    print_r($row);
    
    $st = $pdo->query("SELECT * FROM settings");
    echo "\n\nDATA:\n";
    print_r($st->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
