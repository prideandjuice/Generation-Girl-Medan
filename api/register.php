<?php
// Register API - Generation Girl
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
    $required = ['firstName', 'lastName', 'email', 'phone', 'program', 'password'];
    $missing = [];
    
    foreach ($required as $field) {
        if (!isset($input[$field]) || empty(trim($input[$field]))) {
            $missing[] = $field;
        }
    }
    
    if (!empty($missing)) {
        sendResponse(false, 'Missing required fields: ' . implode(', ', $missing), null, 400);
    }

    // Sanitize and validate inputs
    $firstName = trim($input['firstName']);
    $lastName = trim($input['lastName']);
    $email = trim(strtolower($input['email']));
    $phone = trim($input['phone']);
    $program = trim($input['program']);
    $password = $input['password'];
    $newsletter = isset($input['newsletter']) && $input['newsletter'] ? 1 : 0;

    // Validation rules
    if (strlen($firstName) < 2) {
        sendResponse(false, 'First name must be at least 2 characters', null, 400);
    }
    
    if (strlen($lastName) < 2) {
        sendResponse(false, 'Last name must be at least 2 characters', null, 400);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendResponse(false, 'Invalid email format', null, 400);
    }

    if (strlen($password) < 6) {
        sendResponse(false, 'Password must be at least 6 characters', null, 400);
    }

    $validPrograms = ['fullstack', 'datascience', 'mentorship', 'all'];
    if (!in_array($program, $validPrograms)) {
        sendResponse(false, 'Invalid program selection', null, 400);
    }

    // Check if email already exists
    $checkStmt = $pdo->prepare("SELECT id, first_name FROM users WHERE email = ?");
    $checkStmt->execute([$email]);
    
    if ($checkStmt->rowCount() > 0) {
        sendResponse(false, 'Email already registered. Please use a different email or login.', null, 400);
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Generate verification token
    $verificationToken = bin2hex(random_bytes(32));

    // Insert new user
    $stmt = $pdo->prepare("
        INSERT INTO users (
            first_name, 
            last_name, 
            email, 
            phone, 
            password, 
            program_interest, 
            newsletter_subscribed, 
            verification_token,
            is_verified
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $result = $stmt->execute([
        $firstName,
        $lastName,
        $email,
        $phone,
        $hashedPassword,
        $program,
        $newsletter,
        $verificationToken,
        0 // Not verified initially
    ]);

    if ($result) {
        $userId = $pdo->lastInsertId();
        
        sendResponse(true, "🎉 Welcome to Generation Girl, $firstName! Registration successful!", [
            'user_id' => $userId,
            'name' => "$firstName $lastName",
            'email' => $email,
            'program' => $program,
            'newsletter' => $newsletter ? 'subscribed' : 'not subscribed'
        ]);
    } else {
        sendResponse(false, 'Registration failed. Please try again.', null, 500);
    }

} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    sendResponse(false, 'Database connection error. Please try again later.', null, 500);
} catch (Exception $e) {
    error_log("General error: " . $e->getMessage());
    sendResponse(false, 'An unexpected error occurred. Please try again.', null, 500);
}
?>
