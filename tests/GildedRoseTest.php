<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    private function update(Item $item): Item
    {
        $gildedRose = new GildedRose([$item]);
        $gildedRose->updateQuality();
        return $item;
    }

    public function testNormalItemDegradesByOneBeforeSellDate(): void
    {
        $item = $this->update(new Item('normal', 10, 20));
        $this->assertSame(9, $item->sellIn);
        $this->assertSame(19, $item->quality);
    }

    public function testNormalItemDegradesTwiceAsFastOnSellDate(): void
    {
        $item = $this->update(new Item('normal', 0, 20));
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(18, $item->quality);
    }

    public function testNormalItemDegradesTwiceAsFastAfterSellDate(): void
    {
        $item = $this->update(new Item('normal', -1, 20));
        $this->assertSame(-2, $item->sellIn);
        $this->assertSame(18, $item->quality);
    }

    public function testNormalItemQualityIsNeverNegative(): void
    {
        $item = $this->update(new Item('normal', 5, 0));
        $this->assertSame(4, $item->sellIn);
        $this->assertSame(0, $item->quality);
    }

    public function testNormalItemQualityIsNeverNegativeEvenAfterSellDate(): void
    {
        $item = $this->update(new Item('normal', 0, 0));
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(0, $item->quality);
    }

    public function testAgedBrieIncreasesInQualityBeforeSellDate(): void
    {
        $item = $this->update(new Item('Aged Brie', 2, 0));
        $this->assertSame(1, $item->sellIn);
        $this->assertSame(1, $item->quality);
    }

    public function testAgedBrieIncreasesTwiceAsFastAfterSellDate(): void
    {
        $item = $this->update(new Item('Aged Brie', 0, 0));
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(2, $item->quality);
    }

    public function testAgedBrieQualityNeverExceedsFifty(): void
    {
        $item = $this->update(new Item('Aged Brie', 2, 50));
        $this->assertSame(1, $item->sellIn);
        $this->assertSame(50, $item->quality);
    }

    public function testAgedBrieQualityIsCappedAtFiftyAfterSellDate(): void
    {
        $item = $this->update(new Item('Aged Brie', 0, 49));
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(50, $item->quality);
    }

    public function testSulfurasNeverChangesOnSellDate(): void
    {
        $item = $this->update(new Item('Sulfuras, Hand of Ragnaros', 0, 80));
        $this->assertSame(0, $item->sellIn);
        $this->assertSame(80, $item->quality);
    }

    public function testSulfurasNeverChangesAfterSellDate(): void
    {
        $item = $this->update(new Item('Sulfuras, Hand of Ragnaros', -1, 80));
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(80, $item->quality);
    }

    public function testBackstagePassIncreasesByOneWhenMoreThanTenDaysLeft(): void
    {
        $item = $this->update(new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20));
        $this->assertSame(14, $item->sellIn);
        $this->assertSame(21, $item->quality);
    }

    public function testBackstagePassIncreasesByTwoWhenTenDaysLeft(): void
    {
        $item = $this->update(new Item('Backstage passes to a TAFKAL80ETC concert', 10, 20));
        $this->assertSame(9, $item->sellIn);
        $this->assertSame(22, $item->quality);
    }

    public function testBackstagePassIncreasesByTwoWhenSixDaysLeft(): void
    {
        $item = $this->update(new Item('Backstage passes to a TAFKAL80ETC concert', 6, 20));
        $this->assertSame(5, $item->sellIn);
        $this->assertSame(22, $item->quality);
    }

    public function testBackstagePassIncreasesByThreeWhenFiveDaysLeft(): void
    {
        $item = $this->update(new Item('Backstage passes to a TAFKAL80ETC concert', 5, 20));
        $this->assertSame(4, $item->sellIn);
        $this->assertSame(23, $item->quality);
    }

    public function testBackstagePassIncreasesByThreeWhenOneDayLeft(): void
    {
        $item = $this->update(new Item('Backstage passes to a TAFKAL80ETC concert', 1, 20));
        $this->assertSame(0, $item->sellIn);
        $this->assertSame(23, $item->quality);
    }

    public function testBackstagePassDropsToZeroAfterConcert(): void
    {
        $item = $this->update(new Item('Backstage passes to a TAFKAL80ETC concert', 0, 20));
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(0, $item->quality);
    }

    public function testBackstagePassQualityIsCappedAtFiftyAtTenDays(): void
    {
        $item = $this->update(new Item('Backstage passes to a TAFKAL80ETC concert', 10, 49));
        $this->assertSame(9, $item->sellIn);
        $this->assertSame(50, $item->quality);
    }

    public function testBackstagePassQualityIsCappedAtFiftyAtFiveDays(): void
    {
        $item = $this->update(new Item('Backstage passes to a TAFKAL80ETC concert', 5, 49));
        $this->assertSame(4, $item->sellIn);
        $this->assertSame(50, $item->quality);
    }

    public function testConjuredItemDegradesTwiceAsFastBeforeSellDate(): void
    {
        $item = $this->update(new Item('Conjured Mana Cake', 3, 6));
        $this->assertSame(2, $item->sellIn);
        $this->assertSame(4, $item->quality);
    }

    public function testConjuredItemDegradesTwiceAsFastAfterSellDate(): void
    {
        $item = $this->update(new Item('Conjured Mana Cake', 0, 6));
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(2, $item->quality);
    }

    public function testConjuredItemQualityNeverNegative(): void
    {
        $item = $this->update(new Item('Conjured Mana Cake', 0, 3));
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(0, $item->quality);
    }
}
