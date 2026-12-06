<?php

declare(strict_types=1);

namespace GildedRose;

final class ConjuredItemUpdater extends ItemUpdater
{
    protected function updateQualityBeforeSellInDecreases(Item $inventoryItem): void
    {
        $this->decreaseQualityTwice($inventoryItem);
    }

    protected function updateQualityAfterSellInDecreases(Item $inventoryItem): void
    {
        if ($this->isExpired($inventoryItem)) {
            $this->decreaseQualityTwice($inventoryItem);
        }
    }

    private function decreaseQualityTwice(Item $inventoryItem): void
    {
        $this->decreaseQuality($inventoryItem);
        $this->decreaseQuality($inventoryItem);
    }
}
