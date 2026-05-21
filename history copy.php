<?php
// history.php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = "Riwayat Prediksi";
$page_subtitle = "Data hasil analisis kualitas daun ketapang";

$history = getHistory();

// Handle clear history
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_history'])) {
    if (clearHistory()) {
        $success_message = "Riwayat berhasil dihapus!";
        $history = [];
    } else {
        $error_message = "Gagal menghapus riwayat!";
    }
}

// Filter functionality
$filter_quality = $_GET['quality'] ?? 'all';
$filter_confidence = $_GET['confidence'] ?? 'all';

if ($filter_quality !== 'all') {
    $history = array_filter($history, function ($item) use ($filter_quality) {
        return $item['prediction'] === $filter_quality;
    });
}

if ($filter_confidence !== 'all') {
    $history = array_filter($history, function ($item) use ($filter_confidence) {
        return $item['confidence'] >= (float)$filter_confidence;
    });
}

include 'includes/header.php';
?>

<div class="bg-white rounded-lg shadow">
    <!-- Header dengan Filter -->
    <div class="p-6 border-b">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-xl font-semibold">Riwayat Analisis</h2>
                <p class="text-gray-600 mt-1">Total: <?php echo count($history); ?> prediksi</p>
            </div>

            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4 mt-4 lg:mt-0">
                <!-- Filter Quality -->
                <select id="filterQuality" class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <option value="all" <?php echo $filter_quality === 'all' ? 'selected' : ''; ?>>Semua Kualitas</option>
                    <option value="Berkualitas Baik" <?php echo $filter_quality === 'Berkualitas Baik' ? 'selected' : ''; ?>>Kualitas Baik</option>
                    <option value="Berkualitas Buruk" <?php echo $filter_quality === 'Berkualitas Buruk' ? 'selected' : ''; ?>>Kualitas Buruk</option>
                </select>

                <!-- Filter Confidence -->
                <select id="filterConfidence" class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <option value="all" <?php echo $filter_confidence === 'all' ? 'selected' : ''; ?>>Semua Confidence</option>
                    <option value="90" <?php echo $filter_confidence === '90' ? 'selected' : ''; ?>>≥ 90%</option>
                    <option value="80" <?php echo $filter_confidence === '80' ? 'selected' : ''; ?>>≥ 80%</option>
                    <option value="70" <?php echo $filter_confidence === '70' ? 'selected' : ''; ?>>≥ 70%</option>
                    <option value="60" <?php echo $filter_confidence === '60' ? 'selected' : ''; ?>>≥ 60%</option>
                </select>

                <!-- Clear History Button -->
                <?php if (!empty($history)): ?>
                    <form method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus semua riwayat?')">
                        <button type="submit" name="clear_history" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center">
                            <i class="fas fa-trash mr-2"></i>Hapus Riwayat
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Success/Error Messages -->
        <?php if (isset($success_message)): ?>
            <div class="mt-4 p-3 bg-green-50 border border-green-200 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span class="text-green-800"><?php echo $success_message; ?></span>
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                    <span class="text-red-800"><?php echo $error_message; ?></span>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- History List -->
    <div class="p-6">
        <?php if (!empty($history)): ?>
            <div class="space-y-4">
                <?php
                // Reverse array untuk menampilkan yang terbaru pertama
                $reversed_history = array_reverse($history);
                foreach ($reversed_history as $index => $prediction):
                    $hasImage = isset($prediction['image_info']) && !empty($prediction['image_info']['public_url']);
                    $imageUrl = $hasImage ? $prediction['image_info']['public_url'] : '';
                ?>
                    <div class="border rounded-lg p-4 <?php echo $prediction['prediction'] === 'Berkualitas Baik' ? 'quality-good' : 'quality-bad'; ?>">
                        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between">
                            <!-- Left Side: Image and Basic Info -->
                            <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4 flex-1">
                                <!-- Image Preview -->
                                <?php if ($hasImage): ?>
                                    <div class="flex-shrink-0">
                                        <div class="w-24 h-24 rounded-lg border border-gray-200 overflow-hidden bg-gray-50">
                                            <img src="<?php echo $imageUrl; ?>"
                                                alt="Gambar daun ketapang"
                                                class="w-full h-full object-cover cursor-pointer hover:opacity-90 transition"
                                                onclick="showImageModal('<?php echo $imageUrl; ?>')">
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1 text-center truncate">
                                            <?php echo $prediction['image_info']['filename'] ?? 'image.jpg'; ?>
                                        </p>
                                    </div>
                                <?php else: ?>
                                    <div class="flex-shrink-0">
                                        <div class="w-24 h-24 rounded-lg border border-gray-200 bg-gray-100 flex items-center justify-center">
                                            <i class="fas fa-image text-gray-400 text-2xl"></i>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1 text-center">No image</p>
                                    </div>
                                <?php endif; ?>

                                <!-- Prediction Info -->
                                <div class="flex-1">
                                    <div class="flex items-start space-x-3">
                                        <div class="flex-shrink-0 w-10 h-10 rounded-full <?php echo $prediction['prediction'] === 'Berkualitas Baik' ? 'bg-green-100' : 'bg-red-100'; ?> flex items-center justify-center">
                                            <i class="fas <?php echo $prediction['prediction'] === 'Berkualitas Baik' ? 'fa-check text-green-600' : 'fa-times text-red-600'; ?>"></i>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-lg <?php echo $prediction['prediction'] === 'Berkualitas Baik' ? 'text-green-800' : 'text-red-800'; ?>">
                                                <?php echo $prediction['prediction']; ?>
                                            </h3>
                                            <div class="flex flex-wrap items-center gap-4 mt-2">
                                                <p class="text-gray-600 text-sm">
                                                    <i class="fas fa-chart-line mr-1"></i>
                                                    Confidence: <span class="font-medium"><?php echo $prediction['confidence']; ?>%</span>
                                                </p>
                                                <p class="text-gray-500 text-sm">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    <?php
                                                    $timestamp = strtotime($prediction['timestamp']);
                                                    echo date('d M Y H:i', $timestamp);
                                                    ?>
                                                </p>
                                                <?php if ($hasImage && isset($prediction['image_info']['file_size'])): ?>
                                                    <p class="text-gray-500 text-sm">
                                                        <i class="fas fa-file-image mr-1"></i>
                                                        <?php echo formatFileSize($prediction['image_info']['file_size']); ?>
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Quick Characteristics -->
                                    <div class="mt-3 pt-3 border-t border-gray-200">
                                        <p class="text-sm text-gray-600 mb-2">Ciri-ciri:</p>
                                        <div class="flex flex-wrap gap-1">
                                            <?php
                                            $characteristics = array_slice($prediction['quality_info']['characteristics'] ?? [], 0, 3);
                                            foreach ($characteristics as $char):
                                            ?>
                                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">
                                                    <?php echo $char; ?>
                                                </span>
                                            <?php endforeach; ?>
                                            <?php if (count($prediction['quality_info']['characteristics'] ?? []) > 3): ?>
                                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-500 rounded text-xs">
                                                    +<?php echo count($prediction['quality_info']['characteristics'] ?? []) - 3; ?> more
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex space-x-2 mt-4 lg:mt-0 lg:ml-4">
                                <button type="button"
                                    onclick="showPredictionDetails(<?php echo htmlspecialchars(json_encode($prediction)); ?>)"
                                    class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center text-sm">
                                    <i class="fas fa-eye mr-1"></i>Detail
                                </button>
                                <?php if ($hasImage): ?>
                                    <button type="button"
                                        onclick="showImageModal('<?php echo $imageUrl; ?>')"
                                        class="px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition flex items-center text-sm">
                                        <i class="fas fa-expand mr-1"></i>Gambar
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-12">
                <i class="fas fa-history text-4xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada riwayat prediksi</h3>
                <p class="text-gray-600 mb-6">Lakukan analisis gambar daun ketapang terlebih dahulu</p>
                <a href="<?php echo BASE_URL; ?>/predict.php"
                    class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <i class="fas fa-upload mr-2"></i>Mulai Prediksi
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Statistics Card -->
<?php if (!empty($history)): ?>
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Predictions -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Prediksi</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo count($history); ?></p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="fas fa-chart-bar text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Good Quality Percentage -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Kualitas Baik</p>
                    <p class="text-2xl font-bold text-gray-900">
                        <?php
                        $good_count = count(array_filter($history, function ($item) {
                            return $item['prediction'] === 'Berkualitas Baik';
                        }));
                        echo $good_count;
                        ?>
                    </p>
                    <p class="text-sm text-gray-500">
                        <?php echo count($history) > 0 ? round(($good_count / count($history)) * 100, 1) : 0; ?>%
                    </p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Average Confidence -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Rata-rata Confidence</p>
                    <p class="text-2xl font-bold text-gray-900">
                        <?php
                        $avg_confidence = array_sum(array_column($history, 'confidence')) / count($history);
                        echo round($avg_confidence, 1) . '%';
                        ?>
                    </p>
                </div>
                <div class="p-3 bg-purple-100 rounded-full">
                    <i class="fas fa-bullseye text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Prediction Details Modal -->
