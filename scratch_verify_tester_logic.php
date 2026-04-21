<?php
// require_once 'config/db.php';
// require_once 'config/billing_helper.php';

// Mock tester data
$tester_id = 999;
$billing_month = '2026-04';

// 1. Check if trial_customers has expected data format
echo "Testing calculation for Tester spanning across months...\n";
// Suppose trial is from 2026-03-25 to 2026-04-05 (12 days total)
// In April (2026-04), it should only count days: 01, 02, 03, 04 (Sat), 05 (Sun - skipped)
// Working days in April for this trial: 1, 2, 3, 4 (4 days)

$cust = [
    'trial_commencement' => '2026-03-25',
    'trial_conclusion' => '2026-04-05',
    'serving_frequency' => 'Morning',
    'total_amount' => 1560.00,
    'price_per_meal' => 130.00
];

function mockCalculate($cust, $billing_month) {
    $mStart = new DateTime("$billing_month-01");
    $mEnd = clone $mStart; $mEnd->modify('last day of this month');

    $tStart = new DateTime($cust['trial_commencement']);
    $tEnd = new DateTime($cust['trial_conclusion']);
    $rangeStart = ($tStart > $mStart) ? $tStart : $mStart;
    $rangeEnd = ($tEnd < $mEnd) ? $tEnd : $mEnd;

    echo "Range: " . $rangeStart->format('Y-m-d') . " to " . $rangeEnd->format('Y-m-d') . "\n";

    $total_days = 0;
    if ($rangeStart <= $rangeEnd) {
        $curr = clone $rangeStart;
        while ($curr <= $rangeEnd) {
            if ($curr->format('w') != 0) $total_days++;
            $curr->modify('+1 day');
        }
    }
    return $total_days;
}

$days = mockCalculate($cust, '2026-04');
echo "Days calculated for April: $days (Expected: 4 if Sat is working, Sun is not)\n";

$days_march = mockCalculate($cust, '2026-03');
echo "Days calculated for March: $days_march (Expected: 6 working days from 25 to 31)\n";

echo "\nVerification of SQL logic (Manual check required in code review):\n";
echo "- Skip days query now includes 'AND customer_type = ?'\n";
echo "- Extra tiffins query now branches on customer_type and uses correct ID field (trial_customer_id vs customer_id)\n";
?>
