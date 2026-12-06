<?php

declare(strict_types=1);

namespace VHUG\Contao\Privacy;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use VHUG\Contao\Privacy\Twig\PrivacyExtension;

class ContaoPrivacyBundle extends AbstractBundle
{
    public function getPath(): string
    {
        return __DIR__;
    }

    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->services()
            ->set(PrivacyExtension::class)
            ->autowire()
            ->tag('twig.extension');
    }
}
