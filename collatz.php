<?php

class Collatz {

    private $number;

    public function __construct($number) {
        $this->number = $number;
    }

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

        echo "Number with MAX iterations: $numMaxSteps (Steps: $maxSteps)<br>";
        echo "Number with MIN iterations: $numMinSteps (Steps: $minSteps)<br>";
        echo "Number with MAX reached value: $numMax (Value: $maxReached)<br>";
    }
}

?>