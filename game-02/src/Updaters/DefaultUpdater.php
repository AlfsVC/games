<?php

declare(strict_types=1);

namespace GildedRose\Updaters;

use GildedRose\Item;

class DefaultUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
        $item->sellIn--;

        $degradeRate = ($item->sellIn < 0) ? 2 : 1;
        $item->quality = max(0, $item->quality - $degradeRate);
    }
}
