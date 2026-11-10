<?php
namespace Intelloctet\FivManageBundle;

use Symfony\Component\AssetMapper\AssetMapperInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

class FivManageBundle extends AbstractBundle
{
    public function loadExtension(
        array $config,
        ContainerConfigurator $configurator,
        ContainerBuilder $container,
    ): void {
        $configurator->import('../config/services.yaml');
    }

    public function prependExtension(
        ContainerConfigurator $container,
        ContainerBuilder $builder,
    ): void {
         if (!interface_exists(AssetMapperInterface::class)) {
            return;
        }

        $metadata = $builder->getParameter('kernel.bundles_metadata');

        if (!isset($metadata['FrameworkBundle'])) {
            return;
        }

        $builder->prependExtensionConfig('framework', [
            'asset_mapper' => [
                'paths' => [
                    __DIR__ . '/../assets/dist' => '@FivManage',
                ],
            ],
        ]);
    }
}