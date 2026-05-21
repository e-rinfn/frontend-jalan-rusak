<?php
// predict.php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = "Prediksi Kerusakan Jalan";
$page_subtitle = "Analisis gambar jalan menggunakan AI - 7 Kelas Kerusakan Jalan";

$prediction_result = null;
$errors = [];
$success_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['leaf_image']) && $_FILES['leaf_image']['error'] === UPLOAD_ERR_OK) {

        // Validate image
        list($isValid, $validationErrors) = validateImage($_FILES['leaf_image']);

        if ($isValid) {
            // Save image
            $fileSaveResult = saveUploadedFile($_FILES['leaf_image']);

            if ($fileSaveResult['success']) {

                $file_path = $fileSaveResult['filepath'];

                // Send to Python API
                $postData = [
                    'image' => new CURLFile($file_path, $_FILES['leaf_image']['type'], $_FILES['leaf_image']['name'])
                ];

                $apiResponse = sendToPythonAPI('/predict', $postData, true);

                if ($apiResponse['success']) {
                    $prediction_result = $apiResponse['data'];

                    // Save to history
                    $imageInfo = [
                        'filename' => $fileSaveResult['filename'],
                        'public_url' => $fileSaveResult['public_url'],
                        'file_size' => $_FILES['leaf_image']['size']
                    ];

                    addToHistory($prediction_result, $imageInfo);

                    $success_message = 'Analisis berhasil! Berikut identifikasi kerusakan jalan.';
                } else {
                    $errors[] = 'Gagal terhubung ke server AI: ' . ($apiResponse['error'] ?? 'Unknown error');
                }
            } else {
                $errors[] = $fileSaveResult['error'];
            }
        } else {
            $errors = $validationErrors;
        }
    } else {
        $errors[] = 'Silakan pilih gambar jalan yang valid.';
    }
}

include 'includes/header.php';
?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

    <!-- Upload Form -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Upload Foto Kerusakan Jalan</h2>

        <!-- Error Messages -->
        <?php if (!empty($errors)): ?>
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <span class="text-red-800 font-medium">Terjadi Kesalahan:</span>
                <ul class="list-disc list-inside mt-2 text-red-700">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Success Message -->
        <?php if ($success_message): ?>
            <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                <span class="text-green-800 font-medium"><?php echo $success_message; ?></span>
            </div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" id="uploadForm" class="space-y-6">
            <!-- File Input -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Foto:</label>
                <label for="leaf_image"
                    class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:border-green-500 transition">
                    <i class="fas fa-cloud-upload-alt text-gray-400 text-2xl mb-2"></i>
                    <p class="text-sm text-gray-500">Klik untuk upload foto</p>
                    <p class="text-xs text-gray-400">JPG, PNG, WebP (Max 8MB)</p>
                    <input id="leaf_image" name="leaf_image" type="file" class="hidden" accept="image/*" />
                </label>
            </div>

            <!-- Image Preview -->
            <div id="imagePreviewContainer" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-2">Preview:</label>
                <div class="border rounded-lg p-4 bg-gray-50">
                    <img id="imagePreview" class="max-w-full h-48 object-contain mx-auto">
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full flex items-center justify-center px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:ring-2 focus:ring-green-500 transition">
                <i class="fas fa-search mr-2"></i>
                <span id="submitText">Analisis Kerusakan Jalan</span>
                <div id="loadingSpinner" class="hidden ml-2">
                    <div class="animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></div>
                </div>
            </button>
        </form>

        <!-- Tips -->
        <div class="mt-6 p-4 bg-blue-50 rounded-lg">
            <h3 class="font-medium text-blue-800 mb-2">
                <i class="fas fa-lightbulb mr-1"></i> Tips Upload Foto:
            </h3>
            <ul class="text-sm text-blue-700 list-disc list-inside">
                <li>Gunakan foto jalan yang jelas</li>
                <li>Hindari background terlalu gelap</li>
                <li>Pencahayaan harus terang</li>
                <li>Gunakan foto 1 lokasi saja</li>
            </ul>
        </div>
    </div>

    <!-- Results -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Hasil Identifikasi</h2>

        <?php if ($prediction_result): ?>
            <div class="space-y-6">

                <!-- Class Name + Confidence -->
                <div class="p-4 rounded-lg border-2 border-green-500">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-semibold capitalize">
                            <?php echo $prediction_result['class_name']['name']; ?>
                        </h3>
                        <span class="text-2xl font-bold text-green-600">
                            <?php echo $prediction_result['confidence']; ?>%
                        </span>
                    </div>

                    <p class="text-gray-600">
                        <?php echo $prediction_result['class_name']['description'] ?? 'Tidak ada deskripsi.'; ?>
                    </p>
                </div>

                <!-- Characteristics -->
                <?php if (!empty($prediction_result['class_name']['characteristics'])): ?>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-800 mb-3">
                            <i class="fas fa-list-ul mr-2 text-green-600"></i>Ciri-ciri Kelas:
                        </h4>

                        <ul class="space-y-2">
                            <?php foreach ($prediction_result['class_name']['characteristics'] as $c): ?>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                    <span><?php echo $c; ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Fun Facts / Extra Info -->
                <?php if (!empty($prediction_result['class_name']['funfacts'])): ?>
                    <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                        <h4 class="font-semibold text-yellow-800 mb-3">
                            <i class="fas fa-star mr-2"></i>Fun Facts:
                        </h4>

                        <ul class="space-y-2">
                            <?php foreach ($prediction_result['class_name']['funfacts'] as $f): ?>
                                <li class="flex items-start">
                                    <i class="fas fa-star text-yellow-500 mt-1 mr-2"></i>
                                    <span><?php echo $f; ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

            </div>
        <?php else: ?>
            <div class="text-center py-12 text-gray-500">
                <i class="fas fa-user-circle text-4xl mb-3 text-gray-300"></i>
                <p>Upload foto untuk melihat prediksi Kerusakan Jalan</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$custom_js = "
// Preview Image
document.getElementById('leaf_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const previewContainer = document.getElementById('imagePreviewContainer');
    const preview = document.getElementById('imagePreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    } else {
        previewContainer.classList.add('hidden');
    }
});

// Loading State
document.getElementById('uploadForm').addEventListener('submit', function() {
    document.getElementById('submitText').textContent = 'Menganalisis...';
    document.getElementById('loadingSpinner').classList.remove('hidden');
});
";

include 'includes/footer.php';
?>