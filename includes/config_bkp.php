<?php
// includes/config.php

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session start
session_start();

// Application configuration
define('APP_NAME', 'Klasifikasi Daun Ketapang');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/php-frontend');

// Python API configuration
define('PYTHON_API_URL', 'http://localhost:5000');
define('PYTHON_API_TIMEOUT', 60);

// File upload configuration
define('UPLOAD_MAX_SIZE', 8 * 1024 * 1024); // 8MB
define('UPLOAD_ALLOWED_TYPES', ['jpg', 'jpeg', 'png', 'webp']);
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');

// Database configuration (jika menggunakan database)
define('DB_HOST', 'localhost');
define('DB_NAME', 'klasifikasi_daun');
define('DB_USER', 'root');
define('DB_PASS', '');

// Create upload directory if not exists
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// Autoload classes (jika ada)
spl_autoload_register(function ($class_name) {
    include 'classes/' . $class_name . '.php';
});
