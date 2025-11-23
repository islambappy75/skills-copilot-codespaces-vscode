<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transwift BD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        corporate: {
                            blue: '#0056b3',
                            light: '#e6f2ff',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <!-- Navigation -->
    <nav class="bg-corporate-blue text-white shadow-md">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold tracking-tight hover:text-gray-200 transition">Transwift BD</a>
            <div class="space-x-4">
                <a href="/" class="hover:text-gray-200 transition font-medium">Home</a>
                <a href="/admin" class="bg-white text-corporate-blue px-4 py-2 rounded shadow hover:bg-gray-100 transition font-medium">Admin Panel</a>
            </div>
        </div>
    </nav>

    <!-- Main Content Wrapper -->
    <main class="flex-grow container mx-auto px-4 py-8">
