<?php

namespace Intelloctet\SkotoBundle\Toolbar;

use Twig\Environment;

class SkotoToolbarRenderer
{
    public function __construct(
        private readonly Environment $twig,
        private readonly SkotoToolbarBuilder $builder,
    ) {}

    public function render(): string
    {
        return $this->twig->render('@Skoto/member/toolbar.html.twig', [
            'items' => $this->builder->getItems(),
        ]);
    }
}