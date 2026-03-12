<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PropertyBooking;
use App\Models\PropertyBookingPaymentRequest;
use App\Mail\BookingConfirmationEmail;
use App\helper\MasterHelper;
use Razorpay\Api\Api;
use Carbon\Carbon;
use Mail;

class CheckBookingPaymentStatus extends Command{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'CheckBookingPaymentStatus';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'check booking payment status';
    /**
     * Execute the console command.
     */ 
    public function handle(){
        set_time_limit(0);
        try { 
            $this->api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
            $bookingList = PropertyBooking::with('property')->whereIn('channel', ['Website', 'Offline'])->whereNotNull('razorpay_order_id')->withTrashed()->where('property_booking_status', 'Requested')->where('payment_status', 'Pending')->whereBetween('created_at', [Carbon::now()->subMinutes(30), Carbon::now()])->get();
            //$bookingList = PropertyBooking::with('property')->whereIn('channel', ['Website', 'Offline'])->where('booking_id', '52266007')->get();
            if($bookingList->count() > 0){
                foreach($bookingList as $booking){
                    
                    if($booking->channel == 'Website'){
                        $order = $this->api->order->fetch($booking->razorpay_order_id);
                        if($order['status'] =='paid'){
                            if ($booking->trashed()) {
                                $booking->restore();
                            }
                            $ruResponse = MasterHelper::makeXmlRequest(reservationXmlRequest($booking));
                            if(isset($ruResponse['data']['ReservationID'])  && $ruResponse['data']['ReservationID'] !="0"){
                                PropertyBooking::where('id', $booking->id)->update(['ru_booking_id'=>$ruResponse['data']['ReservationID'], 'booking_id'=>$ruResponse['data']['ReservationID'], 'is_pushed_on_ru'=>1]);
                                $customerDetails = json_decode($booking->customer_detail);
                                Mail::to($customerDetails->email)->send(new BookingConfirmationEmail(array('mailData'=>$booking, 'type'=>'customer')));
                                Mail::to('reservations@nooknco.com')->send(new BookingConfirmationEmail(array('mailData'=>$booking, 'type'=>'customer')));
                            }
                            else{
                                PropertyBooking::where('id', $booking->id)->update(['ru_response'=>json_encode($ruResponse, true)]); 
                            }
                            blockPropertyAvailabilityInRuNook(
                                $booking->property->ru_property_id,
                                date('Y-m-d', strtotime($booking->checkin_date)),
                                date('Y-m-d', strtotime($booking->checkout_date))
                            );
                        }
                    }
                    else{
                        $paymentRequest = PropertyBookingPaymentRequest::where('property_booking_id', $booking->id)->where('payment_mode', 'Razorpay')->where('booking_request_status', 'Pending')->first();
                       
                        if($paymentRequest){
                            $order = $this->api->invoice->fetch($paymentRequest->payment_link_id);
                            
                            if($order['status'] =='paid'){
                                if ($booking->trashed()) {
                                    $booking->restore();
                                }
                                $paymentRequest->booking_request_status = 'Payment Received';
                                $paymentRequest->link_status = 'paid';
                                $paymentRequest->save();
                                $ruResponse = MasterHelper::makeXmlRequest(reservationXmlRequest($booking));
                                if(isset($ruResponse['data']['ReservationID'])  && $ruResponse['data']['ReservationID'] !="0"){
                                    PropertyBooking::where('id', $booking->id)->update(['ru_booking_id'=>$ruResponse['data']['ReservationID'], 'booking_id'=>$ruResponse['data']['ReservationID'], 'is_pushed_on_ru'=>1]);
                                    
                                }
                               
                                else{
                                    PropertyBooking::where('id', $booking->id)->update(['ru_response'=>json_encode($ruResponse, true)]); 
                                }
                                blockPropertyAvailabilityInRuNook(
                                    $booking->property->ru_property_id,
                                    date('Y-m-d', strtotime($booking->checkin_date)),
                                    date('Y-m-d', strtotime($booking->checkout_date))
                                );
                                PropertyBooking::where('id', $booking->id)->update(['property_booking_status'=>'Confirmed', 'paid_amount'=>$booking->paid_amount+$paymentRequest->amount, 'booking_id'=>$ruResponse['data']['ReservationID'], 'is_pushed_on_ru'=>1]);
                                $customerDetails = json_decode($booking->customer_detail);
                                Mail::to($customerDetails->email)->send(new BookingConfirmationEmail(array('mailData'=>$booking, 'type'=>'customer')));
                                Mail::to('reservations@nooknco.com')->send(new BookingConfirmationEmail(array('mailData'=>$booking, 'type'=>'customer')));
                            }
                        }    
                    }
                }
            }
        }
        catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
}
