<?php declare(strict_types=1);

use Act\FreeShippingBar\Service\FreeShippingCalculator;
use Act\FreeShippingBar\Subscriber\FreeShippingBarSubscriber;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator->services();

    $services->set(FreeShippingCalculator::class)
        ->args([service('shipping_method.repository')]);

    $services->set(FreeShippingBarSubscriber::class)
        ->args([
            service(FreeShippingCalculator::class),
            service(SystemConfigService::class),
        ])
        ->tag('kernel.event_subscriber');
};
