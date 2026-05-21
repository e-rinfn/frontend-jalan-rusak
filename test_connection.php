<?php
// test_connection.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔌 Test Python API Connection</h1>";

$python_api_url = "http://localhost:5000";

// Test 1: Basic connection
echo "<h2>1. Testing connection to: $python_api_url</h2>";

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $python_api_url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 5,
    CURLOPT_FOLLOWLOCATION => true,
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Code: " . ($http_code ?: "No response") . "<br>";
echo "Error: " . ($error ?: "None") . "<br>";
echo "Response: " . htmlspecialchars($response ?: "No response") . "<br>";

// Test 2: Health endpoint
echo "<h2>2. Testing /health endpoint</h2>";

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => "$python_api_url/health",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 5,
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Code: " . ($http_code ?: "No response") . "<br>";
echo "Error: " . ($error ?: "None") . "<br>";
echo "Response: " . htmlspecialchars($response ?: "No response") . "<br>";

// Test 3: Using file_get_contents (alternative)
echo "<h2>3. Testing with file_get_contents</h2>";

$context = stream_context_create([
    'http' => [
        'timeout' => 5
    ]
]);

try {
    $response = @file_get_contents("$python_api_url/health", false, $context);
    if ($response === FALSE) {
        echo "file_get_contents failed<br>";
        $http_status = $http_response_header[0] ?? 'No response';
        echo "Status: $http_status<br>";
    } else {
        echo "Success! Response: " . htmlspecialchars($response) . "<br>";
    }
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "<br>";
}
