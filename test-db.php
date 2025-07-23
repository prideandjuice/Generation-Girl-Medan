<?php
// filepath: C:\xampp\htdocs\tugas-bbsmp\test-db.php
$host = 'localhost';
$dbname = 'generation_girl_db';
$username = 'root';
$password = '';

echo "<h1>🔍 Database Debug & Test</h1>";
echo "<hr>";

// Test 1: Basic Connection
echo "<h2>1️⃣ Testing Database Connection</h2>";
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✅ Database connection SUCCESS!</p>";
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Connection FAILED: " . $e->getMessage() . "</p>";
    exit;
}

// Test 2: Check if tables exist
echo "<h2>2️⃣ Checking Tables</h2>";
try {
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "<p><strong>Available tables:</strong> " . implode(', ', $tables) . "</p>";
    
    if (!in_array('users', $tables)) {
        echo "<p style='color: red;'>❌ Table 'users' not found!</p>";
        echo "<h4>Create users table with this SQL:</h4>";
        echo "<pre>CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    program_interest ENUM('fullstack', 'datascience', 'mentorship', 'all') DEFAULT 'all',
    is_verified BOOLEAN DEFAULT FALSE,
    verification_token VARCHAR(255),
    newsletter_subscribed BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);</pre>";
        exit;
    }
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Error checking tables: " . $e->getMessage() . "</p>";
}

// Test 3: Test API endpoint
echo "<h2>3️⃣ Testing API Endpoint</h2>";
$apiPath = __DIR__ . '/api/register.php';
if (file_exists($apiPath)) {
    echo "<p style='color: green;'>✅ API file exists: $apiPath</p>";
} else {
    echo "<p style='color: red;'>❌ API file NOT found: $apiPath</p>";
    echo "<p><strong>Creating API directory...</strong></p>";
    
    // Create api directory
    $apiDir = __DIR__ . '/api';
    if (!is_dir($apiDir)) {
        mkdir($apiDir, 0755, true);
        echo "<p>📁 Created directory: $apiDir</p>";
    }
}

// Test 4: Current users
echo "<h2>4️⃣ Current Users in Database</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
    $result = $stmt->fetch();
    echo "<p><strong>Total users:</strong> " . $result['total'] . "</p>";
    
    if ($result['total'] > 0) {
        $stmt = $pdo->query("SELECT id, first_name, last_name, email, program_interest, created_at FROM users ORDER BY id DESC");
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Name</th><th>Email</th><th>Program</th><th>Created</th></tr>";
        
        while($row = $stmt->fetch()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>" . $row['program_interest'] . "</td>";
            echo "<td>" . date('Y-m-d H:i', strtotime($row['created_at'])) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: orange;'>⚠️ No users found. Try registering a new user!</p>";
    }
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Error querying users: " . $e->getMessage() . "</p>";
}

// Test 5: Test Registration Manually
echo "<h2>5️⃣ Manual Registration Test</h2>";
if (isset($_GET['test_register'])) {
    try {
        $testEmail = 'test_' . time() . '@example.com';
        $hashedPassword = password_hash('test123', PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, password, program_interest) VALUES (?, ?, ?, ?, ?)");
        $result = $stmt->execute(['Test', 'User', $testEmail, $hashedPassword, 'fullstack']);
        
        if ($result) {
            echo "<p style='color: green;'>✅ Test user created successfully!</p>";
            echo "<p><strong>Email:</strong> $testEmail</p>";
            echo "<p><strong>Password:</strong> test123</p>";
            echo "<p><a href='test-db.php'>🔄 Refresh to see new user</a></p>";
        }
    } catch(PDOException $e) {
        echo "<p style='color: red;'>❌ Test registration failed: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p><a href='test-db.php?test_register=1' style='background: #007cba; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>🧪 Test Manual Registration</a></p>";
}

echo "<hr>";
echo "<h3>🔗 Navigation</h3>";
echo "<p>";
echo "<a href='index.html'>🏠 Home</a> | ";
echo "<a href='register.html'>📝 Register</a> | ";
echo "<a href='login.html'>🔐 Login</a> | ";
echo "<a href='http://localhost/phpmyadmin' target='_blank'>🗄️ phpMyAdmin</a>";
echo "</p>";
?>