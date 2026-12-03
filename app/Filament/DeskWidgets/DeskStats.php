<?php

namespace App\Filament\DeskWidgets;

use App\Models\WeeklyFarmReviewRecord;
use App\Models\WeeklyFarmReviewParty;
use App\Models\WeeklyFarmReviewCash;
use App\Models\WeeklyFarmReviewCrew;
use App\Models\WeeklyFarmReviewSupply;
use App\Models\WeeklyFarmReviewDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Weekly Farm Review', (string) WeeklyFarmReviewRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Weekly Farm Review', (string) WeeklyFarmReviewParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Silverpost', (string) WeeklyFarmReviewCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Paris', (string) WeeklyFarmReviewCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Weekly Farm Review', (string) WeeklyFarmReviewSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Silverpost', (string) WeeklyFarmReviewDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
