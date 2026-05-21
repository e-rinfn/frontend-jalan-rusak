<?php
// index_simple.php - SIMPLE VERSION FOR DEBUGGING

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

session_start();

// Simple configuration
$base_url = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);
$base_url = rtrim($base_url, '/');

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klasifikasi Kerusakan Jalan - Debug</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-center text-green-800 mb-8">
            🍃 Klasifikasi Kerusakan Jalan
        </h1>

        <!-- Debug Information -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-semibold mb-4">🔧 Debug Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <h3 class="font-semibold">PHP Information:</h3>
                    <ul class="text-sm">
                        <li>PHP Version: <?php echo phpversion(); ?></li>
                        <li>Server: <?php echo $_SERVER['SERVER_SOFTWARE']; ?></li>
                        <li>Document Root: <?php echo $_SERVER['DOCUMENT_ROOT']; ?></li>
                        <li>Current Dir: <?php echo __DIR__; ?></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold">System Checks:</h3>
                    <ul class="text-sm">
                        <li>Session: <?php echo session_status() === PHP_SESSION_ACTIVE ? '✅ Active' : '❌ Inactive'; ?></li>
                        <li>cURL: <?php echo function_exists('curl_version') ? '✅ Enabled' : '❌ Disabled'; ?></li>
                        <li>File Uploads: <?php echo ini_get('file_uploads') ? '✅ Enabled' : '❌ Disabled'; ?></li>
                        <li>Upload Max Size: <?php echo ini_get('upload_max_filesize'); ?></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Test Links -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">🧪 Test Pages</h2>
            <div class="flex space-x-4">
                <a href="index.php" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Original Index
                </a>
                <a href="test_upload.php" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    Test Upload
                </a>
                <a href="test_api.php" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">
                    Test API
                </a>
            </div>
        </div>

        <!-- Directory Structure Check -->
        <div class="bg-white rounded-lg shadow p-6 mt-6">
            <h2 class="text-xl font-semibold mb-4">📁 Directory Check</h2>
            <?php
            $directories = [
                'assets/uploads' => 'Upload Directory',
                'includes' => 'Includes Directory',
                'assets/css' => 'CSS Directory',
                'assets/js' => 'JS Directory'
            ];

            foreach ($directories as $dir => $desc) {
                $full_path = __DIR__ . '/' . $dir;
                $exists = file_exists($full_path);
                $writable = is_writable($full_path);

                echo "<div class='flex items-center mb-2'>";
                echo "<span class='w-48 font-medium'>$desc:</span>";
                echo "<span class='" . ($exists ? 'text-green-600' : 'text-red-600') . "'>";
                echo $exists ? '✅ Exists' : '❌ Missing';
                echo "</span>";
                if ($exists) {
                    echo "<span class='ml-4 " . ($writable ? 'text-green-600' : 'text-red-600') . "'>";
                    echo $writable ? '(Writable)' : '(Not Writable)';
                    echo "</span>";
                }
                echo "</div>";
            }
            ?>
        </div>
    </div>
</body>

</html>