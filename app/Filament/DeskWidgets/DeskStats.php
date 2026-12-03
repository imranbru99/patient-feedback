<?php

namespace App\Filament\DeskWidgets;

use App\Models\PatientFeedbackRecord;
use App\Models\PatientFeedbackParty;
use App\Models\PatientFeedbackCash;
use App\Models\PatientFeedbackCrew;
use App\Models\PatientFeedbackSupply;
use App\Models\PatientFeedbackDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Patient Feedback', (string) PatientFeedbackRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Patient Feedback', (string) PatientFeedbackParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live party rows')->color('primary'),            Stat::make('Money · Umberyard', (string) PatientFeedbackCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Stockholm', (string) PatientFeedbackCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Patient Feedback', (string) PatientFeedbackSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Umberyard', (string) PatientFeedbackDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live diary rows')->color('primary'),
        ];
    }
}
