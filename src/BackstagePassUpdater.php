<?php

declare(strict_types=1);

namespace GildedRose;

final class BackstagePassUpdater extends ItemUpdater
{
    private const DOUBLE_INCREASE_SELL_IN_THRESHOLD = 10;
    private const TRIPLE_INCREASE_SELL_IN_THRESHOLD = 5;

    protected function updateQualityBeforeSellInDecreases(Item $inventoryItem): void
    {
        $this->increaseQuality($inventoryItem);

        if ($inventoryItem->sellIn <= self::DOUBLE_INCREASE_SELL_IN_THRESHOLD) {
            $this->increaseQuality($inventoryItem);
        }

        if ($inventoryItem->sellIn <= self::TRIPLE_INCREASE_SELL_IN_THRESHOLD) {
            $this->increaseQuality($inventoryItem);
        }
    }

    protected function updateQualityAfterSellInDecreases(Item $inventoryItem): void
    {
        if ($this->isExpired($inventoryItem)) {
            $this->resetQualityToMinimum($inventoryItem);
        }
    }
}
