<?php
include("Collatz1.php");

// child class inherits from Collatz
class CollatzHistogram extends Collatz {

    // constants used in Collatz formula
    const MULTIPLIER = 3;
    const INCREMENT = 1;
    const DIVISOR = 2;

    // override calculation to use constants
    public function calculation($n) {
        $steps = 0;
        $maxValue = $n;

        while ($n != 1) {
            if ($n % self::DIVISOR == 0) {
                $n = $n / self::DIVISOR;
            } else {
                $n = self::MULTIPLIER * $n + self::INCREMENT;
            }

            if ($n > $maxValue) {
                $maxValue = $n;
            }

            $steps++;
        }

        return [$steps, $maxValue];
    }

    // histogram method
    public function histogram($start, $end) {
        $histogram = [];

        for ($i = $start; $i <= $end; $i++) {
            $result = $this->calculation($i); // now uses constants
            $steps = $result[0];

            if (!isset($histogram[$steps])) {
                $histogram[$steps] = 1;
            } else {
                $histogram[$steps]++;
            }
        }

        return $histogram;
    }

    // display histogram
    public function displayHistogram($start, $end) {
        $hist = $this->histogram($start, $end);
        echo "<h3>Collatz Histogram from $start to $end</h3>";
        foreach ($hist as $steps => $count) {
    
            if ($count == 1) {
                echo "Steps $steps : $count number <br>";
            } else {
                echo "Steps $steps : $count numbers <br>";
            }


            
        }
    }
}
?>