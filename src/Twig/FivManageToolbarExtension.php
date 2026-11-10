<?php

namespace Intelloctet\FivManageBundle\Twig;

use Intelloctet\FivManageBundle\Toolbar\FivManageToolbarRenderer;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class FivManageToolbarExtension extends AbstractExtension
{
    public function __construct(
        private readonly FivManageToolbarRenderer $renderer,
    ) {}

    public function getFunctions(): array
    {
        return [
            new TwigFunction('fiv_manage_toolbar', $this->renderer->render(...), ['is_safe' => ['html']]),
        ];
    }
}