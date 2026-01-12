<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chapter Two</title>
</head>
<body>

<h3>Comments</h3>
<?php
// $a = 5;  now a is 5 (single-line comment)

/* This is a 
   multi-line comment */
?>

<h3>Variables</h3>
<?php
$integer = 42;
$float = 3.14;
$string = "Hello";
$bool = true;
echo $integer . "<br>";
?>

<h3>Arithmetic Operators</h3>
<?php
$a = 10;
$b = 3;
echo $a + $b . "<br>";
?>

<h3> Assignment Operators</h3>
<?php
$a = 5;
echo "$a<br>";
$a += 3;
echo "$a<br>";
$a -= 2;
echo "$a<br>";
$a *= 2;
echo "$a<br>";
$a /= 4;
echo "$a<br>";
$a %= 3;
echo "$a<br>";
?>

<h3> Comparison Operators</h3>
<?php
$a = 10;
$b = 20;
$c = '10';
$d = 10;
echo "a == b: " . ($a == $b ? 'True' : 'False') . "<br>";
echo "a == c: " . ($a == $c ? 'True' : 'False') . "<br>";
echo "a === d: " . ($a === $d ? 'True' : 'False') . "<br>";
?>

<h3> Logical Operators</h3>
<?php
$a = true;
$b = false;
var_dump($a && $b);
echo "<br>";
?>

<h3>Increment/Decrement Operators</h3>
<?php
$i = 5;
echo ++$i . "<br>"; // Pre-increment
echo $i-- . "<br>"; // Post-decrement
?>

<h3>Example 8: String Operators</h3>
<?php
$str1 = "Hello";
$str2 = "World";
echo $str1 . $str2 . "<br>";
?>

<h3> If Statements</h3>
<?php
$age = 18;
if ($age >= 18) {
    echo "You are eligible to vote.<br>";
}

$age = 16;
if ($age >= 18) {
    echo "You are eligible to vote.<br>";
} else {
    echo "You are not eligible to vote.<br>";
}

$marks = 85;
if ($marks >= 90) {
    echo "Grade A<br>";
} elseif ($marks >= 70) {
    echo "Grade B<br>";
} elseif ($marks >= 50) {
    echo "Grade C<br>";
} else {
    echo "Grade F<br>";
}

$age = 20;
$citizenship = "US";
if ($age >= 18) {
    if ($citizenship == "US") {
        echo "You are eligible to vote in the US.<br>";
    } else {
        echo "You are not eligible to vote in the US.<br>";
    }
} else {
    echo "You are not eligible to vote.<br>";
}
?>

<h3> Switch Statement</h3>
<?php
$day = 3;
switch ($day) {
    case 1: echo "Monday<br>"; break;
    case 2: echo "Tuesday<br>"; break;
    case 3: echo "Wednesday<br>"; break;
    case 4: echo "Thursday<br>"; break;
    case 5: echo "Friday<br>"; break;
    case 6: echo "Saturday<br>"; break;
    case 7: echo "Sunday<br>"; break;
    default: echo "Invalid day<br>";
}

$number = 8;
switch (true) {
    case ($number < 5): echo "Number is less than 5<br>"; break;
    case ($number >= 5 && $number <= 10): echo "Number is between 5 and 10<br>"; break;
    case ($number > 10): echo "Number is greater than 10<br>"; break;
    default: echo "Unknown range<br>";
}

$color = 'green';
switch ($color) {
    case 'red':
    case 'yellow':
        echo "First color<br>"; break;
    case 'blue':
    case 'green':
        echo "Second color<br>"; break;
    default: echo "Unknown color<br>";
}
?>

<h3> Loops</h3>
<?php
for ($i = 1; $i <= 5; $i++) {
    echo "For loop iteration: $i<br>";
}

$i = 1;
while ($i <= 5) {
    echo "While loop iteration: $i<br>";
    $i++;
}

$i = 1;
do {
    echo "Do-while loop iteration: $i<br>";
    $i++;
} while ($i <= 5);
?>

<h3>Exception Handling</h3>
<?php
try {
    $filename = "nonexistent.txt";

    if (!file_exists($filename)) {
        $file = fopen($filename, "w");
        fwrite($file, "Hello World!");
        fclose($file);
    }

    $file = fopen($filename, "r");
    echo "File successfully opened<br>";
    fclose($file);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "<br>";
} finally {
    echo "This always executes<br>";
}
?>

</body>
</html>
