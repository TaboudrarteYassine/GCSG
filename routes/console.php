<?php

use App\Jobs\CheckExpiringLicencesJob;
use App\Jobs\CheckOverdueTicketsJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule automated jobs
Schedule::job(new CheckExpiringLicencesJob)->daily()->at('08:00');
Schedule::job(new CheckOverdueTicketsJob)->hourly();
