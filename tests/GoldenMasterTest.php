<?php

declare(strict_types=1);

namespace Tests;

use ApprovalTests\Approvals;
use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GoldenMasterTest extends TestCase
{
    public function testThreeDays(): void
    {
        $items = [
            new Item('normal item', 10, 20),
            new Item('normal item at zero quality', 5, 0),
            new Item('normal item expired', 0, 8),
            new Item('Aged Brie', 2, 0),
            new Item('Aged Brie near max', 2, 49),
            new Item('Aged Brie expired', 0, 40),
            new Item('Sulfuras, Hand of Ragnaros', 0, 80),
            new Item('Sulfuras, Hand of Ragnaros', -1, 80),
            new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20),
            new Item('Backstage passes to a TAFKAL80ETC concert', 10, 20),
            new Item('Backstage passes to a TAFKAL80ETC concert', 5, 20),
            new Item('Backstage passes to a TAFKAL80ETC concert', 0, 20),
            new Item('Backstage passes to a TAFKAL80ETC concert', 5, 49),
            new Item('Conjured Mana Cake', 3, 6),
        ];

        $app = new GildedRose($items);
        $days = 3;
        $output = '';

        for ($day = 0; $day <= $days; $day++) {
            $output .= "-------- day {$day} --------" . PHP_EOL;
            $output .= 'name, sellIn, quality' . PHP_EOL;
            foreach ($items as $item) {
                $output .= $item . PHP_EOL;
            }
            if ($day < $days) {
                $output .= PHP_EOL;
                $app->updateQuality();
            }
        }

        Approvals::verifyString($output);
    }
}
