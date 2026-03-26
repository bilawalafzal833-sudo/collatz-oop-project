<?php

$number = 123;   
$steps = 0;

echo "Collatz Conjecture (x + 1)<br>";
echo "<br>Starting Number: " . $number ."<br>";


if ($number <= 0) {
    echo "Please enter a positive number instead of " . $number . ".\n";
}
else {
    echo "Sequence: ";
    $original = $number;

    while ($number != 1) {
        echo $number . "  >>  ";

        if ($number % 2 == 0) {
            $number = $number / 2;
        } else {
            $number = 3 * $number + 1;
        }

        $steps++;
    }

    echo "1<br>";
    echo "Total steps: " . $steps;
}


?>