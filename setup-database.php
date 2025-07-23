<?php
// Setup Database untuk Generation Girl
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'generation_girl_db';

echo "<h1>🚀 Database Setup - Generation Girl</h1>";
echo "<hr>";

try {
    // Step 1: Connect to MySQL (without database)
    echo "<h2>1️⃣ Connecting to MySQL...</h2>";
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✅ MySQL connection successful!</p>";

    // Step 2: Create database
    echo "<h2>2️⃣ Creating Database...</h2>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p style='color: green;'>✅ Database '$dbname' created successfully!</p>";

    // Step 3: Connect to the specific database
    echo "<h2>3️⃣ Connecting to Database...</h2>";
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✅ Connected to database '$dbname'!</p>";

    // Step 4: Create users table
    echo "<h2>4️⃣ Creating Users Table...</h2>";
    $createTable = "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(100) NOT NULL,
        last_name VARCHAR(100) NOT NULL,
        email VARCHAR(255) UNIQUE NOT NULL,
        phone VARCHAR(20),
        password VARCHAR(255) NOT NULL,
        program_interest ENUM('fullstack', 'datascience', 'mentorship', 'all') NOT NULL DEFAULT 'all',
        newsletter_subscribed BOOLEAN DEFAULT FALSE,
        is_verified BOOLEAN DEFAULT FALSE,
        verification_token VARCHAR(255) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        last_login TIMESTAMP NULL,
        INDEX idx_email (email),
        INDEX idx_created (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    $pdo->exec($createTable);
    echo "<p style='color: green;'>✅ Users table created successfully!</p>";

    // Step 5: Check table structure
    echo "<h2>5️⃣ Table Structure:</h2>";
    $stmt = $pdo->query("DESCRIBE users");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>{$column['Field']}</td>";
        echo "<td>{$column['Type']}</td>";
        echo "<td>{$column['Null']}</td>";
        echo "<td>{$column['Key']}</td>";
        echo "<td>{$column['Default']}</td>";
        echo "</tr>";
    }
    echo "</table>";

    echo "<h2>🎉 Setup Complete!</h2>";
    echo "<p style='color: green; font-size: 18px;'><strong>Database ready! You can now:</strong></p>";
    echo "<ul>";
    echo "<li>✅ Register new users</li>";
    echo "<li>✅ Login with registered accounts</li>";
    echo "<li>✅ View user data</li>";
    echo "</ul>";
    
    echo "<p><a href='register.html' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Register</a></p>";

} catch(PDOException $e) {
    echo "<p style='color: red; font-size: 18px;'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<h3>Troubleshooting:</h3>";
    echo "<ul>";
    echo "<li>Make sure XAMPP is running</li>";
    echo "<li>Start Apache and MySQL in XAMPP Control Panel</li>";
    echo "<li>Check if port 3306 is available</li>";
    echo "</ul>";
}
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { margin: 10px 0; }
th, td { padding: 8px 12px; text-align: left; }
th { background-color: #f8f9fa; }
</style>
