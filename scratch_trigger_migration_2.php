<?php
require_once 'config/db.php';
require_once 'config/billing_helper.php';
echo "Migration triggered.\n";

function check_table($pdo, $table) {
    echo "Checking table: $table\n";
    try {
        $stmt = $pdo->query("DESCRIBE $table");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo " - " . $row['Field'] . " (" . $row['Type'] . ")\n";
        }
    } catch (Exception $e) {
        echo " Error: " . $e->getMessage() . "\n";
    }
    echo "\n";
}

check_table($pdo, 'daily_schedule');
check_table($pdo, 'trial_customers');
?>
