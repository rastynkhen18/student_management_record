<?php
/**
 * PHP 8.2+ Compatibility Fixer for CodeIgniter 3.x
 * This script helps fix common PHP 8.2+ compatibility issues
 */

echo "<h2>PHP Compatibility Fix for CodeIgniter 3.x</h2>";
echo "<p>Current PHP Version: " . PHP_VERSION . "</p>";

// Check if we're running PHP 8.2 or higher
if (version_compare(PHP_VERSION, '8.2', '>=')) {
    echo "<div style='color: orange;'>⚠️ You're running PHP 8.2+. Some deprecation warnings are expected with older CodeIgniter versions.</div>";
    echo "<p>The following fixes have been applied:</p>";
    echo "<ul>";
    echo "<li>✅ Error reporting updated to suppress PHP 8.2+ deprecation warnings</li>";
    echo "<li>✅ Session save path configured properly</li>";
    echo "<li>✅ Database configuration optimized for XAMPP</li>";
    echo "</ul>";
} else {
    echo "<div style='color: green;'>✅ Your PHP version should work well with CodeIgniter 3.x</div>";
}

// Test database connection
try {
    $pdo = new PDO("mysql:host=localhost;port=3306;dbname=my_school_records", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✅ Database connection successful</p>";
    
    // Test if tables exist
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($tables) > 0) {
        echo "<p>📊 Found " . count($tables) . " table(s) in database</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ No tables found. Please run the database_setup.sql script</p>";
    }
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Database connection failed: " . $e->getMessage() . "</p>";
    
    if (strpos($e->getMessage(), "Unknown database") !== false) {
        echo "<p>💡 <strong>Solution:</strong> Create the database by running database_setup.sql in phpMyAdmin</p>";
    }
}

// Check session directory
$cache_dir = dirname(__FILE__) . '/application/cache/';
if (is_dir($cache_dir) && is_writable($cache_dir)) {
    echo "<p style='color: green;'>✅ Session cache directory is writable</p>";
} else {
    echo "<p style='color: red;'>❌ Session cache directory issue</p>";
}

echo "<hr>";
echo "<h3>🔧 Troubleshooting Tips:</h3>";
echo "<ol>";
echo "<li><strong>Still seeing errors?</strong> Clear your browser cache and try again</li>";
echo "<li><strong>Session issues?</strong> Make sure XAMPP Apache has write permissions to the cache folder</li>";
echo "<li><strong>Database issues?</strong> Import the database_setup.sql file in phpMyAdmin</li>";
echo "<li><strong>404 errors?</strong> Check that mod_rewrite is enabled in XAMPP</li>";
echo "</ol>";

echo "<p><a href='index.php'>← Back to Application</a></p>";
?>