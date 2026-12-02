<?php
namespace Intelloctet\SkotoBundle\Service\Provider;

use Matsiro\Contracts\Menu\NavbarMenuItem;
use Matsiro\Contracts\Menu\NavbarMenuProviderInterface;

class SkotoMenuProvider implements NavbarMenuProviderInterface
{
    public function getMenuItems(): array
    {
        return [
            new NavbarMenuItem(
                label: 'Skoto',
                route: 'skoto_dashboard',
                routeParams: [],
                icon: 'heroicons:briefcase',
                role: null,
                priority: 100,
            )
        ];
    }
}