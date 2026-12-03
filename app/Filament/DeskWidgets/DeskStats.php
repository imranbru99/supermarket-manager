<?php

namespace App\Filament\DeskWidgets;

use App\Models\SupermarketManagerRecord;
use App\Models\SupermarketManagerParty;
use App\Models\SupermarketManagerCash;
use App\Models\SupermarketManagerCrew;
use App\Models\SupermarketManagerSupply;
use App\Models\SupermarketManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Supermarket Manager', (string) SupermarketManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Supermarket Manager', (string) SupermarketManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Marrowhall', (string) SupermarketManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Berlin', (string) SupermarketManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Supermarket Manager', (string) SupermarketManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Marrowhall', (string) SupermarketManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
