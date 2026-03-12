<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;


class Kernel extends ConsoleKernel{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void{
        $schedule->command('urpp:job')->dailyAt('00:00');
        $schedule->command('app:test')->dailyAt('00:00');
        $schedule->command('propertyAvailabilityJob')->dailyAt('00:00');
        $schedule->command('TwoDayPriorToArrivalEmailJob')->dailyAt('12:00');
        $schedule->command('DayOfArrivalEmailCommandJob')->dailyAt('09:00');
        $schedule->command('CreateInvoiceEmailCommand')->dailyAt('14:00');
        $schedule->command('RelaseBookingDatesCommand')->dailyAt('14:00');
        $schedule->command('CancelPendingBookingsFromWebsiteCommandJob');
        $schedule->command('NotifyPendingBookingFromBookingDotComJob');
        $schedule->command('UpdatePropertyPriceBeforeTodayJob');
        $schedule->command('SyncMinStayCommandJob');
        $schedule->command('UpdateExtrnalBookings');
        $schedule->command('job:getRuBookings');
        $schedule->command('PushConfirmedBookingInRu');
        $schedule->command('CheckBookingPaymentStatus');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void{
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
