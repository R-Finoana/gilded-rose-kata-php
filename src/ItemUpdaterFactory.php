<?php

declare(strict_types=1);

namespace GildedRose;

final class ItemUpdaterFactory
{
    private const AGED_BRIE_NAME = 'Aged Brie';
    private const BACKSTAGE_PASS_NAME = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS_NAME = 'Sulfuras, Hand of Ragnaros';
    private const CONJURED_ITEM_NAME_PREFIX = 'Conjured';

    public static function for(Item $inventoryItem): ItemUpdater
    {
        return match (true) {
            $inventoryItem->name === self::AGED_BRIE_NAME => new AgedBrieUpdater(),
            $inventoryItem->name === self::BACKSTAGE_PASS_NAME => new BackstagePassUpdater(),
            $inventoryItem->name === self::SULFURAS_NAME => new SulfurasUpdater(),
            str_starts_with($inventoryItem->name, self::CONJURED_ITEM_NAME_PREFIX) => new ConjuredItemUpdater(),
            default => new NormalItemUpdater(),
        };
    }
}
