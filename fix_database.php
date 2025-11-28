<?php
/**
 * Database Fix Script - Creates missing admins table
 */

echo "<h2>Database Fix: Creating Admins Table</h2>";

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "my_school_records";
$port = 3306;

try {
    // Create connection
    $pdo = new PDO("mysql:host=$servername;port=$port;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>✅ Connected to database: $dbname</p>";
    
    // Check if admins table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'admins'");
    $table_exists = $stmt->rowCount() > 0;
    
    if ($table_exists) {
        echo "<p style='color: blue;'>ℹ️ Admins table already exists</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Admins table missing. Creating now...</p>";
        
        // Create admins table
        $create_table_sql = "CREATE TABLE IF NOT EXISTS `admins` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `username` varchar(50) NOT NULL UNIQUE,
          `password` varchar(255) NOT NULL,
          `email` varchar(100) DEFAULT NULL,
          `full_name` varchar(100) NOT NULL,
          `role` enum('admin','teacher','staff') NOT NULL DEFAULT 'admin',
          `status` enum('active','inactive') NOT NULL DEFAULT 'active',
          `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
          `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
          `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          KEY `username` (`username`),
          KEY `is_deleted` (`is_deleted`),
          KEY `role_status` (`role`, `status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8";
        
        $pdo->exec($create_table_sql);
        echo "<p style='color: green;'>✅ Admins table created successfully!</p>";
    }
    
    // Check if admin user exists
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? AND is_deleted = 0");
    $stmt->execute(['admin 123']);
    $admin_exists = $stmt->rowCount() > 0;
    
    if ($admin_exists) {
        echo "<p style='color: blue;'>ℹ️ Admin user 'admin 123' already exists</p>";
        
        // Show existing admin details
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px 0;'>";
        echo "<strong>Existing Admin Account:</strong><br>";
        echo "Username: " . htmlspecialchars($admin['username']) . "<br>";
        echo "Password: " . htmlspecialchars($admin['password']) . "<br>";
        echo "Email: " . htmlspecialchars($admin['email']) . "<br>";
        echo "Status: " . htmlspecialchars($admin['status']);
        echo "</div>";
    } else {
        echo "<p style='color: orange;'>⚠️ Admin user missing. Creating default admin...</p>";
        
        // Insert default admin user
        $insert_admin_sql = "INSERT INTO `admins` (`username`, `password`, `email`, `full_name`, `role`, `status`, `is_deleted`) 
        VALUES ('admin 123', 'admin', 'admin@school.com', 'System Administrator', 'admin', 'active', 0)";
        
        $pdo->exec($insert_admin_sql);
        echo "<p style='color: green;'>✅ Default admin user created!</p>";
        
        echo "<div style='background: #e8f5e8; padding: 10px; margin: 10px 0; border: 1px solid #4caf50;'>";
        echo "<strong>🔑 Login Credentials:</strong><br>";
        echo "<strong>Username:</strong> admin 123<br>";
        echo "<strong>Password:</strong> admin<br>";
        echo "</div>";
    }
    
    // Show all tables in database
    echo "<h3>📊 Database Tables:</h3>";
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<ul>";
    foreach ($tables as $table) {
        // Count rows in each table
        $count_stmt = $pdo->query("SELECT COUNT(*) as count FROM `$table`");
        $count = $count_stmt->fetch(PDO::FETCH_ASSOC)['count'];
        echo "<li><strong>$table</strong> ($count rows)</li>";
    }
    echo "</ul>";
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    
    if (strpos($e->getMessage(), "Unknown database") !== false) {
        echo "<div style='background: #ffe8e8; padding: 10px; margin: 10px 0; border: 1px solid #f44336;'>";
        echo "<strong>💡 Solution:</strong><br>";
        echo "1. Open phpMyAdmin (http://localhost/phpmyadmin)<br>";
        echo "2. Create a new database named 'my_school_records'<br>";
        echo "3. Import the database_setup.sql file<br>";
        echo "4. Or run this script again after creating the database";
        echo "</div>";
    }
}

echo "<hr>";
echo "<p><strong>🎯 Next Steps:</strong></p>";
echo "<ol>";
echo "<li>Go to your login page</li>";
echo "<li>Use credentials: <strong>Username:</strong> admin 123, <strong>Password:</strong> admin</li>";
echo "<li>You should now be able to log in successfully!</li>";
echo "</ol>";

echo "<p><a href='index.php'>🏠 Back to Application</a> | <a href='test_db_connection.php'>🔗 Test DB Connection</a></p>";
?>