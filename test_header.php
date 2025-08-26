<?php
// Show where this script is running
echo "<h3>Current file location:</h3>";
echo __FILE__ . "<br><br>";

// Show the resolved path to header.php
$headerPath = realpath(__DIR__ . '/../assets/layouts/header.php');
echo "<h3>Resolved header.php path:</h3>";
echo $headerPath ? $headerPath : "header.php not found!" ;
echo "<br><br>";

// If file exists, show its source code with syntax highlighting
if (file_exists($headerPath)) {
    echo "<h3>Contents of header.php:</h3>";
    highlight_file($headerPath);
} else {
    echo "<p style='color:red;'>The header.php file could not be found.</p>";
}
