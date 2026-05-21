<?php
// test_upload.php - SIMPLE UPLOAD TEST

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

$base_url = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);
$base_url = rtrim($base_url, '/');

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['test_image'])) {
    $upload_dir = __DIR__ . '/assets/uploads/';

    // Create directory if not exists
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $file = $_FILES['test_image'];

    if ($file['error'] === UPLOAD_ERR_OK) {
        $filename = uniqid() . '_' . $file['name'];
        $filepath = $upload_dir . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            $message = "✅ File berhasil diupload: " . $filename;
            $message_type = 'success';
        } else {
            $message = "❌ Gagal menyimpan file";
            $message_type = 'error';
        }
    } else {
        $message = "❌ Error upload: " . $file['error'];
        $message_type = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Upload</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">🧪 Test File Upload</h1>

        <?php if ($message): ?>
            <div class="p-4 mb-6 rounded <?php echo $message_type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-lg shadow p-6 max-w-md">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Pilih gambar:</label>
                    <input type="file" name="test_image" accept="image/*" class="w-full p-2 border rounded">
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                    Test Upload
                </button>
            </form>
        </div>

        <div class="mt-6">
            <a href="index_simple.php" class="text-blue-600 hover:underline">← Kembali ke Debug Page</a>
        </div>
    </div>
</body>

</html>