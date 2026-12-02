<?php

namespace App\Filament\DeskWidgets;

use App\Models\RecitationPlay;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Audio', (string) RecitationPlay::query()->count())
                ->description('Tilawahplay')
                ->color('primary'),
            Stat::make('Households', (string) CircleMember::query()->count())
                ->description('Islam')
                ->color('success'),
        ];
    }
}
