<?php
// includes/functions.php

function sendToPythonAPI($endpoint, $data = [], $isFile = false)
{
    $api_url = "http://localhost:5000";
    $url = $api_url . $endpoint;

    // Debug info
    error_log("🔌 Attempting to connect to: $url");

    $ch = curl_init();

    // Basic curl options
    $curl_options = [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_USERAGENT => 'PHP-Klasifikasi-Daun/1.0'
    ];

    // Handle file upload
    if ($isFile && isset($data['image'])) {
        $curl_options[CURLOPT_POST] = true;
        $curl_options[CURLOPT_POSTFIELDS] = $data;
    }
    // Handle JSON data
    elseif (!empty($data)) {
        $curl_options[CURLOPT_POST] = true;
        $curl_options[CURLOPT_POSTFIELDS] = json_encode($data);
        $curl_options[CURLOPT_HTTPHEADER] = [
            'Content-Type: application/json',
            'Content-Length: ' . strlen(json_encode($data))
        ];
    }
    // GET request for health check
    else {
        $curl_options[CURLOPT_HTTPGET] = true;
    }

    curl_setopt_array($ch, $curl_options);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    // Debug info
    error_log("🔌 API Response - URL: $url, HTTP Code: $http_code, Error: $error");

    curl_close($ch);

    if ($error) {
        error_log("❌ CURL Error: $error");
        return [
            'success' => false,
            'error' => 'Cannot connect to Python API: ' . $error,
            'http_code' => $http_code
        ];
    }

    // Handle non-200 responses
    if ($http_code !== 200) {
        error_log("❌ HTTP Error: $http_code");
        return [
            'success' => false,
            'error' => "API returned HTTP $http_code",
            'http_code' => $http_code,
            'raw_response' => $response
        ];
    }

    $decoded_response = json_decode($response, true);

    return [
        'success' => true,
        'data' => $decoded_response ?: $response,
        'http_code' => $http_code
    ];
}

function validateImage($file)
{
    $errors = [];

    // Check if file was uploaded
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Error uploading file. Code: ' . $file['error'];
        return [false, $errors];
    }

    // Check file size
    if ($file['size'] > UPLOAD_MAX_SIZE) {
        $errors[] = 'File too large. Maximum size: ' . (UPLOAD_MAX_SIZE / 1024 / 1024) . 'MB';
    }

    // Check file type
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileExtension, UPLOAD_ALLOWED_TYPES)) {
        $errors[] = 'Invalid file type. Allowed: ' . implode(', ', UPLOAD_ALLOWED_TYPES);
    }

    // Check MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($mimeType, $allowedMimes)) {
        $errors[] = 'Invalid file format.';
    }

    return [empty($errors), $errors];
}

function generateUnifiedFilename($original_filename)
{
    $timestamp = date('Ymd_His');
    $microtime = explode(' ', microtime())[0];
    // $microtime = substr($microtime, 2, 6);
    $safe_name = preg_replace('/[^a-zA-Z0-9\._-]/', '_', $original_filename);

    // $unified_name = $timestamp . '_' . $microtime . '_' . $safe_name;
    $unified_name = $timestamp . '_' . $safe_name;

    error_log("🎯 Generated Unified Filename: " . $unified_name);
    return $unified_name;
}

function saveUploadedFile($file)
{
    $upload_dir = dirname(__DIR__) . '/assets/uploads/';

    // Create directory if not exists
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // GENERATE UNIFIED FILENAME
    $filename = generateUnifiedFilename($file['name']);
    $filepath = $upload_dir . $filename;

    error_log("💾 Frontend saving as: " . $filename);

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        $public_url = BASE_URL . '/assets/uploads/' . $filename;

        return [
            'success' => true,
            'filename' => $filename,
            'original_name' => $file['name'],
            'filepath' => $filepath,
            'public_url' => $public_url,
            'file_size' => filesize($filepath)
        ];
    }

    return ['success' => false, 'error' => 'Failed to save file'];
}

function getQualityInfo($predictionClass)
{
    if ($predictionClass === 'baiiiiik') {
        return [
            'status' => 'recommended',
            'description' => 'Daun ketapang baiiiiik untuk ikan cupang',
            'characteristics' => [
                'Warna coklat tua merata',
                'Tekstur kering sempurna',
                'Bebas jamur dan bakteri',
                'Bau wangi khas daun kering',
                'Bentuk utuh tidak rusak'
            ],
            'benefits' => [
                'Menurunkan pH air secara alami',
                'Sebagai antibakteri dan antijamur',
                'Mengurangi stres ikan cupang',
                'Mempercantik warna ikan',
                'Sebagai tempat berlindung alami'
            ],
            'usage_tips' => [
                'Rendam dalam air bersih 10 menit sebelum digunakan',
                'Ganti setiap 2-3 minggu sekali',
                'Monitor pH air secara berkala'
            ]
        ];
    } else {
        return [
            'status' => 'not_recommended',
            'description' => 'Daun ketapang tidak disarankan untuk ikan cupang',
            'characteristics' => [
                'Warna tidak merata atau ada bercak hitam',
                'Tekstur lembab/basah',
                'Ada tanda-tanda jamur atau lumut',
                'Daun rusak/sobek/tidak utuh',
                'Bau tidak sedap atau apek'
            ],
            'risks' => [
                'Dapat menimbulkan penyakit pada ikan',
                'Mengotori air akuarium lebih cepat',
                'Tidak memberikan manfaat optimal',
                'Dapat menyebabkan infeksi pada ikan'
            ],
            'recommendations' => [
                'Pilih daun yang kering sempurna',
                'Hindari daun yang berjamur',
                'Simpan di tempat kering dan teduh'
            ]
        ];
    }
}

function formatFileSize($bytes)
{
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);

    return round($bytes, 2) . ' ' . $units[$pow];
}

function addToHistory($predictionData, $imageInfo = null)
{
    if (!isset($_SESSION['prediction_history'])) {
        $_SESSION['prediction_history'] = [];
    }

    // Tambahkan informasi gambar jika ada
    if ($imageInfo) {
        $predictionData['image_info'] = [
            'filename' => $imageInfo['filename'],
            'public_url' => $imageInfo['public_url'] ?? '',
            'member_info' => $predictionData['member_info'] ?? [], // Pastikan ini disimpan
            'file_size' => $imageInfo['file_size'] ?? 0
        ];
    }

    $predictionData['timestamp'] = date('Y-m-d H:i:s');
    $predictionData['id'] = uniqid(); // ID unik untuk setiap prediksi

    $_SESSION['prediction_history'][] = $predictionData;

    // Keep only last 50 predictions
    if (count($_SESSION['prediction_history']) > 50) {
        $_SESSION['prediction_history'] = array_slice($_SESSION['prediction_history'], -50);
    }

    return true;
}

function getHistory()
{
    return $_SESSION['prediction_history'] ?? [];
}

function clearHistory()
{
    $_SESSION['prediction_history'] = [];
    return true;
}
