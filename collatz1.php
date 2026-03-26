<?php
// i have used the same calss with minor changes that i submitted in eralier assignment
// Parent Collatz Class
class Collatz {

    private $number; // private variable for encapsulation

    // constructor
    public function __construct($number) {
        $this->number = $number;
    }

    // calculate steps and max value for a single number
    public function calculation($n) {
        $steps = 0;
        $maxValue = $n;

        while ($n != 1) {
            if ($n % 2 == 0) {
                $n = $n / 2;
            } else {
                $n = 3 * $n + 1;
            }

            if ($n > $maxValue) {
                $maxValue = $n;
            }

            $steps++;
        }

        return [$steps, $maxValue];
    }

    // statistics for an interval
    public function statistics($start, $end) {
        $maxSteps = -1;
        $minSteps = 999999;
        $maxReached = -1;

        $numMaxSteps = 0;
        $numMinSteps = 0;
        $numMax = 0;

        for ($i = $start; $i <= $end; $i++) {
            $result = $this->calculation($i);
            $steps = $result[0];
            $maxValue = $result[1];

            if ($steps > $maxSteps) {
                $maxSteps = $steps;
                $numMaxSteps = $i;
            }

            if ($steps < $minSteps) {
                $minSteps = $steps;
                $numMinSteps = $i;
            }

            if ($maxValue > $maxReached) {
                $maxReached = $maxValue;
                $numMax = $i;
            }
        }

        echo "Number with max iterations: $numMaxSteps (Steps: $maxSteps)<br>";
        echo "Number with min iterations: $numMinSteps (Steps: $minSteps)<br>";
        echo "Number with max reached value: $numMax (Value: $maxReached)<br>";
    }
}
?>
