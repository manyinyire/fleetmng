<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        Commands\GenerateInvoicesCommand::class,
        Commands\ProcessSubscriptionBillingCommand::class,
        Commands\SuspendOverdueSubscriptionsCommand::class,
    ];

    protected function schedule(Schedule $schedule): void
    {
        // Generate invoices daily at 9 AM
        $schedule->command('invoices:generate')
            ->dailyAt('09:00')
            ->withoutOverlapping();

        // Process subscription billing daily at 10 AM
        $schedule->command('subscriptions:process-billing')
            ->dailyAt('10:00')
            ->withoutOverlapping();

        // Suspend overdue accounts daily at 11 AM
        $schedule->command('subscriptions:suspend-overdue')
            ->dailyAt('11:00')
            ->withoutOverlapping();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
