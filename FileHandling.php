<?php
// Exercise 3.1: Create and Write to a File
echo "<b>Exercise 3.1: Create and Write to a File</b><br>";

$file = fopen("note.txt", "w"); 

fwrite($file, "This is the first line.\n");
fwrite($file, "This is the second line.\n");

fclose($file);

echo "File created and written successfully.<br><br>";
?>


<?php
// Exercise 3.2: Read from a File
echo "<b>Exercise 3.2: Read from a File</b><br>";

$file = fopen("note.txt", "r");

$content = fread($file, filesize("note.txt"));
echo "File Content:<br>";
echo nl2br($content); 

fclose($file);

echo "<br><br>";
?>


<?php
// Exercise 3.3: Read Line by Line
echo "<b>Exercise 3.3: Read Line by Line</b><br>";

$file = fopen("note.txt", "r");

while (!feof($file)) {
    echo fgets($file) . "<br>";
}

fclose($file);

echo "<br>";
?>


<?php
// Exercise 3.4: Append to a File
echo "<b>Exercise 3.4: Append to a File</b><br>";

$file = fopen("note.txt", "a"); // append mode
fwrite($file, "Appended via PHP tutorial.\n");
fclose($file);

// Reopen and display updated content
$file = fopen("note.txt", "r");

echo "Updated File Content:<br>";
echo nl2br(fread($file, filesize("note.txt")));

fclose($file);
?>

