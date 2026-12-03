<?php

namespace App\Filament\DeskWidgets;

use App\Models\TaxTrackerEducationRecord;
use App\Models\TaxTrackerEducationParty;
use App\Models\TaxTrackerEducationCash;
use App\Models\TaxTrackerEducationCrew;
use App\Models\TaxTrackerEducationSupply;
use App\Models\TaxTrackerEducationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Tax Tracker Education', (string) TaxTrackerEducationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Tax Tracker Education', (string) TaxTrackerEducationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live party rows')->color('primary'),            Stat::make('Money · Cedarroom', (string) TaxTrackerEducationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lagos', (string) TaxTrackerEducationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Tax Tracker Education', (string) TaxTrackerEducationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Cedarroom', (string) TaxTrackerEducationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live diary rows')->color('primary'),
        ];
    }
}
