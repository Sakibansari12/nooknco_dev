<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblHome;
use App\Models\RuPropertyAvailability;
use App\Models\RuPropertyPrice;
use App\Models\BookingGuestId;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BookingExport;
use App\helper\MasterHelper;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\PropertyBooking;
use App\Models\PropertyBookingPaymentRequest;
use App\Models\TblCompany;
use Rmunate\Utilities\SpellNumber;
use App\Mail\BookingConfirmationEmail;
use Carbon\Carbon;
use DB;
use Mail;
use hash;



class PayuController extends Controller{


    public function payu(){
        $payuUrl = env('PAYU_BASE_URL');
        $key = env('PAYU_MERCHANT_KEY');
        $salt = env('PAYU_SALT');

        $cart = session('cart');
        $homeDetail = TblHome::with('images')->where('id', $cart->property_id)->first();
        
        $customerInfo = json_decode($cart->customer_detail);
        $txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
        $amount = $cart->payable_amount; 
        $firstname = $customerInfo->first_name.' '.$customerInfo->last_name;
        $email = $customerInfo->email;
        $phone = $customerInfo->mobile_number;
        $productinfo = $homeDetail->home_name." Booking Payment";
        $surl =route('payu.success');
        $furl =route('payu.failure');

        $hashString = $key . '|' . $txnid . '|' . $amount . '|' . $productinfo . '|' . $firstname . '|' . $email . '|||||||||||' . $salt;
        // Generate the hash
        $hash = hash('sha512', $hashString);
        session(['hash'=>$hash, 'txnid'=>$txnid]);
        $data = [
            'key' => $key,
            'txnid' => $txnid,
            'amount' => $amount,
            'productinfo' => $productinfo,
            'firstname' => $firstname,
            'email' => $email,
            'phone' => $phone,
            'surl' => route('payu.success'),
            'furl' => route('payu.failure'),
            'hash' => $hash,
        ];
        session(['payuDetail'=>$data, 'hash']);
        DB::table('temp_bookings')->insert(['txnid'=>$txnid, 'booking_detail'=>json_encode((array)session('cart')), 'payuDetail'=>json_encode($data)]);
        return view('frontend.payu', compact('data', 'payuUrl', 'cart', 'homeDetail'));
    }

    public function success(Request $request){
        $payuResponse = $request->all();
        $txnid = $payuResponse['txnid'];
        $cartDetail = DB::table('temp_bookings')->where('txnid', $txnid)->first();
        $cart = json_decode($cartDetail->booking_detail);
        $payuDetail = json_decode($cartDetail->payuDetail);

        if($cartDetail){
            //if(session('payuDetail')['hash'] ==  $payuResponse['hash']){
                $cart = (array)$cart;
                $cart['transcation_id'] = $payuDetail->txnid;
                $cart['paid_amount'] = $payuDetail->amount;
                $cart['booking_status'] = 'paid';
                $cart['property_booking_status'] = 'Confirmed';
                $cart['payment_status'] = 'Paid';
            
                $booking = new PropertyBooking();
                $booking->fill($cart);
                $booking->save();
        
                $customerInfo = json_decode($booking->customer_detail);
                $paymentRequestDetail = new PropertyBookingPaymentRequest();
                $paymentRequestDetail->booking_request_id = rand(10000000, 99999999);
                $paymentRequestDetail->property_booking_id = $booking->id;
                $paymentRequestDetail->name = $customerInfo->first_name.' '.$customerInfo->last_name;
                $paymentRequestDetail->email = $customerInfo->email;
                $paymentRequestDetail->amount = $payuDetail->amount;
                $paymentRequestDetail->payment_mode = 'Payu';
                $paymentRequestDetail->booking_request_status = 'Payment received';
                $paymentRequestDetail->note = 'Payment received';
                $paymentRequestDetail->save();
                $bookingDetail = $booking->load('property');

                DB::table('booking_guest_ids')->insert(['name'=>$customerInfo->first_name.' '.$customerInfo->last_name, 'email'=>$customerInfo->email, 'mobile_no'=>$customerInfo->mobile_number]);

                blockPropertyAvailabilityInRu($bookingDetail->property->ru_property_id, $cart['checkin_date'] , $cart['checkout_date']);
                $email = $payuDetail->email;
                Mail::to($email)->send(new BookingConfirmationEmail(array('mailData'=>$bookingDetail, 'type'=>'customer')));
                if($bookingDetail->property->admin_emails){
                    if(isset($bookingDetail->property->admin_emails->vacation_manager_email) && $bookingDetail->property->admin_emails->vacation_manager_email){
                        Mail::to($bookingDetail->property->admin_emails->vacation_manager_email)->send(new BookingConfirmationEmail(array('mailData'=>$bookingDetail, 'type'=>'booking_manager')));
                    }
                }
                if($bookingDetail->property->admin_emails){
                    if(isset($bookingDetail->property->admin_emails->account_team_email) && $bookingDetail->property->admin_emails->account_team_email){
                        Mail::to($bookingDetail->property->admin_emails->account_team_email)->send(new BookingConfirmationEmail(array('mailData'=>$bookingDetail, 'type'=>'account_manager')));
                    }
                }
                if($bookingDetail->property->admin_emails){
                    if(isset($bookingDetail->property->admin_emails->site_team_manager_email) && $bookingDetail->property->admin_emails->site_team_manager_email){
                        Mail::to($bookingDetail->property->admin_emails->site_team_manager_email)->send(new BookingConfirmationEmail(array('mailData'=>$bookingDetail, 'type'=>'site_team_manager')));
                    }
                }
                if($bookingDetail->property->user_id){
                    if($bookingDetail->property->owner){
                        Mail::to($bookingDetail->property->owner->email)->send(new BookingConfirmationEmail(array('mailData'=>$bookingDetail, 'type'=>'owner')));
                    }    
                }
            //}
            return redirect()->route('booking.thankyou', $booking->id);
        }
        else{
            dd('Something Went Wrong');
        }    
    }


    public function failure(Request $request){
        dd('Something Went Wrong Please try again');
    }

    public function thankyou($id){
        dd('Something Went Wrong Please try again');
    }
}
