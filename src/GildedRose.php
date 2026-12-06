<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const MAX_QUALITY = 50;
    private const MIN_QUALITY = 0;
    private const BACKSTAGE_PASS_DOUBLE_INCREASE_SELL_IN_THRESHOLD = 11;
    private const BACKSTAGE_PASS_TRIPLE_INCREASE_SELL_IN_THRESHOLD = 6;
    private const AGED_BRIE_NAME = 'Aged Brie';
    private const BACKSTAGE_PASS_NAME = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS_NAME = 'Sulfuras, Hand of Ragnaros';

    /**
     * @param Item[] $inventoryItems
     */
    public function __construct(
        private array $inventoryItems
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->inventoryItems as $inventoryItem) {
            $this->updateInventoryItem($inventoryItem);
        }
    }

    private function updateInventoryItem(Item $inventoryItem): void
    {
        if (! $this->isAgedBrie($inventoryItem) and ! $this->isBackstagePass($inventoryItem)) {
            if ($this->hasQualityAboveMinimum($inventoryItem)) {
                if (! $this->isSulfuras($inventoryItem)) {
                    $this->decreaseQuality($inventoryItem);
                }
            }
        } else {
            if ($this->hasQualityBelowMaximum($inventoryItem)) {
                $this->increaseQuality($inventoryItem);
                if ($this->isBackstagePass($inventoryItem)) {
                    if ($inventoryItem->sellIn < self::BACKSTAGE_PASS_DOUBLE_INCREASE_SELL_IN_THRESHOLD) {
                        $this->increaseQualityIfBelowMaximum($inventoryItem);
                    }
                    if ($inventoryItem->sellIn < self::BACKSTAGE_PASS_TRIPLE_INCREASE_SELL_IN_THRESHOLD) {
                        $this->increaseQualityIfBelowMaximum($inventoryItem);
                    }
                }
            }
        }

        if (! $this->isSulfuras($inventoryItem)) {
            $this->decreaseSellIn($inventoryItem);
        }

        if ($this->isExpired($inventoryItem)) {
            if (! $this->isAgedBrie($inventoryItem)) {
                if (! $this->isBackstagePass($inventoryItem)) {
                    if ($this->hasQualityAboveMinimum($inventoryItem)) {
                        if (! $this->isSulfuras($inventoryItem)) {
                            $this->decreaseQuality($inventoryItem);
                        }
                    }
                } else {
                    $this->dropQualityToMinimum($inventoryItem);
                }
            } else {
                $this->increaseQualityIfBelowMaximum($inventoryItem);
            }
        }
    }

    private function isAgedBrie(Item $inventoryItem): bool
    {
        return $inventoryItem->name === self::AGED_BRIE_NAME;
    }

    private function isBackstagePass(Item $inventoryItem): bool
    {
        return $inventoryItem->name === self::BACKSTAGE_PASS_NAME;
    }

    private function isSulfuras(Item $inventoryItem): bool
    {
        return $inventoryItem->name === self::SULFURAS_NAME;
    }

    private function isExpired(Item $inventoryItem): bool
    {
        return $inventoryItem->sellIn < 0;
    }

    private function hasQualityAboveMinimum(Item $inventoryItem): bool
    {
        return $inventoryItem->quality > self::MIN_QUALITY;
    }

    private function hasQualityBelowMaximum(Item $inventoryItem): bool
    {
        return $inventoryItem->quality < self::MAX_QUALITY;
    }

    private function increaseQuality(Item $inventoryItem): void
    {
        $inventoryItem->quality = $inventoryItem->quality + 1;
    }

    private function decreaseQuality(Item $inventoryItem): void
    {
        $inventoryItem->quality = $inventoryItem->quality - 1;
    }

    private function increaseQualityIfBelowMaximum(Item $inventoryItem): void
    {
        if ($this->hasQualityBelowMaximum($inventoryItem)) {
            $this->increaseQuality($inventoryItem);
        }
    }

    private function dropQualityToMinimum(Item $inventoryItem): void
    {
        $inventoryItem->quality = self::MIN_QUALITY;
    }

    private function decreaseSellIn(Item $inventoryItem): void
    {
        $inventoryItem->sellIn = $inventoryItem->sellIn - 1;
    }
}
