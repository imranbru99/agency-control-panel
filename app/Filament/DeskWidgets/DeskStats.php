<?php

namespace App\Filament\DeskWidgets;

use App\Models\AgencyControlPanelRecord;
use App\Models\AgencyControlPanelParty;
use App\Models\AgencyControlPanelCash;
use App\Models\AgencyControlPanelCrew;
use App\Models\AgencyControlPanelSupply;
use App\Models\AgencyControlPanelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Agency Control Panel', (string) AgencyControlPanelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Agency Control Panel', (string) AgencyControlPanelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live party rows')->color('primary'),            Stat::make('Money · Boldfield', (string) AgencyControlPanelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Oslo', (string) AgencyControlPanelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Agency Control Panel', (string) AgencyControlPanelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Boldfield', (string) AgencyControlPanelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live diary rows')->color('primary'),
        ];
    }
}
