<?php

namespace Intelloctet\FivManageBundle\Toolbar;

use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

class FivManageToolbarBuilder
{
    /** @param iterable<AbstractFivManageToolbarItem> $items */
    public function __construct(
        #[AutowireIterator('fiv_manage.toolbar_item')]
        private readonly iterable $items,
        private readonly AuthorizationCheckerInterface $auth,
    ) {}

    /** @return AbstractFivManageToolbarItem[] */
    public function getItems(): array
    {
        $indexed = [];

        foreach ($this->items as $item) {
            // Optionnel : Filtrage par rôle (à décommenter si besoin)
            // if ($item->getRole() && !$this->auth->isGranted($item->getRole())) {
            //     continue;
            // }

            $id = $item->getId();
            
            // Déduplication : on garde l'élément avec la priorité la plus haute
            if (!isset($indexed[$id]) || $item->getPriority() > $indexed[$id]->getPriority()) {
                $indexed[$id] = $item;
            }
        }

        // On réindexe le tableau (0, 1, 2...) pour que usort fonctionne bien
        $items = array_values($indexed);

        // ✅ Tri par position CROISSANTE ($a <=> $b)
        usort($items, fn($a, $b) => $a->getPosition() <=> $b->getPosition());

        return $items;
    }
}