<?php

declare(strict_types=1);

namespace App;

final class Calculator
{
    public function sum(float $a, float $b): float
    {
        return $a + $b;
    }

    public function multiply(float $a, float $b): float
    {
        return $a * $b;
    }

    public function subtract(float $a, float $b): float
    {
        return $b - $a;
    }

    public function divide(float $a, float $b): float
    {
        if (0 == $b) {
            throw new DivisionByZeroException();
        }

        return $a / $b;
    }
}
