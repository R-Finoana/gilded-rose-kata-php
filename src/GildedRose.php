<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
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
        $itemUpdater = ItemUpdaterFactory::for($inventoryItem);
        $itemUpdater->update($inventoryItem);
    }
}
