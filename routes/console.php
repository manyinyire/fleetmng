<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Schedule invoice generation (runs daily at midnight)
Schedule::command('invoices:generate')->daily();

// Schedule subscription billing checks (runs daily)
Schedule::command('subscriptions:process-billing')->daily();

// Schedule account suspension for overdue payments (runs daily)
Schedule::command('subscriptions:suspend-overdue')->daily();
