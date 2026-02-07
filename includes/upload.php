<?php
// includes/upload.php

function uploadFile($file, $targetDir = '../uploads/', $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'pdf'])
{
    // Create directory if it doesn't exist
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = basename($file['name']);
    $fileTmp = $file['tmp_name'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Generate unique name
    $newFileName = uniqid() . '.' . $fileExt;
    $targetPath = $targetDir . $newFileName;

    if (in_array($fileExt, $allowedTypes)) {
        if (move_uploaded_file($fileTmp, $targetPath)) {
            return ['success' => true, 'filename' => $newFileName];
        } else {
            return ['success' => false, 'message' => "Error uploading file."];
        }
    } else {
        return ['success' => false, 'message' => "Invalid file type."];
    }
}
?>