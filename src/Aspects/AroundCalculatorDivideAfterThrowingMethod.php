<?php

declare(strict_types=1);

namespace App\Aspects;

use Go\Aop\Aspect;
use Go\Aop\Intercept\MethodInvocation;
use Go\Lang\Annotation\AfterThrowing;
use JsonException;

use function json_encode;
use function sprintf;
use const JSON_THROW_ON_ERROR;

final class AroundCalculatorDivideAfterThrowingMethod implements Aspect
{
    /**
     * @param MethodInvocation $invocation
     * @throws JsonException
     *
     * @return float
     *
     * @AfterThrowing("execution(public App\Calculator->divide(*))")
     */
    public function beforeSubtractMethodExecution(MethodInvocation $invocation): void
    {
        echo sprintf(
            "Calling AfterThrowing Interceptor for %s as division by 0 detected, stop processing, with arguments: %s\n",
            $invocation,
            json_encode($invocation->getArguments(), JSON_THROW_ON_ERROR)
        );

        die();
    }
}
