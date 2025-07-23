<?php
// filepath: C:\xampp\htdocs\tugas-bbsmp\api\register.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

$host = 'localhost';
$dbname = 'generation_girl_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    $required = ['firstName', 'lastName', 'email', 'phone', 'program', 'password'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            throw new Exception("Field '$field' is required");
        }
    }
    
    // Sanitize inputs
    $firstName = trim($input['firstName']);
    $lastName = trim($input['lastName']);
    $email = trim(strtolower($input['email']));
    $phone = trim($input['phone']);
    $program = trim($input['program']);
    $password = $input['password'];
    $newsletter = isset($input['newsletter']) ? 1 : 0;
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email format');
    }
    
    // Check if email exists
    $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $checkStmt->execute([$email]);
    if ($checkStmt->rowCount() > 0) {
        throw new Exception('Email already registered');
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user
    $stmt = $pdo->prepare("
        INSERT INTO users (first_name, last_name, email, phone, password, program_interest, newsletter_subscribed, is_verified) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $result = $stmt->execute([
        $firstName,
        $lastName,
        $email,
        $phone,
        $hashedPassword,
        $program,
        $newsletter,
        0
    ]);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => "Registration successful! Welcome to Generation Girl, $firstName! 🎉",
            'data' => [
                'user_id' => $pdo->lastInsertId(),
                'name' => "$firstName $lastName",
                'email' => $email
            ]
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>