<?php

declare(strict_types=1);

namespace App\Aspects;

use Go\Core\AspectContainer;
use Go\Core\AspectKernel;

final class ApplicationAspectKernel extends AspectKernel
{
    protected function configureAop(AspectContainer $container): void
    {
        $container->registerAspect(new BeforeEachPublicMethod());
        $container->registerAspect(new AroundCalculatorSubtractMethod());
        $container->registerAspect(new AroundCalculatorDivideAfterThrowingMethod());
    }
}
