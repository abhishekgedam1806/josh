<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Cubic Meal CRM - Live Diagnosis</h1>";

// 1. Check Directory Structure
echo "<h2>1. Directory Check</h2>";
$folders = ['config', 'pages', 'partials', 'public', 'assets'];
foreach ($folders as $folder) {
    if (is_dir($folder)) {
        echo "<li style='color:green'>Found folder: <b>$folder</b></li>";
    } else {
        echo "<li style='color:red'>MISSING folder: <b>$folder</b></li>";
    }
}

// 2. Check config/db.php
echo "<h2>2. DB Config File Check</h2>";
if (file_exists('config/db.php')) {
    echo "<li style='color:green'>Found <b>config/db.php</b></li>";
    
    // Test the DB connection
    echo "<h3>Testing Connection...</h3>";
    require_once 'config/db.php';
    try {
        $stmt = $pdo->query("SELECT 1");
        echo "<h3 style='color:green'>DATABASE CONNECTION SUCCESSFUL!</h3>";
    } catch (Exception $e) {
        echo "<h3 style='color:red'>DATABASE CONNECTION FAILED!</h3>";
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "<li style='color:red'>MISSING <b>config/db.php</b></li>";
}

// 3. Document Root Info
echo "<h2>3. Server Info</h2>";
echo "<li>HTTP_HOST: " . $_SERVER['HTTP_HOST'] . "</li>";
echo "<li>DOCUMENT_ROOT: " . $_SERVER['DOCUMENT_ROOT'] . "</li>";
echo "<li>SCRIPT_FILENAME: " . $_SERVER['SCRIPT_FILENAME'] . "</li>";

echo "<h2>Next Step:</h2>";
echo "<p>If everything above is GREEN, you must change your Subdomain Document Root in Hostinger to point to the <b>public</b> folder.</p>";
?>
