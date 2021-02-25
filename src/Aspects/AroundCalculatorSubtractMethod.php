<?php

declare(strict_types=1);

namespace App\Aspects;

use Go\Aop\Aspect;
use Go\Aop\Intercept\MethodInvocation;
use Go\Lang\Annotation\Around;
use JsonException;

use function json_encode;
use function sprintf;
use const JSON_THROW_ON_ERROR;

final class AroundCalculatorSubtractMethod implements Aspect
{
    /**
     * @param MethodInvocation $invocation
     * @throws JsonException
     *
     * @return float
     *
     * @Around("execution(public App\Calculator->subtract(*))")
     */
    public function beforeSubtractMethodExecution(MethodInvocation $invocation): float
    {
        echo sprintf(
            "Calling Around Interceptor for %s as it has an error (fixed), with arguments: %s\n",
            $invocation,
            json_encode($invocation->getArguments(), JSON_THROW_ON_ERROR)
        );

        [$a, $b] = $invocation->getArguments();

        return $a - $b;
    }
}
