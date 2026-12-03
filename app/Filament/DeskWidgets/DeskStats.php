<?php

namespace App\Filament\DeskWidgets;

use App\Models\RecruitmentAgencyRecord;
use App\Models\RecruitmentAgencyParty;
use App\Models\RecruitmentAgencyCash;
use App\Models\RecruitmentAgencyCrew;
use App\Models\RecruitmentAgencySupply;
use App\Models\RecruitmentAgencyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Recruitment Agency', (string) RecruitmentAgencyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Recruitment Agency', (string) RecruitmentAgencyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live party rows')->color('primary'),            Stat::make('Money · Yarrowdock', (string) RecruitmentAgencyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Oslo', (string) RecruitmentAgencyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Recruitment Agency', (string) RecruitmentAgencySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Yarrowdock', (string) RecruitmentAgencyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live diary rows')->color('primary'),
        ];
    }
}
