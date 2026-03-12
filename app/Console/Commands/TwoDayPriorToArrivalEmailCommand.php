<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PropertyBooking;
use App\Mail\TwoDayPriorToArrivalEmail;
use Carbon\Carbon;
use Mail;

class TwoDayPriorToArrivalEmailCommand extends Command{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'TwoDayPriorToArrivalEmailJob';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send Emails To User Two Day Prior To Arrival Email';
    /**
     * Execute the console command.
     */
    public function handle(){
        set_time_limit(0);
        $twoDaysNextDate = date('Y-m-d', strtotime('+2 day'));
        try {
           $bookingList =  PropertyBooking::with('property')->where('checkin_date', $twoDaysNextDate)->get();
           foreach($bookingList as $booking){

                $guestDetail = json_decode($booking->customer_detail);
                Mail::to($guestDetail->email)->send(new TwoDayPriorToArrivalEmail(array('mailData'=>$booking, 'type'=>'customer')));
                if(setting()->booking_manager_email){
                    Mail::to(setting()->booking_manager_email)->send(new TwoDayPriorToArrivalEmail(array('mailData'=>$booking, 'type'=>'booking_manager')));
                }
           }
        }
        catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
}
