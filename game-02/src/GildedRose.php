<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Updaters\AgedBrieUpdater;
use GildedRose\Updaters\BackstageUpdater;
use GildedRose\Updaters\ConjuredUpdater;
use GildedRose\Updaters\DefaultUpdater;
use GildedRose\Updaters\ItemUpdater;
use GildedRose\Updaters\SulfurasUpdater;

final class GildedRose
{
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->getUpdaterFor($item)->update($item);
        }
    }

    private function getUpdaterFor(Item $item): ItemUpdater
    {
        // Prioridad para los objetos "Conjured"
        if (str_contains($item->name, 'Conjured')) {
            return new ConjuredUpdater();
        }

        // Mapeo del resto de objetos especiales
        return match ($item->name) {
            'Aged Brie' => new AgedBrieUpdater(),
            'Sulfuras, Hand of Ragnaros' => new SulfurasUpdater(),
            'Backstage passes to a TAFKAL80ETC concert' => new BackstageUpdater(),
            default => new DefaultUpdater(),
        };
    }
}
