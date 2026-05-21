<?php
// test_api.php - TEST PYTHON API CONNECTION

error_reporting(E_ALL);
ini_set('display_errors', 1);

function testPythonAPI($url)
{
    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    curl_close($ch);

    return [
        'http_code' => $http_code,
        'response' => $response,
        'error' => $error,
        'success' => $http_code === 200
    ];
}

$api_url = 'http://localhost:5000';
$health_result = testPythonAPI($api_url . '/health');
$home_result = testPythonAPI($api_url . '/');

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test API Connection</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">🔌 Test Python API Connection</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Health Endpoint -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">/health Endpoint</h2>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span>Status:</span>
                        <span class="<?php echo $health_result['success'] ? 'text-green-600' : 'text-red-600'; ?> font-semibold">
                            <?php echo $health_result['success'] ? '✅ Connected' : '❌ Failed'; ?>
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span>HTTP Code:</span>
                        <span><?php echo $health_result['http_code']; ?></span>
                    </div>
                    <?php if ($health_result['error']): ?>
                        <div class="flex justify-between">
                            <span>Error:</span>
                            <span class="text-red-600"><?php echo $health_result['error']; ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ($health_result['response']): ?>
                        <div class="mt-3 p-2 bg-gray-100 rounded text-sm">
                            <strong>Response:</strong><br>
                            <pre><?php echo htmlspecialchars($health_result['response']); ?></pre>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Home Endpoint -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">/ (Home) Endpoint</h2>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span>Status:</span>
                        <span class="<?php echo $home_result['success'] ? 'text-green-600' : 'text-red-600'; ?> font-semibold">
                            <?php echo $home_result['success'] ? '✅ Connected' : '❌ Failed'; ?>
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span>HTTP Code:</span>
                        <span><?php echo $home_result['http_code']; ?></span>
                    </div>
                    <?php if ($home_result['error']): ?>
                        <div class="flex justify-between">
                            <span>Error:</span>
                            <span class="text-red-600"><?php echo $home_result['error']; ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Connection Instructions -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mt-6">
            <h3 class="font-semibold text-yellow-800 mb-2">⚠️ Jika API Tidak Terhubung:</h3>
            <ol class="list-decimal list-inside text-yellow-700 space-y-1">
                <li>Pastikan Python backend berjalan: <code>python3 app.py</code></li>
                <li>Check URL API: <code><?php echo $api_url; ?></code></li>
                <li>Pastikan tidak ada firewall yang memblokir port 5000</li>
                <li>Test dengan curl: <code>curl <?php echo $api_url; ?>/health</code></li>
            </ol>
        </div>

        <div class="mt-6">
            <a href="index_simple.php" class="text-blue-600 hover:underline">← Kembali ke Debug Page</a>
        </div>
    </div>
</body>

</html>