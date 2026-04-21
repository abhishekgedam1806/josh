<?php
require 'config/db.php';

function describeTable($pdo, $table) {
    echo "--- Table: $table ---\n";
    $stmt = $pdo->query("DESCRIBE $table");
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo $row['Field'] . " (" . $row['Type'] . ")\n";
    }
    echo "\n";
}

describeTable($pdo, 'daily_schedule');
describeTable($pdo, 'fuel_logs');
describeTable($pdo, 'delivery_boys');
describeTable($pdo, 'monthly_bills');

// Check some data samples for daily performance
echo "--- Sample Daily Performance Activity (Last 5 days) ---\n";
$stmt = $pdo->query("SELECT schedule_date, COUNT(*) as count, SUM(CASE WHEN status='delivered' THEN 1 ELSE 0 END) as delivered FROM daily_schedule GROUP BY schedule_date ORDER BY schedule_date DESC LIMIT 5");
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    print_r($row);
}
