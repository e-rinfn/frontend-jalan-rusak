<?php
// history.php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = "Riwayat Identifikasi Member";
$page_subtitle = "Data hasil analisis wajah member IZNA";

$history = getHistory() ?? [];

// Handle clear history
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_history'])) {
    if (clearHistory()) {
        $success_message = "Riwayat berhasil dihapus!";
        $history = [];
    } else {
        $error_message = "Gagal menghapus riwayat!";
    }
}

// ------- FILTERING -------
$filter_class = $_GET['class'] ?? 'all';
$filter_confidence = $_GET['confidence'] ?? 'all';

if ($filter_class !== 'all') {
    $history = array_filter($history, function ($item) use ($filter_class) {
        return ($item['class_name']['name'] ?? '') === $filter_class;
    });
}

if ($filter_confidence !== 'all') {
    $history = array_filter($history, function ($item) use ($filter_confidence) {
        return floatval($item['confidence'] ?? 0) >= floatval($filter_confidence);
    });
}

include 'includes/header.php';
?>

<div class="bg-white rounded-lg shadow">

    <!-- Header -->
    <div class="p-6 border-b">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">

            <div>
                <h2 class="text-xl font-semibold">Riwayat Identifikasi</h2>
                <p class="text-gray-600 mt-1">Total: <?= count($history); ?> identifikasi</p>
            </div>

            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4 mt-4 lg:mt-0">

                <!-- Filter Class -->
                <select id="filterClass" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    <option value="all" <?= $filter_class === 'all' ? 'selected' : ''; ?>>Semua Member</option>
                    <?php
                    $all_classes = [];
                    foreach ($history as $item) {
                        $className = $item['class_name']['name'] ?? '';
                        if ($className && !in_array($className, $all_classes)) {
                            $all_classes[] = $className;
                        }
                    }
                    sort($all_classes);
                    foreach ($all_classes as $class): ?>
                        <option value="<?= htmlspecialchars($class) ?>" <?= $filter_class === $class ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($class) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <!-- Filter Confidence -->
                <select id="filterConfidence" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    <option value="all" <?= $filter_confidence === 'all' ? 'selected' : ''; ?>>Semua Confidence</option>
                    <?php foreach ([90, 80, 70, 60] as $level): ?>
                        <option value="<?= $level ?>" <?= $filter_confidence == $level ? 'selected' : ''; ?>>≥ <?= $level ?>%</option>
                    <?php endforeach; ?>
                </select>

                <!-- Clear History -->
                <?php if (!empty($history)): ?>
                    <form method="POST" onsubmit="return confirm('Yakin hapus semua riwayat?')">
                        <button type="submit" name="clear_history"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 flex items-center">
                            <i class="fas fa-trash mr-2"></i>Hapus Riwayat
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Messages -->
        <?php if (isset($success_message)): ?>
            <div class="mt-4 p-3 bg-green-50 border border-green-200 rounded-lg text-green-800">
                <i class="fas fa-check-circle mr-2"></i><?= $success_message; ?>
            </div>
        <?php elseif (isset($error_message)): ?>
            <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-800">
                <i class="fas fa-exclamation-circle mr-2"></i><?= $error_message; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- LIST RIWAYAT -->
    <div class="p-6">

        <?php if (empty($history)): ?>
            <div class="text-center py-12">
                <i class="fas fa-history text-4xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada riwayat identifikasi</h3>
                <p class="text-gray-600 mb-6">Lakukan analisis foto wajah member IZNA terlebih dahulu</p>
                <a href="<?= BASE_URL; ?>/predict.php" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    <i class="fas fa-upload mr-2"></i>Mulai Identifikasi
                </a>
            </div>
        <?php else: ?>

            <div class="space-y-4">
                <?php foreach (array_reverse($history) as $item): ?>

                    <?php
                    $class_name = $item['class_name']['name'] ?? 'Tidak Diketahui';
                    $confidence = round(floatval($item['confidence'] ?? 0), 2);
                    $timestamp = $item['timestamp'] ?? '';
                    $filename = $item['filename'] ?? '';
                    $public_url = $item['public_url'] ?? '';
                    ?>

                    <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">

                            <div class="flex items-start space-x-4">
                                <!-- Member Photo -->
                                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-blue-100 overflow-hidden">
                                    <?php if ($public_url): ?>
                                        <img src="<?= htmlspecialchars($public_url) ?>"
                                            alt="<?= htmlspecialchars($class_name) ?>"
                                            class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <i class="fas fa-user text-blue-600"></i>
                                    <?php endif; ?>
                                </div>

                                <div>
                                    <h3 class="font-semibold text-lg text-blue-800 capitalize">
                                        <?= htmlspecialchars($class_name); ?>
                                    </h3>

                                    <p class="text-gray-600 text-sm mt-1">
                                        Confidence: <span class="font-medium"><?= $confidence; ?>%</span>
                                    </p>

                                    <p class="text-gray-500 text-xs mt-1">
                                        <i class="fas fa-clock mr-1"></i><?= date('d M Y H:i', strtotime($timestamp)); ?>
                                    </p>
                                </div>
                            </div>

                            <div class="flex space-x-2 mt-4 lg:mt-0">
                                <button onclick='showPredictionDetails(<?= json_encode($item); ?>)'
                                    class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm flex items-center">
                                    <i class="fas fa-eye mr-1"></i>Detail
                                </button>
                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </div>
