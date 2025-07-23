<?php
// Login API - Generation Girl
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Database configuration
$host = 'localhost';
$dbname = 'generation_girl_db';
$username = 'root';
$password = '';

// Response function
function sendResponse($success, $message, $data = null, $code = 200) {
    http_response_code($code);
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit;
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Only POST method allowed', null, 405);
}

try {
    // Connect to database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get JSON input
    $json = file_get_contents('php://input');
    $input = json_decode($json, true);

    // Check JSON validity
    if (json_last_error() !== JSON_ERROR_NONE) {
        sendResponse(false, 'Invalid JSON format', null, 400);
    }

    // Validate required fields
    if (empty($input['email']) || empty($input['password'])) {
        sendResponse(false, 'Email and password are required', null, 400);
    }

    $email = trim(strtolower($input['email']));
    $password = $input['password'];

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendResponse(false, 'Invalid email format', null, 400);
    }

    // Find user by email
    $stmt = $pdo->prepare("
        SELECT id, first_name, last_name, email, password, program_interest, 
               newsletter_subscribed, is_verified, created_at 
        FROM users 
        WHERE email = ?
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        sendResponse(false, 'Invalid email or password. Please check your credentials or register first.', null, 401);
    }

    // Verify password
    if (!password_verify($password, $user['password'])) {
        sendResponse(false, 'Invalid email or password. Please check your credentials.', null, 401);
    }

    // Update last login
    $updateStmt = $pdo->prepare("UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = ?");
    $updateStmt->execute([$user['id']]);

    // Prepare user data (exclude password)
    $userData = [
        'user_id' => $user['id'],
        'name' => $user['first_name'] . ' ' . $user['last_name'],
        'first_name' => $user['first_name'],
        'last_name' => $user['last_name'],
        'email' => $user['email'],
        'program_interest' => $user['program_interest'],
        'newsletter_subscribed' => (bool)$user['newsletter_subscribed'],
        'is_verified' => (bool)$user['is_verified'],
        'member_since' => date('F Y', strtotime($user['created_at']))
    ];

    sendResponse(true, "Welcome back, {$user['first_name']}! 🎉", $userData);

} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    sendResponse(false, 'Database connection error. Please try again later.', null, 500);
} catch (Exception $e) {
    error_log("General error: " . $e->getMessage());
    sendResponse(false, 'An unexpected error occurred. Please try again.', null, 500);
}
?>
