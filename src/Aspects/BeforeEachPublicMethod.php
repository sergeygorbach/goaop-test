<?php

declare(strict_types=1);

namespace App\Aspects;

use Go\Aop\Aspect;
use Go\Aop\Intercept\MethodInvocation;
use Go\Lang\Annotation\Before;
use JsonException;

use function json_encode;
use function sprintf;
use const JSON_THROW_ON_ERROR;

final class BeforeEachPublicMethod implements Aspect
{
    /**
     * @param MethodInvocation $invocation
     * @throws JsonException
     *
     * @Before("execution(public **->*(*))")
     */
    public function beforeSumMethodExecution(MethodInvocation $invocation): void
    {
        echo sprintf(
            "Calling Before Interceptor for each public method: %s, with arguments: %s\n",
            $invocation,
            json_encode($invocation->getArguments(), JSON_THROW_ON_ERROR)
        );
    }
}
