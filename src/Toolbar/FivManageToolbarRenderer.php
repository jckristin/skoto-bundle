<?php

namespace Intelloctet\FivManageBundle\Toolbar;

use Twig\Environment;

class FivManageToolbarRenderer
{
    public function __construct(
        private readonly Environment $twig,
        private readonly FivManageToolbarBuilder $builder,
    ) {}

    public function render(): string
    {
        return $this->twig->render('@FivManage/member/toolbar.html.twig', [
            'items' => $this->builder->getItems(),
        ]);
    }
}