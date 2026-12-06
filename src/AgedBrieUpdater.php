<?php

declare(strict_types=1);

namespace GildedRose;

final class AgedBrieUpdater extends ItemUpdater
{
    protected function updateQualityBeforeSellInDecreases(Item $inventoryItem): void
    {
        $this->increaseQuality($inventoryItem);
    }

    protected function updateQualityAfterSellInDecreases(Item $inventoryItem): void
    {
        if ($this->isExpired($inventoryItem)) {
            $this->increaseQuality($inventoryItem);
        }
    }
}
