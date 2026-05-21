    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-12">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                <div class="text-gray-600">
                    <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?> v<?php echo APP_VERSION; ?></p>
                </div>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-green-600">
                        <i class="fab fa-github text-lg"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-green-600">
                        <i class="fas fa-question-circle text-lg"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="<?php echo BASE_URL; ?>/assets/js/script.js"></script>

    <?php if (isset($custom_js)): ?>
        <script>
            <?php echo $custom_js; ?>
        </script>
    <?php endif; ?>
    </body>

    </html>