<?php
/**
 * PHP Configuration Check Script
 * This script displays current PHP upload and execution limits
 * Access this file via browser to check your PHP configuration
 */

echo "<h1>PHP Configuration Check</h1>";
echo "<h2>Upload Settings</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Setting</th><th>Current Value</th><th>Recommended Value</th></tr>";

$settings = [
    'upload_max_filesize' => '100M',
    'post_max_size' => '100M',
    'max_file_uploads' => '1000',
    'max_execution_time' => '600',
    'max_input_time' => '600',
    'memory_limit' => '512M'
];

foreach ($settings as $setting => $recommended) {
    $current = ini_get($setting);
    $status = ($current >= $recommended || $current == -1) ? '✅ OK' : '⚠️ LOW';
    echo "<tr>";
    echo "<td><strong>$setting</strong></td>";
    echo "<td>$current</td>";
    echo "<td>$recommended</td>";
    echo "<td>$status</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h2>How to Fix</h2>";
echo "<p>If any values are too low, you need to edit your <code>php.ini</code> file:</p>";
echo "<ol>";
echo "<li>Find your <code>php.ini</code> file (usually in XAMPP: <code>C:\\xampp\\php\\php.ini</code>)</li>";
echo "<li>Search for these settings and change them:</li>";
echo "<ul>";
echo "<li><code>upload_max_filesize = 100M</code></li>";
echo "<li><code>post_max_size = 100M</code></li>";
echo "<li><code>max_file_uploads = 1000</code></li>";
echo "<li><code>max_execution_time = 600</code></li>";
echo "<li><code>max_input_time = 600</code></li>";
echo "<li><code>memory_limit = 512M</code></li>";
echo "</ul>";
echo "<li>Restart Apache server</li>";
echo "</ol>";

echo "<h2>Current PHP.ini Location</h2>";
echo "<p><code>" . php_ini_loaded_file() . "</code></p>";

if (php_ini_scanned_files()) {
    echo "<h2>Additional PHP.ini Files</h2>";
    echo "<p><code>" . php_ini_scanned_files() . "</code></p>";
}
?>

