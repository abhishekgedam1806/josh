<?php
require 'config/db.php';

$date = '2026-04-19'; // Use a date that should have data in the sample

echo "--- Verifying Quantity-Based Reporting for $date ---\n";

// Logic from old reports (COUNT)
$stmt_old = $pdo->prepare("SELECT COUNT(*) as total FROM daily_schedule WHERE schedule_date = ?");
$stmt_old->execute([$date]);
$old_count = $stmt_old->fetchColumn();

// Logic from new reports (SUM qty)
$stmt_new = $pdo->prepare("SELECT SUM(COALESCE(qty, 1)) as total FROM daily_schedule WHERE schedule_date = ?");
$stmt_new->execute([$date]);
$new_count = $stmt_new->fetchColumn();

echo "Date: $date\n";
echo "Old Calculation (Stops): $old_count\n";
echo "New Calculation (Tiffins): $new_count\n";

if ($new_count > $old_count) {
    echo "SUCCESS: Quantity-based reporting is correctly capturing multiple tiffins per stop.\n";
} else if ($new_count == $old_count && $old_count > 0) {
    echo "NOTE: All stops currently have qty=1, but the SUM logic is ready.\n";
} else if ($old_count == 0) {
    echo "WARNING: No data found for $date. Try another date.\n";
}

// Check detailed report query for a delivery boy
$stmt_db = $pdo->prepare("SELECT db.name, SUM(COALESCE(ds.qty, 1)) as tiffins FROM daily_schedule ds JOIN delivery_boys db ON ds.delivery_boy_id = db.id WHERE schedule_date = ? GROUP BY db.id");
$stmt_db->execute([$date]);
while($row = $stmt_db->fetch(PDO::FETCH_ASSOC)) {
    echo "Boy: {$row['name']} | Tiffins: {$row['tiffins']}\n";
}
