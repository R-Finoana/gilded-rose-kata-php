<?php

declare(strict_types=1);

namespace GildedRose;

final class ItemUpdaterFactory
{
    private const AGED_BRIE_NAME = 'Aged Brie';
    private const BACKSTAGE_PASS_NAME = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS_NAME = 'Sulfuras, Hand of Ragnaros';

    public static function for(Item $inventoryItem): ItemUpdater
    {
        return match ($inventoryItem->name) {
            self::AGED_BRIE_NAME => new AgedBrieUpdater(),
            self::BACKSTAGE_PASS_NAME => new BackstagePassUpdater(),
            self::SULFURAS_NAME => new SulfurasUpdater(),
            default => new NormalItemUpdater(),
        };
    }
}
