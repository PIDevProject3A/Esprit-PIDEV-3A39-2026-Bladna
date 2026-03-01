<?php

namespace App\Service;

use App\Entity\WasteCollection;

class WasteCollectionManager
{
    /**
     * Validate the business rules for a waste collection.
     *
     * @throws \InvalidArgumentException when one of the rules is violated
     */
    public function validate(WasteCollection $wc): bool
    {
        if (empty($wc->getLocation())) {
            throw new \InvalidArgumentException('La localisation est obligatoire');
        }

        if (null === $wc->getWasteType()) {
            throw new \InvalidArgumentException('Le type de d\u00e9chet est obligatoire');
        }

        if (null === $wc->getQuantity() || $wc->getQuantity() <= 0) {
            throw new \InvalidArgumentException('La quantité doit être positive');
        }

        if (null === $wc->getCollectionDate()) {
            throw new \InvalidArgumentException('La date de collecte est obligatoire');
        }

        return true;
    }
}
