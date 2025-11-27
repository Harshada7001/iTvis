<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h3>Checking Upload Path</h3>";

$path = __DIR__ . '/uploads/pdf/';

echo "Full path: " . $path . "<br>";

if (is_dir($path)) {
    echo "✅ Folder exists<br>";
} else {
    echo "❌ Folder does not exist<br>";
}

if (is_writable($path)) {
    echo "✅ Folder writable<br>";
} else {
    echo "❌ Folder not writable<br>";
}
?>
