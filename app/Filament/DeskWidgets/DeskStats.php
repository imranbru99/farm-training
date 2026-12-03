<?php

namespace App\Filament\DeskWidgets;

use App\Models\FarmTrainingRecord;
use App\Models\FarmTrainingParty;
use App\Models\FarmTrainingCash;
use App\Models\FarmTrainingCrew;
use App\Models\FarmTrainingSupply;
use App\Models\FarmTrainingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Farm Training', (string) FarmTrainingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Farm Training', (string) FarmTrainingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live party rows')->color('primary'),            Stat::make('Money · Sablepost', (string) FarmTrainingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Singapore', (string) FarmTrainingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Farm Training', (string) FarmTrainingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Sablepost', (string) FarmTrainingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live diary rows')->color('primary'),
        ];
    }
}
