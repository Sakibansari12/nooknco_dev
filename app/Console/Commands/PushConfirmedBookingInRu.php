<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TblHome;
use App\Models\RuPropertyPrice;
use App\helper\MasterHelper;
use App\Models\PropertyBooking;
use Carbon\Carbon;

class PushConfirmedBookingInRu extends Command{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'PushConfirmedBookingInRu';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import or Update RU property price';
    /**
     * Execute the console command.
     */
    public function handle(){
        set_time_limit(0);
        try {
            $bookings= PropertyBooking::whereNotNull('razorpay_order_id')->whereIn('channel', ['Offline', 'Website', 'Quotation'])->where('property_booking_status', 'Confirmed')->where('payment_status', 'Paid')->where('is_pushed_on_ru', 0)->whereBetween('created_at', [Carbon::now()->subMinutes(5), Carbon::now()])->get();
            foreach($bookings as $key=>$booking){
                $xml = reservationXmlRequest($booking);
                $ruResponse = MasterHelper::makeXmlRequest(reservationXmlRequest($xml));
                if(isset($ruResponse['data']['ReservationID'])  && $ruResponse['data']['ReservationID'] !="0"){
                    PropertyBooking::where('id', $booking->id)->update(['ru_booking_id'=>$ruResponse['data']['ReservationID'], 'booking_id'=>$ruResponse['data']['ReservationID'], 'is_pushed_on_ru'=>1]);
        
                }
                else{
                   PropertyBooking::where('id', $booking->id)->update(['ru_response'=>json_encode($ruResponse, true)]); 
                }
            }
        }
        catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
}
