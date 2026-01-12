<?php

declare(strict_types=1);

namespace GildedRose\Updaters;

use GildedRose\Item;

class BackstageUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
        $this->increaseQuality($item);

        if ($item->sellIn <= 10) {
            $this->increaseQuality($item);
        }

        if ($item->sellIn <= 5) {
            $this->increaseQuality($item);
        }

        $item->sellIn--;

        if ($item->sellIn < 0) {
            $item->quality = 0;
        }
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < 50) {
            $item->quality++;
        }
    }
}
