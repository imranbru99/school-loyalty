<?php

namespace App\Filament\DeskWidgets;

use App\Models\SchoolLoyaltyRecord;
use App\Models\SchoolLoyaltyParty;
use App\Models\SchoolLoyaltyCash;
use App\Models\SchoolLoyaltyCrew;
use App\Models\SchoolLoyaltySupply;
use App\Models\SchoolLoyaltyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('School Loyalty', (string) SchoolLoyaltyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · School Loyalty', (string) SchoolLoyaltyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Umberroom', (string) SchoolLoyaltyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Casablanca', (string) SchoolLoyaltyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · School Loyalty', (string) SchoolLoyaltySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Umberroom', (string) SchoolLoyaltyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
