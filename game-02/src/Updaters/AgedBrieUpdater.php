<?php

declare(strict_types=1);

namespace GildedRose\Updaters;

use GildedRose\Item;

class AgedBrieUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
        $item->sellIn--;
        $this->increaseQuality($item);
        if ($item->sellIn < 0) {
            $this->increaseQuality($item);
        }
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < 50) {
            $item->quality++;
        }
    }
}
