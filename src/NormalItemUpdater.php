<?php

declare(strict_types=1);

namespace GildedRose;

final class NormalItemUpdater extends ItemUpdater
{
    protected function updateQualityBeforeSellInDecreases(Item $inventoryItem): void
    {
        $this->decreaseQuality($inventoryItem);
    }

    protected function updateQualityAfterSellInDecreases(Item $inventoryItem): void
    {
        if ($this->isExpired($inventoryItem)) {
            $this->decreaseQuality($inventoryItem);
        }
    }
}
