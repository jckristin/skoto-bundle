<?php
namespace Intelloctet\FivManageBundle\Service\Provider;

use Matsiro\Contracts\Menu\NavbarMenuItem;
use Matsiro\Contracts\Menu\NavbarMenuProviderInterface;

class FivManageMenuProvider implements NavbarMenuProviderInterface
{
    public function getMenuItems(): array
    {
        return [
            new NavbarMenuItem(
                label: 'Fivondronana',
                route: 'fiv_manage_dashboard',
                routeParams: [],
                icon: 'heroicons:briefcase',
                role: null,
                priority: 100,
            )
        ];
    }
}