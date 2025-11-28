<?php
// Database connection test file
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "my_school_records";
$port = 3306;

try {
    // Create connection
    $pdo = new PDO("mysql:host=$servername;port=$port;dbname=$dbname", $username, $password);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<h2>Database Connection Test</h2>";
    echo "<p style='color: green;'>✓ Successfully connected to database: $dbname</p>";
    
    // Test query to show tables
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($tables) > 0) {
        echo "<h3>Existing Tables:</h3>";
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color: orange;'>No tables found in the database.</p>";
    }
    
} catch(PDOException $e) {
    echo "<h2>Database Connection Test</h2>";
    echo "<p style='color: red;'>✗ Connection failed: " . $e->getMessage() . "</p>";
    
    // If database doesn't exist, try to create it
    if (strpos($e->getMessage(), "Unknown database") !== false) {
        try {
            $pdo_create = new PDO("mysql:host=$servername;port=$port", $username, $password);
            $pdo_create->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo_create->exec("CREATE DATABASE IF NOT EXISTS $dbname");
            echo "<p style='color: green;'>✓ Database '$dbname' created successfully!</p>";
            echo "<p>Please refresh this page to test the connection again.</p>";
        } catch(PDOException $create_error) {
            echo "<p style='color: red;'>✗ Could not create database: " . $create_error->getMessage() . "</p>";
        }
    }
}
?>