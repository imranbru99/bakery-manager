<?php

namespace App\Filament\DeskWidgets;

use App\Models\BakeryManagerRecord;
use App\Models\BakeryManagerParty;
use App\Models\BakeryManagerCash;
use App\Models\BakeryManagerCrew;
use App\Models\BakeryManagerSupply;
use App\Models\BakeryManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Bakery Manager', (string) BakeryManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Bakery Manager', (string) BakeryManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live party rows')->color('primary'),            Stat::make('Money · Hearthhall', (string) BakeryManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Medellin', (string) BakeryManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Bakery Manager', (string) BakeryManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Hearthhall', (string) BakeryManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live diary rows')->color('primary'),
        ];
    }
}
