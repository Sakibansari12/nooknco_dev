<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PropertyBooking;
use App\Mail\BookingInvoiceEmail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\BookingCancellationEmail;
use App\helper\MasterHelper;
use Carbon\Carbon;
use Mail;

class RelaseBookingDatesCommand extends Command{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'RelaseBookingDatesCommand';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'release booking dates commands';
    /**
     * Execute the console command.
     */
    public function handle(){
        set_time_limit(0);
        try {
            $bookingList = PropertyBooking::with('property')->where('channel', 'Booking.com')->where('payment_status', 'Pending')->where('created_at', '<=', Carbon::now()->subMinutes(30))->get();
            foreach($bookingList as $bookingDetail){
             
                $xml = "<Push_PutAvbUnits_RQ>
                <Authentication>
                    <UserName>".config('ru.RU_USER_NAME')."</UserName>
                    <Password>".config('ru.RU_PASSWORD')."</Password>
                </Authentication>
                <MuCalendar PropertyID='".$bookingDetail->property->ru_property_id."'>
                    <Date From='".date('Y-m-d', strtotime($bookingDetail->checkin_date))."' To='".date('Y-m-d', strtotime($bookingDetail->checkout_date))."'>
                        <U>1</U>
                
                    </Date>
                </MuCalendar>
            </Push_PutAvbUnits_RQ>";
             $xmlResponse = MasterHelper::makeXmlRequest($xml);
                dd($xmlResponse);
                
                $customerDetail = json_decode($bookingDetail->customer_detail);
                Mail::to($customerDetail->email)->send(new BookingCancellationEmail(array('mailData'=>['bookingDetail'=>$bookingDetail], 'type'=>'customer')));
               
            }
        }
        catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
}