</div>

<!-- MODAL DETAIL -->
<div id="predictionModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold">Detail Identifikasi</h3>
                <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div id="modalContent"></div>

            <div class="mt-6 text-right">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // ----------------------
    // MODAL FUNCTIONS - Global Scope
    // ----------------------

    // Fungsi closeModal di window object untuk global access
    window.closeModal = function() {
        document.getElementById("predictionModal").classList.add("hidden");
    }

    // Fungsi showPredictionDetails di window object
    window.showPredictionDetails = function(item) {
        const modalContent = document.getElementById("modalContent");

        const className = item.class_name?.name || 'Tidak Diketahui';
        const confidence = item.confidence || 0;
        const memberInfo = item.member_info || {};
        const timestamp = item.timestamp || '';
        const publicUrl = item.public_url || '';
        const filename = item.filename || '';

        // Gunakan public_url jika ada, jika tidak gunakan path assets/uploads
        const imageUrl = publicUrl || `assets/uploads/${filename}`;

        modalContent.innerHTML = `
            <div class="space-y-6">

                <!-- Gambar Upload -->
                <div class="w-full flex justify-center">
                    <img src="${imageUrl}" 
                         alt="Uploaded Image"
                         class="rounded-lg border shadow w-64 h-auto object-cover"
                         onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjU2IiBoZWlnaHQ9IjI1NiIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxwYXRoIGQ9Ik0xOC4zNjQgNS42MzYwNEMxNS44NDkgMy4xMjE2NiAxMi4xNTEgMy4xMjE2NiA5LjYzNjA0IDUuNjM2MDRDNS4xMjE2NiA5LjE1MTA0IDUuMTIxNjYgMTQuODQ5IDkuNjM2MDQgMTguMzY0QzEzLjEwNzcgMjEuODM1NiAxOC4wNjUyIDIyLjA0MjIgMjEuNzQ2IDE5SDE4LjM2NFYxNS42MzZMMjIgMTJMMTguMzY0IDguMzY0MDJWMi4wMDAwMkgyMkMyMC4zNTIxIDAuODc1NDg0IDE4LjQyMDYgMCAxNi4zNjQgMEMxMS44MjY3IDAgNy43NDU1OSAyLjA0NzM4IDQuOTI5MzkgNS4zNTU4QzIuMTEzMiA4LjY2NDIyIDAuODc1IDExLjc0MjIgMS4wMDA2NyAxNC44MTg4QzEuMTI2MzQgMTcuODk1NCAyLjY5MjE0IDIwLjg2MTIgNS4xNzU3NCAyMy4xMTg2QzcuNjU5MzQgMjUuMzc2IDExLjA1MjYgMjYuODI4MiAxNC41IDI2LjgyODJDMTguMDEzNCAyNi44MjgyIDIxLjMxMzQgMjUuMzI4MiAyMy42NzE0IDIyLjk3MDJDMjYuMDI5NCAyMC42MTIyIDI3LjUyOTQgMTcuMzEyMiAyNy41Mjk0IDEzLjgyODJDMjcuNTI5NCAxMS43NzE2IDI2LjY1NCA5LjgzOTk4IDI1LjUyOTQgOC4xODIwMkgyMFYxMi42MzZMMTguMzY0IDEwSDE1VjEzLjM2NEgxOC4zNjRWMTUuNjM2SDE1VjE5SDE4LjM2NFYyMS4zNjRIMjEuNzQ2QzE5LjU1MzQgMjMuNTU2NiAxNi40NjM0IDI0LjgyODIgMTMuMTgyIDI0LjgyODJDOS44MDA2IDI0LjgyODIgNi42ODc5IDIzLjQxMjIgNC41IDIxLjA1NDJDMi4zMTIxIDE4LjY5NjIgMS4xNzU4OCAxNS41ODM0IDEuMDAwNjcgMTIuMjAxOEMwLjgyNTQ2MiA4LjgxOTk4IDIuMDQ3MzggNS43NDIwMiA0LjM1NTg2IDMuMzU1OEM2LjY2NDM0IDAuOTY5NTggOS43NDIyMiAtMC4yNTI0MzggMTMuMTgyIDAuMDAyNTYyNUMxNi42MjE4IDAuMjU3NTYyIDE5LjY5MDIgMS44Mzk1OCAyMi4wNzY0IDQuMTQ4MDZDMjQuNDYyNiA2LjQ1NjU0IDI1LjY4NDYgOS41MzQ1OCAyNS40Mjk2IDEyLjk3NDRDMjUuMTc0NiAxNi40MTQyIDIzLjU5MjYgMTkuNDgyNiAyMC44MjggMjEuNzQ2QzE3Ljg4MzQgMjQuMTkwNiAxMy45MTY2IDI1LjMyODIgOS44MjgyIDI0LjgyODJDNS43Mzk4IDI0LjMyODIgMi4wNDczOCAyMi4xOTA2IDAgMTkuMDQ1NFYyMkgyVjE2SDhWMThINi4wMDAwMlYyMEg0VjE0SDBWMjJIMlYyNEgyMlYyMkgyNFYwSDIyVjUuNjM2MDRaTTE2IDhWMTBIMTRWMTJIMTZWMTBIMThWOEgxNloiIGZpbGw9IiM5Q0EwQUYiLz48L3N2Zz4='">
                </div>

                <!-- Timestamp & Filename -->
                <div class="text-center text-gray-600 text-sm">
                    <p><strong>Waktu:</strong> ${new Date(timestamp).toLocaleString('id-ID')}</p>
                    <p><strong>File:</strong> ${filename}</p>
                </div>

                <!-- Member Name + Confidence -->
                <div class="p-4 rounded-lg border-2 border-green-500">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-semibold capitalize">
                            ${className}
                        </h3>
                        <span class="text-2xl font-bold text-green-600">
                            ${confidence}%
                        </span>
                    </div>

                    <p class="text-gray-600">
                        ${memberInfo.description || 'Tidak ada deskripsi.'}
                    </p>
                </div>

                <!-- Characteristics -->
                ${
                    memberInfo.characteristics?.length
                        ? `
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-gray-800 mb-3">
                                <i class="fas fa-list-ul mr-2 text-green-600"></i> Ciri-ciri Member:
                            </h4>

                            <ul class="space-y-2">
                                ${memberInfo.characteristics
                                    .map(c => `
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                            <span>${c}</span>
                                        </li>`)
                                    .join("")
                                }
                            </ul>
                        </div>`
                        : ''
                }

                <!-- Fun Facts -->
                ${
                    memberInfo.funfacts?.length
                        ? `
                        <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                            <h4 class="font-semibold text-yellow-800 mb-3">
                                <i class="fas fa-star mr-2"></i>Fun Facts:
                            </h4>

                            <ul class="space-y-2">
                                ${memberInfo.funfacts
                                    .map(f => `
                                        <li class="flex items-start">
                                            <i class="fas fa-star text-yellow-500 mt-1 mr-2"></i>
                                            <span>${f}</span>
                                        </li>`)
                                    .join("")
                                }
                            </ul>
                        </div>`
                        : ''
                }
            </div>
        `;

        // Buka modal
        document.getElementById("predictionModal").classList.remove("hidden");
    }

    // ----------------------
    // FILTER FUNCTIONS
    // ----------------------
    document.getElementById("filterClass").addEventListener('change', function() {
        applyFilters();
    });

    document.getElementById("filterConfidence").addEventListener('change', function() {
        applyFilters();
    });

    function applyFilters() {
        const url = new URL(window.location);
        url.searchParams.set("class", document.getElementById("filterClass").value);
        url.searchParams.set("confidence", document.getElementById("filterConfidence").value);
        window.location = url.toString();
    }
</script>

<?php include 'includes/footer.php'; ?>