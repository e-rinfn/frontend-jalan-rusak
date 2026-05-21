<?php
// index.php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = "Dashboard";
$page_subtitle = "Sistem Klasifikasi Kualitas Daun Ketapang";

// Check Python API health dengan error handling
$health_response = sendToPythonAPI('/health', [], false);
$api_health = $health_response['success'] ? $health_response['data'] : null;
$api_error = $health_response['success'] ? null : $health_response['error'];

// Get prediction history for statistics
$history = getHistory();
$total_predictions = count($history);
$good_quality = array_filter($history, function ($item) {
    return $item['prediction'] === 'Baiiiik';
});
$bad_quality = array_filter($history, function ($item) {
    return $item['prediction'] === 'Berkualitas Buruk';
});

$stats = [
    'total' => $total_predictions,
    'good' => count($good_quality),
    'bad' => count($bad_quality),
    'good_percentage' => $total_predictions > 0 ? round((count($good_quality) / $total_predictions) * 100, 1) : 0,
    'bad_percentage' => $total_predictions > 0 ? round((count($bad_quality) / $total_predictions) * 100, 1) : 0
];

include 'includes/header.php';
?>

<!-- Dalam bagian HTML, perbaiki status display -->
<div class="mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Status Sistem</h2>
        <div class="space-y-3">
            <!-- Python API Status -->
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-3 h-3 rounded-full <?php echo $health_response['success'] ? 'bg-green-500' : 'bg-red-500'; ?> mr-2"></div>
                    <span class="text-sm font-medium">
                        Python API: <?php echo $health_response['success'] ? 'Connected' : 'Disconnected'; ?>
                    </span>
                </div>
                <?php if (!$health_response['success']): ?>
                    <button onclick="document.getElementById('apiErrorDetails').classList.toggle('hidden')"
                        class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded">
                        Show Details
                    </button>
                <?php endif; ?>
            </div>

            <!-- Error Details -->
            <?php if (!$health_response['success']): ?>
                <div id="apiErrorDetails" class="hidden p-3 bg-red-50 border border-red-200 rounded text-sm">
                    <strong>Error Details:</strong><br>
                    <?php echo htmlspecialchars($api_error); ?><br>
                    <strong>HTTP Code:</strong> <?php echo $health_response['http_code'] ?? 'N/A'; ?><br>
                    <div class="mt-2 text-xs">
                        <strong>Troubleshooting:</strong>
                        <ul class="list-disc list-inside mt-1">
                            <li>Pastikan Python backend berjalan: <code>python3 app.py</code></li>
                            <li>Check jika port 5000 tidak diblokir</li>
                            <li>Test manual: <code>curl http://localhost:5000/health</code></li>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Model Status -->
            <?php if ($api_health): ?>
                <div class="flex items-center">
                    <div class="w-3 h-3 rounded-full <?php echo ($api_health['model_status'] ?? '') === 'loaded' ? 'bg-green-500' : 'bg-yellow-500'; ?> mr-2"></div>
                    <span class="text-sm font-medium">
                        AI Model: <?php echo $api_health['model_status'] ?? 'Unknown'; ?>
                    </span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Total Predictions -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                <i class="fas fa-chart-bar text-lg"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Total Prediksi</p>
                <p class="text-2xl font-bold text-gray-900"><?php echo $stats['total']; ?></p>
            </div>
        </div>
    </div>

    <!-- Good Quality -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                <i class="fas fa-check-circle text-lg"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Kualitas Baik</p>
                <p class="text-2xl font-bold text-gray-900"><?php echo $stats['good']; ?></p>
                <p class="text-xs text-gray-500"><?php echo $stats['good_percentage']; ?>%</p>
            </div>
        </div>
    </div>

    <!-- Bad Quality -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                <i class="fas fa-times-circle text-lg"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Kualitas Buruk</p>
                <p class="text-2xl font-bold text-gray-900"><?php echo $stats['bad']; ?></p>
                <p class="text-xs text-gray-500"><?php echo $stats['bad_percentage']; ?>%</p>
            </div>
        </div>
    </div>

    <!-- Accuracy -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                <i class="fas fa-bullseye text-lg"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Rata-rata Confidence</p>
                <p class="text-2xl font-bold text-gray-900">
                    <?php
                    if ($total_predictions > 0) {
                        $avg_confidence = array_sum(array_column($history, 'confidence')) / $total_predictions;
                        echo round($avg_confidence, 1) . '%';
                    } else {
                        echo '0%';
                    }
                    ?>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Quick Prediction -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Prediksi Cepat</h2>
        <p class="text-gray-600 mb-4">Unggah gambar daun ketapang untuk dianalisis kualitasnya</p>
        <a href="<?php echo BASE_URL; ?>/predict.php"
            class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
            <i class="fas fa-upload mr-2"></i>Mulai Prediksi
        </a>
    </div>

    <!-- Recent Predictions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Prediksi Terbaru</h2>
        <?php if (count($history) > 0): ?>
            <div class="space-y-3">
                <?php
                $recent_predictions = array_slice(array_reverse($history), 0, 5);
                foreach ($recent_predictions as $prediction):
                ?>
                    <div class="flex items-center justify-between p-3 border rounded-lg <?php echo $prediction['prediction'] === 'Baiiiik' ? 'quality-good' : 'quality-bad'; ?>">
                        <div class="flex items-center">
                            <i class="fas <?php echo $prediction['prediction'] === 'Baiiiik' ? 'fa-check text-green-600' : 'fa-times text-red-600'; ?> mr-3"></i>
                            <span class="font-medium"><?php echo $prediction['prediction']; ?></span>
                        </div>
                        <div class="text-sm text-gray-600">
                            <?php echo $prediction['confidence']; ?>%
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="mt-4 text-center">
                <a href="<?php echo BASE_URL; ?>/history.php" class="text-green-600 hover:text-green-700 text-sm font-medium">
                    Lihat Semua Riwayat →
                </a>
            </div>
        <?php else: ?>
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-history text-4xl mb-3 text-gray-300"></i>
                <p>Belum ada riwayat prediksi</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Features Section -->
<div class="mt-12 bg-white rounded-lg shadow p-6">
    <h2 class="text-xl font-semibold mb-6">Fitur Sistem</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-upload text-green-600 text-2xl"></i>
            </div>
            <h3 class="font-semibold mb-2">Upload Gambar</h3>
            <p class="text-gray-600 text-sm">Unggah gambar daun ketapang dengan format JPG, PNG, atau WebP</p>
        </div>
        <div class="text-center">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-brain text-blue-600 text-2xl"></i>
            </div>
            <h3 class="font-semibold mb-2">Analisis AI</h3>
            <p class="text-gray-600 text-sm">Sistem CNN menganalisis kualitas daun dengan akurasi tinggi</p>
        </div>
        <div class="text-center">
            <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-chart-pie text-purple-600 text-2xl"></i>
            </div>
            <h3 class="font-semibold mb-2">Hasil Detail</h3>
            <p class="text-gray-600 text-sm">Dapatkan informasi lengkap tentang kualitas dan rekomendasi</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>