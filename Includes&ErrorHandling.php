<?php
// Exercise 4.1: Include & Require
echo "<b>Exercise 4.1: Include & Require</b><br>";

// Require header.php (mandatory)
require "header.php";

// Main content
echo "<p>This is the main content of the page.</p>";

// Include footer.php (optional)
include "footer.php";

echo "<br><br>";

// Exercise 4.2: Error Handling with die()
echo "<b>Exercise 4.2: Error Handling with die()</b><br>";

// Handle missing file with try-catch instead of die
try {
    if (!file_exists("config.php")) {
        throw new Exception("Required file not found. Contact admin.");
    }
} catch (Exception $e) {
    echo $e->getMessage() . "<br><br>";
}

// Exercise 4.3: Try...Catch
echo "<b>Exercise 4.3: Try...Catch</b><br>";

try {
    $a = 10;
    $b = 0;

    if ($b == 0) {
        throw new Exception("Division by zero is not allowed.");
    }

    $result = $a / $b;
    echo "Result: $result<br>";

} catch (Exception $e) {
    echo "Caught Exception: " . $e->getMessage() . "<br>";
}

echo "<br>";
?>
