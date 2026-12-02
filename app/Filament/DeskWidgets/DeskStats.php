<?php

namespace App\Filament\DeskWidgets;

use App\Models\RestaurantBudgetRecord;
use App\Models\RestaurantBudgetParty;
use App\Models\RestaurantBudgetCash;
use App\Models\RestaurantBudgetCrew;
use App\Models\RestaurantBudgetSupply;
use App\Models\RestaurantBudgetDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Restaurant Budget', (string) RestaurantBudgetRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Restaurant Budget', (string) RestaurantBudgetParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live party rows')->color('primary'),            Stat::make('Money · Cedardesk', (string) RestaurantBudgetCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Buenos Aires', (string) RestaurantBudgetCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Restaurant Budget', (string) RestaurantBudgetSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Cedardesk', (string) RestaurantBudgetDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live diary rows')->color('primary'),
        ];
    }
}
