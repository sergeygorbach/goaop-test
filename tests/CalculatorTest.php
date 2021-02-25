<?php

declare(strict_types=1);

namespace App\Tests;

use App;
use PHPUnit\Framework\TestCase;

final class CalculatorTest extends TestCase
{
    public function testSum(): void
    {
        // Arrange
        $calculator = new Calculator();

        // Act
        $sum = $calculator->sum(1, 2);

        // Assert
        self::assertEquals(3, $sum);
    }
}
