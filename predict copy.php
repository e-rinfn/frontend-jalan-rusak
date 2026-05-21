<?php
// predict.php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = "Prediksi Kualitas";
$page_subtitle = "Analisis gambar daun ketapang menggunakan AI";

$prediction_result = null;
$errors = [];
$success_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['leaf_image']) && $_FILES['leaf_image']['error'] === UPLOAD_ERR_OK) {

        // Validate image
        list($isValid, $validationErrors) = validateImage($_FILES['leaf_image']);

        if ($isValid) {
            // Save uploaded file
            $fileSaveResult = saveUploadedFile($_FILES['leaf_image']);

            if ($fileSaveResult['success']) {
                // Prepare file for Python API
                $file_path = $fileSaveResult['filepath'];

                // Send to Python API for prediction
                $postData = [
                    'image' => new CURLFile($file_path, $_FILES['leaf_image']['type'], $_FILES['leaf_image']['name'])
                ];

                $apiResponse = sendToPythonAPI('/predict', $postData, true);

                if ($apiResponse['success']) {
                    $prediction_result = $apiResponse['data'];

                    // Simpan info gambar untuk history
                    $imageInfo = [
                        'filename' => $fileSaveResult['filename'],
                        'public_url' => $fileSaveResult['public_url'],
                        'file_size' => $_FILES['leaf_image']['size']
                    ];

                    // Add to session history dengan info gambar
                    addToHistory($prediction_result, $imageInfo);

                    $success_message = 'Analisis berhasil dilakukan!';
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
        $errors[] = 'Silakan pilih gambar yang valid';
    }
}

include 'includes/header.php';
?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Upload Form -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Upload Gambar Daun Ketapang</h2>

        <!-- Error Messages -->
        <?php if (!empty($errors)): ?>
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                    <span class="text-red-800 font-medium">Terjadi Kesalahan:</span>
                </div>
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
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span class="text-green-800 font-medium"><?php echo $success_message; ?></span>
                </div>
            </div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" id="uploadForm" class="space-y-6">
            <!-- File Input -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Gambar:</label>
                <div class="flex items-center justify-center w-full">
                    <label for="leaf_image" class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:border-green-500 transition">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <i class="fas fa-cloud-upload-alt text-gray-400 text-2xl mb-2"></i>
                            <p class="text-sm text-gray-500">Klik untuk upload gambar</p>
                            <p class="text-xs text-gray-400">JPG, PNG, WebP (Max 8MB)</p>
                        </div>
                        <input id="leaf_image" name="leaf_image" type="file" class="hidden" accept="image/*" />
                    </label>
                </div>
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
                class="w-full flex items-center justify-center px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition">
                <i class="fas fa-search mr-2"></i>
                <span id="submitText">Analisis Kualitas</span>
                <div id="loadingSpinner" class="hidden ml-2">
                    <div class="animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></div>
                </div>
            </button>
        </form>

        <!-- Upload Tips -->
        <div class="mt-6 p-4 bg-blue-50 rounded-lg">
            <h3 class="font-medium text-blue-800 mb-2">
                <i class="fas fa-lightbulb mr-1"></i>Tips Upload Gambar:
            </h3>
            <ul class="text-sm text-blue-700 list-disc list-inside space-y-1">
                <li>Gunakan gambar dengan pencahayaan yang baik</li>
                <li>Pastikan daun terlihat jelas dan utuh</li>
                <li>Hindari gambar yang blur atau gelap</li>
                <li>Format yang didukung: JPG, PNG, WebP</li>
            </ul>
        </div>
    </div>

    <!-- Results Section -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Hasil Analisis</h2>

        <?php if ($prediction_result): ?>
            <div class="space-y-6">
                <!-- Prediction Result -->
                <div class="p-4 rounded-lg border-2 <?php echo $prediction_result['prediction'] === 'Berkualitas Baik' ? 'quality-good border-green-500' : 'quality-bad border-red-500'; ?>">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-semibold"><?php echo $prediction_result['prediction']; ?></h3>
                        <span class="text-2xl font-bold <?php echo $prediction_result['prediction'] === 'Berkualitas Baik' ? 'text-green-600' : 'text-red-600'; ?>">
                            <?php echo $prediction_result['confidence']; ?>%
                        </span>
                    </div>
                    <p class="text-gray-600"><?php echo $prediction_result['quality_info']['description']; ?></p>
                </div>

                <!-- Characteristics -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-list-ul mr-2 text-green-600"></i>Ciri-ciri:
                    </h4>
                    <ul class="space-y-2">
                        <?php foreach ($prediction_result['quality_info']['characteristics'] as $characteristic): ?>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2 flex-shrink-0"></i>
                                <span class="text-gray-700"><?php echo $characteristic; ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Benefits/Risks -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-gray-800 mb-3 flex items-center">
                        <i class="fas <?php echo $prediction_result['prediction'] === 'Berkualitas Baik' ? 'fa-thumbs-up text-green-600' : 'fa-exclamation-triangle text-red-600'; ?> mr-2"></i>
                        <?php echo $prediction_result['prediction'] === 'Berkualitas Baik' ? 'Manfaat:' : 'Risiko:'; ?>
                    </h4>
                    <ul class="space-y-2">
                        <?php
                        $items = $prediction_result['prediction'] === 'Berkualitas Baik'
                            ? $prediction_result['quality_info']['benefits']
                            : $prediction_result['quality_info']['risks'];
                        ?>
                        <?php foreach ($items as $item): ?>
                            <li class="flex items-start">
                                <i class="fas <?php echo $prediction_result['prediction'] === 'Berkualitas Baik' ? 'fa-plus text-green-500' : 'fa-minus text-red-500'; ?> mt-1 mr-2 flex-shrink-0"></i>
                                <span class="text-gray-700"><?php echo $item; ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Usage Tips -->
                <?php if ($prediction_result['prediction'] === 'Berkualitas Baik' && isset($prediction_result['quality_info']['usage_tips'])): ?>
                    <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                        <h4 class="font-semibold text-green-800 mb-3 flex items-center">
                            <i class="fas fa-tips mr-2"></i>Tips Penggunaan:
                        </h4>
                        <ul class="space-y-2">
                            <?php foreach ($prediction_result['quality_info']['usage_tips'] as $tip): ?>
                                <li class="flex items-start">
                                    <i class="fas fa-check text-green-500 mt-1 mr-2 flex-shrink-0"></i>
                                    <span class="text-green-700"><?php echo $tip; ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-12 text-gray-500">
                <i class="fas fa-leaf text-4xl mb-3 text-gray-300"></i>
                <p>Upload gambar daun ketapang untuk melihat hasil analisis</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$custom_js = "
// Image preview functionality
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

// Form submission loading state
document.getElementById('uploadForm').addEventListener('submit', function() {
    const submitText = document.getElementById('submitText');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const submitButton = this.querySelector('button[type=\"submit\"]');
    
    submitText.textContent = 'Menganalisis...';
    loadingSpinner.classList.remove('hidden');
    submitButton.disabled = true;
});
";

include 'includes/footer.php';
?>