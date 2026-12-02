<?php

namespace Intelloctet\SkotoBundle\Twig;

use Intelloctet\SkotoBundle\Toolbar\SkotoToolbarRenderer;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class SkotoToolbarExtension extends AbstractExtension
{
    public function __construct(
        private readonly SkotoToolbarRenderer $renderer,
    ) {}

    public function getFunctions(): array
    {
        return [
            new TwigFunction('skoto_toolbar', $this->renderer->render(...), ['is_safe' => ['html']]),
        ];
    }
}