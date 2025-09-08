<?php


echo "<h2>PHP Operators Demonstration</h2>";


echo "<h3>(a) Arithmetic Operators</h3>";

$num1 = 20;
$num2 = 6;

echo "First Number = $num1 <br>";
echo "Second Number = $num2 <br><br>";

echo "Sum: " . ($num1 + $num2) . "<br>";
echo "Difference: " . ($num1 - $num2) . "<br>";
echo "Product: " . ($num1 * $num2) . "<br>";
echo "Division: " . ($num1 / $num2) . "<br>";
echo "Modulus: " . ($num1 % $num2) . "<br>";


echo "<h3>(b) Assignment Operators</h3>";

$x = 15;
echo "Initial value of x = $x<br>";

$x += 5;
echo "After x += 5 → $x<br>";

$x -= 3;
echo "After x -= 3 → $x<br>";

$x *= 2;
echo "After x *= 2 → $x<br>";

$x /= 4;
echo "After x /= 4 → $x<br>";

$x %= 5;
echo "After x %= 5 → $x<br>";



echo "<h3>(c) Logical Operators</h3>";

$number = 42;
echo "Number = $number<br>";


if ($number >= 1 && $number <= 100 && $number % 2 == 0) {
    echo "✔ $number is between 1 and 100 AND even.<br>";
} else {
    echo "✘ $number does not satisfy both conditions.<br>";
}


if ($number < 1 || $number > 100) {
    echo "$number is outside the range 1–100.<br>";
} else {
    echo "$number is inside the range 1–100.<br>";
}


if (!($number % 2 == 0)) {
    echo "$number is odd.<br>";
} else {
    echo "$number is even.<br>";
}

?>
