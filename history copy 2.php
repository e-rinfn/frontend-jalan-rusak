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
                    <option value="all" <?= $filter_quality === 'all' ? 'selected' : ''; ?>>Semua Kualitas</option>
                    <option value="Berkualitas Baik" <?= $filter_quality === 'Berkualitas Baik' ? 'selected' : ''; ?>>Kualitas Baik</option>
                    <option value="Berkualitas Buruk" <?= $filter_quality === 'Berkualitas Buruk' ? 'selected' : ''; ?>>Kualitas Buruk</option>
                </select>

                <!-- Filter Confidence -->
                <select id="filterConfidence" class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <option value="all" <?= $filter_confidence === 'all' ? 'selected' : ''; ?>>Semua Confidence</option>
                    <?php foreach ([90, 80, 70, 60] as $level): ?>
                        <option value="<?= $level ?>" <?= $filter_confidence === (string)$level ? 'selected' : ''; ?>>≥ <?= $level ?>%</option>
                    <?php endforeach; ?>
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
            <div class="mt-4 p-3 bg-green-50 border border-green-200 rounded-lg flex items-center text-green-800">
                <i class="fas fa-check-circle text-green-500 mr-2"></i><?= $success_message; ?>
            </div>
        <?php elseif (isset($error_message)): ?>
            <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg flex items-center text-red-800">
                <i class="fas fa-exclamation-circle text-red-500 mr-2"></i><?= $error_message; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- History List -->
    <div class="p-6">
        <?php if (!empty($history)): ?>
            <div class="space-y-4">
                <?php foreach (array_reverse($history) as $prediction): ?>
                    <div class="border rounded-lg p-4 <?= $prediction['prediction'] === 'Berkualitas Baik' ? 'quality-good' : 'quality-bad'; ?>">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0 w-12 h-12 rounded-full <?= $prediction['prediction'] === 'Berkualitas Baik' ? 'bg-green-100' : 'bg-red-100'; ?> flex items-center justify-center">
                                    <i class="fas <?= $prediction['prediction'] === 'Berkualitas Baik' ? 'fa-check text-green-600' : 'fa-times text-red-600'; ?>"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-lg <?= $prediction['prediction'] === 'Berkualitas Baik' ? 'text-green-800' : 'text-red-800'; ?>">
                                        <?= $prediction['prediction']; ?>
                                    </h3>
                                    <p class="text-gray-600 text-sm mt-1">
                                        Confidence: <span class="font-medium"><?= $prediction['confidence']; ?>%</span>
                                    </p>
                                    <p class="text-gray-500 text-xs mt-1">
                                        <i class="fas fa-clock mr-1"></i><?= date('d M Y H:i', strtotime($prediction['timestamp'])); ?>
                                    </p>
                                </div>
                            </div>

                            <div class="flex space-x-2 mt-4 lg:mt-0">
                                <button type="button"
                                    onclick='showPredictionDetails(<?= json_encode($prediction); ?>)'
                                    class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center text-sm">
                                    <i class="fas fa-eye mr-1"></i>Detail
                                </button>
                            </div>
                        </div>

                        <!-- Quick Characteristics -->
                        <div class="mt-3 pt-3 border-t border-gray-200">
                            <p class="text-sm text-gray-600 mb-2">Ciri-ciri:</p>
                            <div class="flex flex-wrap gap-1">
                                <?php
                                $chars = array_slice($prediction['quality_info']['characteristics'] ?? [], 0, 3);
                                foreach ($chars as $char): ?>
                                    <span class="inline-block px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs"><?= $char; ?></span>
                                <?php endforeach; ?>
                                <?php if (count($prediction['quality_info']['characteristics'] ?? []) > 3): ?>
                                    <span class="inline-block px-2 py-1 bg-gray-100 text-gray-500 rounded text-xs">
                                        +<?= count($prediction['quality_info']['characteristics']) - 3; ?> more
                                    </span>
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
                <a href="<?= BASE_URL; ?>/predict.php"
                    class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <i class="fas fa-upload mr-2"></i>Mulai Prediksi
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Prediction Details Modal -->
<div id="predictionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold">Detail Prediksi</h3>
                <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div id="modalContent"></div>

            <div class="mt-6 flex justify-end">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Filter functionality
    document.getElementById('filterQuality').addEventListener('change', applyFilters);
    document.getElementById('filterConfidence').addEventListener('change', applyFilters);

    function applyFilters() {
        const quality = document.getElementById('filterQuality').value;
        const confidence = document.getElementById('filterConfidence').value;
        const url = new URL(window.location);
        url.searchParams.set('quality', quality);
        url.searchParams.set('confidence', confidence);
        window.location.href = url.toString();
    }

    // Modal
    function showPredictionDetails(prediction) {
        const modal = document.getElementById('predictionModal');
        const content = document.getElementById('modalContent');
        const isGoodQuality = prediction.prediction === 'Berkualitas Baik';
        const qualityColor = isGoodQuality ? 'green' : 'red';

        content.innerHTML = `
        <div class="space-y-6">
            <div class="p-4 rounded-lg border-2 border-${qualityColor}-200">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-lg font-semibold">${prediction.prediction}</h4>
                    <span class="text-2xl font-bold text-${qualityColor}-600">${prediction.confidence}%</span>
                </div>
                <p class="text-gray-600">${prediction.quality_info.description}</p>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-list-ul mr-2 text-${qualityColor}-600"></i>Ciri-ciri:
                </h4>
                <ul class="space-y-2">
                    ${Array.isArray(prediction.quality_info.characteristics)
                        ? prediction.quality_info.characteristics.map(char => `
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-${qualityColor}-500 mt-1 mr-2 flex-shrink-0"></i>
                                <span class="text-gray-700">${char}</span>
                            </li>`).join('')
                        : '<li class="text-gray-500">Tidak ada data.</li>'
                    }
                </ul>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas ${isGoodQuality ? 'fa-thumbs-up' : 'fa-exclamation-triangle'} mr-2 text-${qualityColor}-600"></i>
                    ${isGoodQuality ? 'Manfaat:' : 'Risiko:'}
                </h4>
                <ul class="space-y-2">
                    ${(isGoodQuality ? prediction.quality_info.benefits : prediction.quality_info.risks)
                        .map(item => `
                            <li class="flex items-start">
                                <i class="fas ${isGoodQuality ? 'fa-plus' : 'fa-minus'} text-${qualityColor}-500 mt-1 mr-2 flex-shrink-0"></i>
                                <span class="text-gray-700">${item}</span>
                            </li>`).join('')
                    }
                </ul>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-semibold text-gray-800 mb-2 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-${qualityColor}-600"></i>Informasi:
                </h4>
                <p class="text-gray-700 text-sm"><i class="fas fa-clock mr-1"></i>Waktu analisis: ${prediction.timestamp}</p>
                ${prediction.filename ? `
                    <p class="text-gray-700 text-sm mt-1"><i class="fas fa-file-image mr-1"></i>File: ${prediction.filename}</p>
                    <img src="assets/uploads/${prediction.filename}" alt="Hasil Analisis" class="mt-3 w-full rounded-lg shadow-md" />
                ` : ''}
            </div>
        </div>
    `;
        modal.classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('predictionModal').classList.add('hidden');
    }
    document.getElementById('predictionModal').addEventListener('click', e => {
        if (e.target === e.currentTarget) closeModal();
    });
</script>

<?php include 'includes/footer.php'; ?>