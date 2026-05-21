<?php
// includes/config.php

// ERROR REPORTING - UNTUK DEBUG
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// Session start
session_start();

// Application configuration
define('APP_NAME', 'Klasifikasi Kerusakan Jalan');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/fe-daun-ketapang/');

// Python API configuration
define('PYTHON_API_URL', 'http://localhost:5000');
define('PYTHON_API_TIMEOUT', 30); // Reduced timeout

// File upload configuration
define('UPLOAD_MAX_SIZE', 8 * 1024 * 1024); // 8MB
define('UPLOAD_ALLOWED_TYPES', ['jpg', 'jpeg', 'png', 'webp']);
define('UPLOAD_DIR', dirname(__DIR__) . '/assets/uploads/');

// Create upload directory if not exists
if (!file_exists(UPLOAD_DIR)) {
    if (!mkdir(UPLOAD_DIR, 0755, true)) {
        die('Failed to create upload directory: ' . UPLOAD_DIR);
    }
}

// Simple autoloader
spl_autoload_register(function ($class_name) {
    $file = __DIR__ . '/classes/' . $class_name . '.php';
    if (file_exists($file)) {
        include $file;
    }
});

// Set default timezone
date_default_timezone_set('Asia/Jakarta');
