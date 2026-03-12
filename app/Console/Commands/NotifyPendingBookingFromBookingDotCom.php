<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PropertyBooking;
use App\Mail\BookingInvoiceEmail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\NotifyPendingBookingFromBookingDotComEmail;
use Carbon\Carbon;
use Mail;
use App\helper\MasterHelper;

class NotifyPendingBookingFromBookingDotCom extends Command{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'NotifyPendingBookingFromBookingDotComJob';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notify admin regarding payment not received for booking';
    /**
     * Execute the console command.
     */
    public function handle(){
        set_time_limit(0);
        try {
            $bookingList = PropertyBooking::with(['property', 'home'])->where('channel', 'Booking.com')->where('property_booking_status', 'Requested')->where('payment_status', 'Pending')->whereBetween('created_at', [Carbon::now()->subMinutes(30), Carbon::now()])->get();
            
            foreach($bookingList as $booking){
                Mail::to('reservations@nooknco.com')->send(new NotifyPendingBookingFromBookingDotComEmail(array('mailData'=>$booking, 'type'=>'customer')));
                Mail::to('amit@idsmail.in')->send(new NotifyPendingBookingFromBookingDotComEmail(array('mailData'=>$booking, 'type'=>'customer')));
            }
        }
        catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
}
