<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule custom commands
use Illuminate\Support\Facades\Schedule;

Schedule::command('db:backup')->daily();
Schedule::command('fees:generate-due')->daily();
Schedule::command('fees:audit')->dailyAt('00:05');