<div id="predictionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <!-- Modal Header -->
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold">Detail Prediksi</h3>
                <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Modal Content -->
            <div id="modalContent">
                <!-- Content will be loaded by JavaScript -->
            </div>

            <!-- Modal Footer -->
            <div class="mt-6 flex justify-end">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Image Preview Modal -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-90 flex items-center justify-center p-4 z-50 hidden">
    <div class="max-w-4xl max-h-full w-full">
        <div class="bg-white rounded-lg shadow-xl overflow-hidden">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-4 border-b">
                <h3 class="text-lg font-semibold">Preview Gambar</h3>
                <button type="button" onclick="closeImageModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="p-4 max-h-96 overflow-auto">
                <img id="modalImage" src="" alt="Gambar daun ketapang" class="w-full h-auto object-contain max-h-80">
            </div>

            <!-- Modal Footer -->
            <div class="flex justify-between items-center p-4 border-t bg-gray-50">
                <div class="text-sm text-gray-600">
                    <span id="imageInfo">Gambar daun ketapang</span>
                </div>
                <div class="flex space-x-2">
                    <button type="button" onclick="downloadImage()" class="px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm">
                        <i class="fas fa-download mr-1"></i>Download
                    </button>
                    <button type="button" onclick="closeImageModal()" class="px-3 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition text-sm">
                        <i class="fas fa-times mr-1"></i>Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$custom_js = "
