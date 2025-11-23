<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $targetDir = "upload/contentimage/";

    // Ensure directory exists
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $file = $_FILES['image'];
    $fileName = basename($file['name']);
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $fileSize = $file['size'];
    $fileTmpName = $file['tmp_name'];
    $fileError = $file['error'];

    // Validate file type
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($fileType, $allowedTypes)) {
        header("Location: dashboard.php?status=type");
        exit;
    }

    // Validate file size (e.g., max 5MB)
    if ($fileSize > 5000000) {
        header("Location: dashboard.php?status=size");
        exit;
    }

    if ($fileError === 0) {
        // Generate unique name to avoid overwrite
        $newFileName = uniqid('img_', true) . '.' . $fileType;
        $targetFilePath = $targetDir . $newFileName;

        if (move_uploaded_file($fileTmpName, $targetFilePath)) {
            header("Location: dashboard.php?status=success");
            exit;
        } else {
            header("Location: dashboard.php?status=error&msg=UploadFailed");
            exit;
        }
    } else {
        header("Location: dashboard.php?status=error&msg=" . $fileError);
        exit;
    }
} else {
    header("Location: dashboard.php");
    exit;
}
