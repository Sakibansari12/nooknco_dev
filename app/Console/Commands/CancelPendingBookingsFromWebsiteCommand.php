<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PropertyBooking;
use App\Mail\BookingInvoiceEmail;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Mail;
use App\helper\MasterHelper;

class CancelPendingBookingsFromWebsiteCommand extends Command{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'CancelPendingBookingsFromWebsiteCommandJob';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cancel pending bookings from website';
    /**
     * Execute the console command.
     */
    public function handle(){
        set_time_limit(0);
        try {
            $bookingList = PropertyBooking::with('property')->where('channel', 'Website')->where('property_booking_status', 'Requested')->where('payment_status', 'Pending')->whereBetween('created_at', [Carbon::now()->subMinutes(120), Carbon::now()])->get();
            foreach($bookingList as $booking){
                $xmlRequest = "<Push_CancelReservation_RQ>
                        <Authentication>
                            <UserName>".config('ru.RU_USER_NAME')."</UserName>
                            <Password>".config('ru.RU_PASSWORD')."</Password>
                        </Authentication>
                        <ReservationID>".$booking->booking_id."</ReservationID>
                        <CancelTypeID>1</CancelTypeID>
                    </Push_CancelReservation_RQ>";
                $ruResponse = MasterHelper::makeXmlRequest($xmlRequest);
                $booking = PropertyBooking::find($booking->id);
                $booking->property_booking_status = 'Canceled';
                $booking->save();
            
            }
        }
        catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
}
