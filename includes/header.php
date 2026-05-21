<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - <?php echo $page_title ?? 'Klasifikasi Kerusakan Jalan'; ?></title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">

    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .quality-good {
            border-color: #10b981;
            background-color: #f0fdf4;
        }

        .quality-bad {
            border-color: #ef4444;
            background-color: #fef2f2;
        }

        .pulse-loading {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <span class="font-bold text-xl text-gray-800"><?php echo APP_NAME; ?></span>
                </div>

                <!-- Navigation Links -->
                <div class="flex space-x-8">
                    <a href="<?php echo BASE_URL; ?>/index.php"
                        class="text-gray-600 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'text-green-600 font-semibold' : ''; ?>">
                        <i class="fas fa-home mr-1"></i>Dashboard
                    </a>
                    <a href="<?php echo BASE_URL; ?>/predict.php"
                        class="text-gray-600 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium <?php echo basename($_SERVER['PHP_SELF']) == 'predict.php' ? 'text-green-600 font-semibold' : ''; ?>">
                        <i class="fas fa-search mr-1"></i>Prediksi
                    </a>
                    <a href="<?php echo BASE_URL; ?>/history.php"
                        class="text-gray-600 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium <?php echo basename($_SERVER['PHP_SELF']) == 'history.php' ? 'text-green-600 font-semibold' : ''; ?>">
                        <i class="fas fa-history mr-1"></i>Riwayat
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900"><?php echo $page_title ?? 'Klasifikasi Kerusakan Jalan'; ?></h1>
            <p class="text-gray-600 mt-2"><?php echo $page_subtitle ?? 'Sistem klasifikasi kualitas kerusakan jalan menggunakan AI'; ?></p>
        </div>