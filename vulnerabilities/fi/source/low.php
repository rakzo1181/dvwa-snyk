<?php

// The page we wish to display
$file = $_GET['page'] ?? '';

// Only allow specific pages
$allowedFiles = [
    'include.php',
    'file1.php',
    'file2.php',
    'file3.php',
];

// Validate the requested file
if (
    !is_string($file) ||
    !in_array($file, $allowedFiles, true)
) {
    echo "ERROR: File not found!";
    exit;
}


?>
