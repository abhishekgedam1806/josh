<?php
require 'config/db.php';

echo "Starting DB Migration...\n";

try {
    $pdo->exec("ALTER TABLE daily_schedule ADD COLUMN delivered_qty INT DEFAULT NULL AFTER qty");
    echo "Added delivered_qty to daily_schedule\n";
} catch (Exception $e) { echo "delivered_qty: " . $e->getMessage() . "\n"; }

try {
    $pdo->exec("ALTER TABLE daily_schedule ADD COLUMN returned_qty INT DEFAULT NULL AFTER delivered_qty");
    echo "Added returned_qty to daily_schedule\n";
} catch (Exception $e) { echo "returned_qty: " . $e->getMessage() . "\n"; }

try {
    $pdo->exec("ALTER TABLE daily_schedule ADD COLUMN delivery_status ENUM('pending','delivered','skipped') DEFAULT 'pending'");
    echo "Added delivery_status to daily_schedule\n";
} catch (Exception $e) { echo "delivery_status: " . $e->getMessage() . "\n"; }

try {
    $pdo->exec("ALTER TABLE daily_schedule ADD COLUMN return_status ENUM('pending','returned','skipped') DEFAULT 'pending'");
    echo "Added return_status to daily_schedule\n";
} catch (Exception $e) { echo "return_status: " . $e->getMessage() . "\n"; }

try {
    $pdo->exec("ALTER TABLE daily_schedule ADD COLUMN delivery_image VARCHAR(255) NULL");
    echo "Added delivery_image to daily_schedule\n";
} catch (Exception $e) { echo "delivery_image: " . $e->getMessage() . "\n"; }

try {
    $pdo->exec("ALTER TABLE daily_schedule ADD COLUMN return_image VARCHAR(255) NULL");
    echo "Added return_image to daily_schedule\n";
} catch (Exception $e) { echo "return_image: " . $e->getMessage() . "\n"; }

// Add counters to customers
try {
    $pdo->exec("ALTER TABLE customers ADD COLUMN total_pending_returns INT DEFAULT 0, ADD COLUMN total_skipped INT DEFAULT 0");
    echo "Added pending_returns to customers\n";
} catch (Exception $e) { echo "customers columns: " . $e->getMessage() . "\n"; }

try {
    $pdo->exec("ALTER TABLE trial_customers ADD COLUMN total_pending_returns INT DEFAULT 0, ADD COLUMN total_skipped INT DEFAULT 0");
    echo "Added pending_returns to trial_customers\n";
} catch (Exception $e) { echo "trial_customers columns: " . $e->getMessage() . "\n"; }

// Re-calculate total_pending_returns
// Wait, for now we will just start it from 0 or just leave it.
echo "Migration Complete.\n";
