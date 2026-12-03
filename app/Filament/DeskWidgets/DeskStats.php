<?php

namespace App\Filament\DeskWidgets;

use App\Models\LibraryManagerRecord;
use App\Models\LibraryManagerParty;
use App\Models\LibraryManagerCash;
use App\Models\LibraryManagerCrew;
use App\Models\LibraryManagerSupply;
use App\Models\LibraryManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Library Manager', (string) LibraryManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Library Manager', (string) LibraryManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live party rows')->color('primary'),            Stat::make('Money · Beaconroom', (string) LibraryManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Medellin', (string) LibraryManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Library Manager', (string) LibraryManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Beaconroom', (string) LibraryManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live diary rows')->color('primary'),
        ];
    }
}
