<?php
// Exercise 1.1: User-defined function
function greetUser($name) {
    return "Hello, $name! Welcome to PHP.";
}

echo greetUser("Pranisha") . "<br><br>";
?>
    

<?php
// Exercise 1.2: Function with Multiple Arguments
function calculateArea($length, $width) {
    return $length * $width;
}

echo "Area: " . calculateArea(5, 10) . "<br><br>";
?>


<?php
// Exercise 1.3 (A): Variable Scope - NOT WORKING EXAMPLE

$globalVar = "I am global";

function showVar1() {
   
    echo $GLOBALS['globalVarNotSet'] ?? "Undefined variable inside function (expected)";
}

echo "NOT WORKING EXAMPLE: ";
showVar1();
echo "<br><br>";
?>


<?php
// Exercise 1.3 (B): Variable Scope - WORKING EXAMPLE
$globalVar = "I am global";

function showVar2() {
    global $globalVar;  
    echo $globalVar;
}

echo "WORKING EXAMPLE: ";
showVar2();
echo "<br>";
?>
