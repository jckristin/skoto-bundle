<?php
// repos/seller-bundle/src/Toolbar/AbstractSellerToolbarItem.php

namespace Intelloctet\FivManageBundle\Toolbar;

abstract class AbstractFivManageToolbarItem
{
    abstract public function getId(): string;
    abstract public function getLabel(): string;
    abstract public function getRoute(): ?string;
    public function getRouteParams(): array { return []; }
    public function getUrl(): ?string { return null; }
    public function getIcon(): ?string { return null; }
    public function getSvgIcon(): ?string { return null; }
    public function getRole(): ?string { return null; }
    public function getPosition(): ?int { return null; }
    public function getPriority(): int { return 0; }
    public function getGroup(): string { return 'default'; }
}