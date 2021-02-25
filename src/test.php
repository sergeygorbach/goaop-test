<?php

declare(strict_types=1);

use App\Aspects\ApplicationAspectKernel;
use App\Calculator;
use PHPUnit\Framework\Assert;

require dirname(__DIR__) . '/vendor/autoload.php';

$applicationAspectKernel = ApplicationAspectKernel::getInstance();
$applicationAspectKernel->init([
    'debug'        => true, // use 'false' for production mode
    'appDir'       => __DIR__ . '/..', // Application root directory
    'cacheDir'     => __DIR__ . '/../cache/aop', // Cache directory
    // Include paths restricts the directories where aspects should be applied, or empty for all source files
    'includePaths' => [
        __DIR__ . '/../src/'
    ]
]);


$calculator = new Calculator();

$result = $calculator->sum(1, 2);
echo "{$result}\n";

echo $calculator->multiply(1, 2);
echo "\n";

$result = $calculator->subtract(2, 1);
Assert::assertSame(1.0, $result);
echo "{$result}\n";

$result = $calculator->divide(1, 2);
echo "{$result}\n";

// Division by 0
$result = $calculator->divide(1, 0);
echo "{$result}\n";
