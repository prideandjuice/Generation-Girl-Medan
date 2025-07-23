<?php
// Debug registration endpoint
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

echo "<h1>🔍 Debug Registration</h1>";

echo "<h2>1. Request Method:</h2>";
echo "<p>" . $_SERVER['REQUEST_METHOD'] . "</p>";

echo "<h2>2. Raw Input:</h2>";
$input = file_get_contents('php://input');
echo "<pre>" . htmlspecialchars($input) . "</pre>";

echo "<h2>3. Decoded JSON:</h2>";
$decoded = json_decode($input, true);
echo "<pre>" . print_r($decoded, true) . "</pre>";

echo "<h2>4. JSON Error:</h2>";
echo "<p>" . json_last_error_msg() . "</p>";

echo "<h2>5. POST Data:</h2>";
echo "<pre>" . print_r($_POST, true) . "</pre>";

echo "<h2>6. All Headers:</h2>";
echo "<pre>" . print_r(getallheaders(), true) . "</pre>";
?>
