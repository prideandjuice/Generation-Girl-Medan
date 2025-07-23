<?php
// View Users - Admin Panel untuk melihat data yang terdaftar
$host = 'localhost';
$dbname = 'generation_girl_db';
$username = 'root';
$password = '';

echo "<style>
body { 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
    margin: 20px; 
    background: #f8f9fa; 
}
.container { 
    max-width: 1200px; 
    margin: 0 auto; 
    background: white; 
    padding: 20px; 
    border-radius: 10px; 
    box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
}
table { 
    width: 100%; 
    border-collapse: collapse; 
    margin: 20px 0; 
}
th, td { 
    padding: 12px; 
    text-align: left; 
    border-bottom: 1px solid #ddd; 
}
th { 
    background-color: #007bff; 
    color: white; 
    font-weight: 600; 
}
tr:hover { 
    background-color: #f5f5f5; 
}
.badge { 
    padding: 4px 8px; 
    border-radius: 4px; 
    font-size: 12px; 
    font-weight: 500; 
}
.badge-yes { 
    background: #d4edda; 
    color: #155724; 
}
.badge-no { 
    background: #f8d7da; 
    color: #721c24; 
}
.program-badge { 
    padding: 4px 8px; 
    border-radius: 4px; 
    font-size: 11px; 
    font-weight: 500; 
}
.program-fullstack { background: #007bff; color: white; }
.program-datascience { background: #28a745; color: white; }
.program-mentorship { background: #ffc107; color: black; }
.program-all { background: #6f42c1; color: white; }
.stats { 
    display: grid; 
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
    gap: 20px; 
    margin-bottom: 30px; 
}
.stat-card { 
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
    color: white; 
    padding: 20px; 
    border-radius: 8px; 
    text-align: center; 
}
.stat-number { 
    font-size: 2em; 
    font-weight: bold; 
    margin-bottom: 5px; 
}
.stat-label { 
    font-size: 0.9em; 
    opacity: 0.9; 
}
.header { 
    text-align: center; 
    margin-bottom: 30px; 
}
.nav-buttons {
    margin: 20px 0;
    text-align: center;
}
.btn {
    display: inline-block;
    padding: 10px 20px;
    margin: 0 10px;
    background: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: 500;
}
.btn:hover {
    background: #0056b3;
}
.btn-success {
    background: #28a745;
}
.btn-success:hover {
    background: #1e7e34;
}
</style>";

echo "<div class='container'>";
echo "<div class='header'>";
echo "<h1>👥 Generation Girl - Registered Users</h1>";
echo "<p>Admin panel untuk melihat data user yang sudah terdaftar</p>";
echo "</div>";

echo "<div class='nav-buttons'>";
echo "<a href='setup-database.php' class='btn'>🔧 Setup Database</a>";
echo "<a href='register.html' class='btn btn-success'>📝 Register New User</a>";
echo "<a href='login.html' class='btn'>🔐 Login</a>";
echo "</div>";

try {
    // Connect to database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get statistics
    $stats = [];
    
    // Total users
    $totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    
    // Users by program
    $programStats = $pdo->query("
        SELECT program_interest, COUNT(*) as count 
        FROM users 
        GROUP BY program_interest
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    // Newsletter subscribers
    $newsletterSubs = $pdo->query("SELECT COUNT(*) FROM users WHERE newsletter_subscribed = 1")->fetchColumn();
    
    // Recent registrations (last 7 days)
    $recentUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();
    
    // Display statistics
    echo "<div class='stats'>";
    echo "<div class='stat-card'>";
    echo "<div class='stat-number'>$totalUsers</div>";
    echo "<div class='stat-label'>Total Users</div>";
    echo "</div>";
    
    echo "<div class='stat-card'>";
    echo "<div class='stat-number'>$newsletterSubs</div>";
    echo "<div class='stat-label'>Newsletter Subscribers</div>";
    echo "</div>";
    
    echo "<div class='stat-card'>";
    echo "<div class='stat-number'>$recentUsers</div>";
    echo "<div class='stat-label'>New This Week</div>";
    echo "</div>";
    
    echo "<div class='stat-card'>";
    echo "<div class='stat-number'>" . count($programStats) . "</div>";
    echo "<div class='stat-label'>Different Programs</div>";
    echo "</div>";
    echo "</div>";
    
    if ($totalUsers > 0) {
        // Get all users
        $stmt = $pdo->query("
            SELECT 
                id, 
                first_name, 
                last_name, 
                email, 
                phone, 
                program_interest, 
                newsletter_subscribed, 
                is_verified, 
                created_at,
                last_login
            FROM users 
            ORDER BY created_at DESC
        ");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h2>📋 All Registered Users</h2>";
        echo "<table>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>ID</th>";
        echo "<th>Name</th>";
        echo "<th>Email</th>";
        echo "<th>Phone</th>";
        echo "<th>Program</th>";
        echo "<th>Newsletter</th>";
        echo "<th>Verified</th>";
        echo "<th>Registered</th>";
        echo "<th>Last Login</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
        
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>#{$user['id']}</td>";
            echo "<td><strong>{$user['first_name']} {$user['last_name']}</strong></td>";
            echo "<td>{$user['email']}</td>";
            echo "<td>{$user['phone']}</td>";
            
            // Program badge
            $programClass = 'program-' . $user['program_interest'];
            $programLabel = ucfirst(str_replace('-', ' ', $user['program_interest']));
            echo "<td><span class='program-badge $programClass'>$programLabel</span></td>";
            
            // Newsletter status
            $newsletterStatus = $user['newsletter_subscribed'] ? 'Yes' : 'No';
            $newsletterClass = $user['newsletter_subscribed'] ? 'badge-yes' : 'badge-no';
            echo "<td><span class='badge $newsletterClass'>$newsletterStatus</span></td>";
            
            // Verified status
            $verifiedStatus = $user['is_verified'] ? 'Yes' : 'No';
            $verifiedClass = $user['is_verified'] ? 'badge-yes' : 'badge-no';
            echo "<td><span class='badge $verifiedClass'>$verifiedStatus</span></td>";
            
            echo "<td>" . date('M j, Y', strtotime($user['created_at'])) . "</td>";
            echo "<td>" . ($user['last_login'] ? date('M j, Y H:i', strtotime($user['last_login'])) : 'Never') . "</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
        
        // Program breakdown
        echo "<h2>📊 Program Interest Breakdown</h2>";
        echo "<table style='max-width: 500px;'>";
        echo "<thead>";
        echo "<tr><th>Program</th><th>Users</th><th>Percentage</th></tr>";
        echo "</thead>";
        echo "<tbody>";
        
        foreach ($programStats as $program) {
            $percentage = round(($program['count'] / $totalUsers) * 100, 1);
            $programLabel = ucfirst(str_replace('-', ' ', $program['program_interest']));
            echo "<tr>";
            echo "<td>$programLabel</td>";
            echo "<td>{$program['count']}</td>";
            echo "<td>{$percentage}%</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
        
    } else {
        echo "<div style='text-align: center; padding: 50px;'>";
        echo "<h2>🤷‍♀️ No users registered yet</h2>";
        echo "<p>Be the first to register!</p>";
        echo "<a href='register.html' class='btn btn-success'>Register Now</a>";
        echo "</div>";
    }
    
} catch(PDOException $e) {
    echo "<div style='color: red; text-align: center; padding: 50px;'>";
    echo "<h2>❌ Database Error</h2>";
    echo "<p>Could not connect to database: " . $e->getMessage() . "</p>";
    echo "<p><a href='setup-database.php' class='btn'>Setup Database First</a></p>";
    echo "</div>";
}

echo "</div>"; // Close container
?>

<script>
// Auto refresh every 30 seconds
setTimeout(() => {
    location.reload();
}, 30000);

// Add click to copy email functionality
document.querySelectorAll('td').forEach(cell => {
    if (cell.textContent.includes('@')) {
        cell.style.cursor = 'pointer';
        cell.title = 'Click to copy email';
        cell.onclick = () => {
            navigator.clipboard.writeText(cell.textContent);
            alert('Email copied to clipboard!');
        };
    }
});
</script>
