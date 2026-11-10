<?php

namespace Intelloctet\FivManageBundle\Toolbar\Item;

use Intelloctet\FivManageBundle\Toolbar\AbstractFivManageToolbarItem;
use Override;

class ImportItem extends AbstractFivManageToolbarItem
{
    public function getId(): string
    {
        return 'import';
    }

    public function getLabel(): string
    {
        return 'Import';
    }

    public function getRoute(): ?string
    {
        return null;
    }

    public function getIcon(): ?string
    {
        return 'lsicon:shelf-up-filled';
    }

    #[Override]
    public function getSvgIcon(): ?string
    {
        return '';
    }

    public function getRole(): ?string
    {
        return 'ROLE_USER';
    }

    public function getPosition(): ?int
    {
        return 2;
    }

    public function getPriority(): int
    {
        return 15;
    }

    public function getGroup(): string
    {
        return 'scout';
    }
}