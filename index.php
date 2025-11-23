<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="text-center mb-12 py-16 bg-corporate-light rounded-lg shadow-sm">
    <h1 class="text-4xl md:text-5xl font-bold text-corporate-blue mb-4">Welcome to Transwift BD</h1>
    <p class="text-lg text-gray-600 max-w-2xl mx-auto">Your trusted partner for swift and reliable logistics solutions. We move your world forward.</p>
</section>

<!-- Latest Updates Gallery -->
<section>
    <h2 class="text-3xl font-bold text-gray-800 mb-8 border-b-4 border-corporate-blue inline-block pb-2">Latest Updates</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php
        $dir = 'admin/upload/contentimage/';
        $images = [];

        if (is_dir($dir)) {
            $files = scandir($dir);
            foreach ($files as $file) {
                $filePath = $dir . $file;
                $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    // Store file info (path and modification time)
                    $images[] = [
                        'path' => $filePath,
                        'time' => filemtime($filePath)
                    ];
                }
            }

            // Sort images by modification time descending (newest first)
            usort($images, function($a, $b) {
                return $b['time'] - $a['time'];
            });

            if (count($images) > 0) {
                foreach ($images as $img) {
                    echo '<div class="bg-white p-2 rounded-lg shadow hover:shadow-lg transition duration-300">';
                    echo '<div class="aspect-w-16 aspect-h-9 overflow-hidden rounded">';
                    echo '<img src="' . htmlspecialchars($img['path']) . '" alt="Gallery Image" class="object-cover w-full h-48 transform hover:scale-105 transition duration-500">';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<p class="col-span-full text-gray-500 text-center py-8">No updates available at the moment.</p>';
            }
        } else {
             echo '<p class="col-span-full text-red-500 text-center py-8">Image directory not found.</p>';
        }
        ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
