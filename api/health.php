<?php
// api/health.php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: ' . BASE_URL);
header('Access-Control-Allow-Methods: GET, POST');

// Simple health check endpoint
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $health_response = sendToPythonAPI('/health', [], false);

        if ($health_response['success']) {
            echo json_encode([
                'status' => 'healthy',
                'timestamp' => date('c'),
                'api_connected' => true,
                'api_data' => $health_response['data']
            ]);
        } else {
            echo json_encode([
                'status' => 'degraded',
                'timestamp' => date('c'),
                'api_connected' => false,
                'error' => $health_response['error'] ?? 'Unknown error'
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'timestamp' => date('c'),
            'api_connected' => false,
            'error' => $e->getMessage()
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
