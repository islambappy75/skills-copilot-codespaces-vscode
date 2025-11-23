<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$uploadDir = 'upload/contentimage/'; // Relative path from admin/dashboard.php
$displayDir = 'upload/contentimage/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Transwift BD</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">

    <nav class="bg-blue-800 text-white shadow-md">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <span class="text-xl font-bold">Admin Panel</span>
            <div class="space-x-4">
                <a href="../" target="_blank" class="hover:text-blue-200">View Website</a>
                <a href="logout.php" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded text-sm transition">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Dashboard</h1>

        <!-- Upload Section -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-8">
            <h2 class="text-xl font-semibold mb-4 text-gray-700">Upload New Image</h2>
            <form action="upload_handler.php" method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row gap-4 items-end">
                <div class="flex-grow w-full">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="image">Select Image</label>
                    <input type="file" name="image" id="image" accept="image/*" required class="block w-full text-sm text-gray-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-full file:border-0
                        file:text-sm file:font-semibold
                        file:bg-blue-50 file:text-blue-700
                        hover:file:bg-blue-100
                    "/>
                </div>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded transition w-full md:w-auto">Upload</button>
            </form>

            <?php if (isset($_GET['status'])): ?>
                <div class="mt-4 p-3 rounded <?php echo $_GET['status'] == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                    <?php
                        if ($_GET['status'] == 'success') echo "Image uploaded successfully!";
                        elseif ($_GET['status'] == 'error') echo "Error uploading image: " . htmlspecialchars($_GET['msg'] ?? 'Unknown error');
                        elseif ($_GET['status'] == 'type') echo "Invalid file type. Only JPG, PNG, GIF, and WEBP allowed.";
                        elseif ($_GET['status'] == 'size') echo "File is too large.";
                    ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Gallery Preview Section -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-4 text-gray-700">Existing Images</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                <?php
                if (is_dir($uploadDir)) {
                    $files = scandir($uploadDir);
                    $images = [];
                    foreach ($files as $file) {
                        $filePath = $uploadDir . $file;
                         if (is_file($filePath)) {
                             $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                             if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                                 $images[] = [
                                     'path' => $displayDir . $file,
                                     'time' => filemtime($filePath),
                                     'name' => $file
                                 ];
                             }
                         }
                    }

                    // Sort by newest first
                    usort($images, function($a, $b) {
                        return $b['time'] - $a['time'];
                    });

                    foreach ($images as $img) {
                        echo '<div class="relative group">';
                        echo '<img src="' . htmlspecialchars($img['path']) . '" class="w-full h-32 object-cover rounded border border-gray-200">';
                        echo '<div class="mt-1 text-xs text-gray-500 truncate" title="'.htmlspecialchars($img['name']).'">' . htmlspecialchars($img['name']) . '</div>';
                        echo '</div>';
                    }

                    if (count($images) === 0) {
                         echo '<p class="col-span-full text-gray-500">No images found.</p>';
                    }
                }
                ?>
            </div>
        </div>
    </div>

</body>
</html>
