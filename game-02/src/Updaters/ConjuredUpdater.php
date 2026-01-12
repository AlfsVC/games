<?php

declare(strict_types=1);

namespace GildedRose\Updaters;

use GildedRose\Item;

class ConjuredUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
        $item->sellIn--;
        $degrade = ($item->sellIn < 0) ? 4 : 2;
        $item->quality = max(0, $item->quality - $degrade);
    }
}
