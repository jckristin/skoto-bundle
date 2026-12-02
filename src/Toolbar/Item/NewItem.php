<?php

namespace Intelloctet\SkotoBundle\Toolbar\Item;

use Intelloctet\SkotoBundle\Toolbar\AbstractSkotoToolbarItem;
use Override;

class NewItem extends AbstractSkotoToolbarItem
{
    public function getId(): string
    {
        return 'new';
    }

    public function getLabel(): string
    {
        return 'New';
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
        return 1;
    }

    public function getPriority(): int
    {
        return 10;
    }

    public function getGroup(): string
    {
        return 'scout';
    }
}