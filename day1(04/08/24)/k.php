<?php
// 1. Function to Add Two Numbers
function addNumbers($num1, $num2) {
    return $num1 + $num2;
}

// 2. Function to Check if a Number is Even or Odd
function checkEvenOdd($number) {
    if ($number % 2 == 0) {
        return "$number is Even";
    } else {
        return "$number is Odd";
    }
}

// 3. Function to Print a Greeting
function greetUser($name) {
    echo "Hello, $name! Welcome to PHP.";
}

// Calling the Functions
echo "Addition: " . addNumbers(5, 10) . "<br>"; // Calls addNumbers function
echo checkEvenOdd(7) . "<br>";                  // Calls checkEvenOdd function
greetUser("John");                              // Calls greetUser function
?>

