<?php
// Exercise 2.1: Common String Functions
$sentence = "Full Stack Development with PHP";

echo "<b>Exercise 2.1: Common String Functions</b><br>";
echo "Original String: $sentence <br>";
echo "Length: " . strlen($sentence) . "<br>";
echo "Word Count: " . str_word_count($sentence) . "<br>";
echo "Reversed: " . strrev($sentence) . "<br>";
echo "Position of 'PHP': " . strpos($sentence, "PHP") . "<br>";
echo "Replaced: " . str_replace("PHP", "JavaScript", $sentence) . "<br><br>";
?>


<?php
// Exercise 2.2: Explode & Implode
$fruits = "apple,banana,grape,orange";
$fruitArray = explode(",", $fruits);

echo "<b>Exercise 2.2: Explode & Implode</b><br>";
echo "Exploded Fruits:<br>";
foreach ($fruitArray as $fruit) {
    echo $fruit . "<br>";
}

echo "<br>";

$joined = implode(" | ", $fruitArray);
echo "Imploded String: $joined <br><br>";
?>


<?php
// Exercise 2.3: String Security
$userInput = "<script>alert('hack');</script> Welcome";
$safeInput = htmlspecialchars($userInput);

echo "<b>Exercise 2.3: String Security</b><br>";
echo "Original Input: $userInput <br>";
echo "Safe Output: $safeInput <br><br>";

// Demonstrate trim()
$text = "  Hello World  ";
echo "Before trim: '$text'<br>";
echo "After trim: '" . trim($text) . "'<br>";
?>
