<?php
declare(strict_types=1);

namespace Kurozumi\WebScraperBundle;

use Kurozumi\WebScraperBundle\DependencyInjection\Compiler\ScraperRegistrationPass;
use Symfony\Component\DependencyInjection\Compiler\PassConfig;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class WebScraperBundle extends Bundle
{
    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        $container->addCompilerPass(new ScraperRegistrationPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, 10);
    }
}