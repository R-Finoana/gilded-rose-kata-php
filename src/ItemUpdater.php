<?php

declare(strict_types=1);

namespace GildedRose;

abstract class ItemUpdater
{
    protected const MAX_QUALITY = 50;
    protected const MIN_QUALITY = 0;

    public function update(Item $inventoryItem): void
    {
        $this->updateQualityBeforeSellInDecreases($inventoryItem);
        $this->updateSellIn($inventoryItem);
        $this->updateQualityAfterSellInDecreases($inventoryItem);
    }

    abstract protected function updateQualityBeforeSellInDecreases(Item $inventoryItem): void;

    protected function updateSellIn(Item $inventoryItem): void
    {
        $this->decreaseSellIn($inventoryItem);
    }

    abstract protected function updateQualityAfterSellInDecreases(Item $inventoryItem): void;

    protected function decreaseSellIn(Item $inventoryItem): void
    {
        $inventoryItem->sellIn = $inventoryItem->sellIn - 1;
    }

    protected function increaseQuality(Item $inventoryItem): void
    {
        if ($inventoryItem->quality < self::MAX_QUALITY) {
            $inventoryItem->quality = $inventoryItem->quality + 1;
        }
    }

    protected function decreaseQuality(Item $inventoryItem): void
    {
        if ($inventoryItem->quality > self::MIN_QUALITY) {
            $inventoryItem->quality = $inventoryItem->quality - 1;
        }
    }

    protected function resetQualityToMinimum(Item $inventoryItem): void
    {
        $inventoryItem->quality = self::MIN_QUALITY;
    }

    protected function isExpired(Item $inventoryItem): bool
    {
        return $inventoryItem->sellIn < 0;
    }
}