// Filter functionality
document.getElementById('filterQuality').addEventListener('change', function() {
    applyFilters();
});

document.getElementById('filterConfidence').addEventListener('change', function() {
    applyFilters();
});

function applyFilters() {
    const quality = document.getElementById('filterQuality').value;
    const confidence = document.getElementById('filterConfidence').value;
    
    const url = new URL(window.location);
    url.searchParams.set('quality', quality);
    url.searchParams.set('confidence', confidence);
    
    window.location.href = url.toString();
}
    
// Image Modal functionality
function showImageModal(imageUrl) {
    const modal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const imageInfo = document.getElementById('imageInfo');
    
    modalImage.src = imageUrl;
    imageInfo.textContent = 'Gambar daun ketapang - ' + new URL(imageUrl).pathname.split('/').pop();
    
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeImageModal() {
    const modal = document.getElementById('imageModal');
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto';
}

function downloadImage() {
    const modalImage = document.getElementById('modalImage');
    const link = document.createElement('a');
    link.href = modalImage.src;
    link.download = 'daun_ketapang_' + new Date().getTime() + '.jpg';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Close image modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeImageModal();
    }
});

// Close image modal on outside click
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeImageModal();
    }
});

// Modal functionality
function showPredictionDetails(prediction) {
    const modal = document.getElementById('predictionModal');
    const content = document.getElementById('modalContent');
    
    const isGoodQuality = prediction.prediction === 'Berkualitas Baik';
    const qualityClass = isGoodQuality ? 'quality-good' : 'quality-bad';
    const qualityColor = isGoodQuality ? 'green' : 'red';
    
    content.innerHTML = `
        <div class='space-y-6'>
            <!-- Prediction Result -->
            <div class='p-4 rounded-lg border-2 \${qualityClass}'>
                <div class='flex items-center justify-between mb-3'>
                    <h4 class='text-lg font-semibold'>\${prediction.prediction}</h4>
                    <span class='text-2xl font-bold text-\${qualityColor}-600'>\${prediction.confidence}%</span>
                </div>
                <p class='text-gray-600'>\${prediction.quality_info.description}</p>
            </div>
            
            <!-- Characteristics -->
            <div class='bg-gray-50 p-4 rounded-lg'>
                <h4 class='font-semibold text-gray-800 mb-3 flex items-center'>
                    <i class='fas fa-list-ul mr-2 text-\${qualityColor}-600'></i>Ciri-ciri:
                </h4>
                <ul class='space-y-2'>
                    \${prediction.quality_info.characteristics.map(char => `
                        <li class='flex items-start'>
                            <i class='fas fa-check-circle text-\${qualityColor}-500 mt-1 mr-2 flex-shrink-0'></i>
                            <span class='text-gray-700'>\${char}</span>
                        </li>
                    `).join('')}
                </ul>
            </div>
            
            <!-- Benefits/Risks -->
            <div class='bg-gray-50 p-4 rounded-lg'>
                <h4 class='font-semibold text-gray-800 mb-3 flex items-center'>
                    <i class='fas \${isGoodQuality ? 'fa-thumbs-up' : 'fa-exclamation-triangle'} mr-2 text-\${qualityColor}-600'></i>
                    \${isGoodQuality ? 'Manfaat:' : 'Risiko:'}
                </h4>
                <ul class='space-y-2'>
                    \${(isGoodQuality ? prediction.quality_info.benefits : prediction.quality_info.risks).map(item => `
                        <li class='flex items-start'>
                            <i class='fas \${isGoodQuality ? 'fa-plus' : 'fa-minus'} text-\${qualityColor}-500 mt-1 mr-2 flex-shrink-0'></i>
                            <span class='text-gray-700'>\${item}</span>
                        </li>
                    `).join('')}
                </ul>
            </div>
            
            <!-- Timestamp -->
            <div class='bg-gray-50 p-4 rounded-lg'>
                <h4 class='font-semibold text-gray-800 mb-2 flex items-center'>
                    <i class='fas fa-info-circle mr-2 text-\${qualityColor}-600'></i>Informasi:
                </h4>
                <p class='text-gray-700 text-sm'>
                    <i class='fas fa-clock mr-1'></i>Waktu analisis: \${prediction.timestamp}
                </p>
                \${prediction.filename ? `
                <p class='text-gray-700 text-sm mt-1'>
                    <i class='fas fa-file-image mr-1'></i>File: \${prediction.filename}
                </p>
                ` : ''}
            </div>
        </div>
    `;
    
    modal.classList.remove('hidden');
}

function closeModal() {
    document.getElementById('predictionModal').classList.add('hidden');
}

// Close modal on outside click
document.getElementById('predictionModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
";

include 'includes/footer.php';
?>