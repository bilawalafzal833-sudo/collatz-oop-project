<?php
include("CollatzHistogram.php");

// create child class object
$collatz = new CollatzHistogram(10);

// interval to analyze
$start = 51;
$end = 100;

// show histogram
$collatz->displayHistogram($start, $end);

// showing stats
echo "<br><strong>Statistics:</strong><br>";
$collatz->statistics($start, $end);
?>