<?php

namespace App\Http\Controllers;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Livewire\Mechanisms\FrontendAssets\FrontendAssets;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\helper\MasterHelper;
use App\Models\PropertyBooking;
use App\Models\TblHome;
use App\Models\PropertyBookingPaymentRequest;
use App\Mail\BookingConfirmationEmail;
use App\Mail\PaymentRequestConfirmationEmail;
use Carbon\Carbon;
use Mail;


class BookingPartPaymentController extends Controller{

    public function index($id){
        try {
            $id = base64_decode($id);
            $paymentRequest = PropertyBookingPaymentRequest::with('booking')->where('id', $id)->first();
            return view('frontend.booking-part-payment', compact('paymentRequest'));
        }
        catch (\Exception $e) {

        }
    }


    public function payAdvance(Request $request){
        $rules = array();
        $rules['first_name'] = 'required';
        $rules['last_name'] = 'required';
        $rules['phone_number'] = 'required';
        $rules['email'] = 'required';
        $rules['state'] = 'required';
        $rules['city'] = 'required';
        if(!$request->consent ){
            $rules['consent'] = 'required';
        }
        if(!$request->check_terms){
            $rules['check_terms'] = 'required';
        }
        if(!$request->check_home_rules){
            $rules['check_home_rules'] = 'required';
        }
        $request->validate($rules);
       
        try {
            return response()->json([
                'status' => true,
                'id' =>$request->id,
                'message' => 'Listed successfully.'
            ], 200);
        }
        catch (\Exception $e) {

        }
    }


    public function checkout($id){
        $paymentRequest = PropertyBookingPaymentRequest::with('booking')->where('id', $id)->first();
      
        $payuUrl = env('PAYU_BASE_URL');
        $key = env('PAYU_MERCHANT_KEY');
        $salt = env('PAYU_SALT');

        $homeDetail = $paymentRequest->booking->property;
        $txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
        $amount = $paymentRequest->amount; 
        $firstname = $paymentRequest->name;
        $email = $paymentRequest->email;
        $phone = '999999999';
        $productinfo = $homeDetail->home_name." Booking Payment";
     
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
            'surl' => route('payu.advanced.success'),
            'furl' => route('payu.advanced.failure'),
            'hash' => $hash,
        ];
        DB::table('temp_booking_part_payment')->insert(['txnid'=>$txnid, 'property_booking_payment_request_id'=>$id, 'payuDetail'=>json_encode($data)]);
        return view('frontend.payu-advance', compact('data', 'payuUrl', 'homeDetail'));
    }


    public function success(Request $request){

        $payuResponse = $request->all();
        $txnid = $payuResponse['txnid'];
        $detail = DB::table('temp_booking_part_payment')->where('txnid', $txnid)->first();
        if($detail){
            $id = $detail->property_booking_payment_request_id;
            $paymentRequest = PropertyBookingPaymentRequest::findOrFail($detail->property_booking_payment_request_id);

            $paymentRequest->payment_mode = 'Payu'; 
            $paymentRequest->booking_request_status = 'Payment Received';
            $paymentRequest->note = 'Payment Received';
            $paymentRequest->save();

            $booking = PropertyBooking::findOrFail($paymentRequest->property_booking_id);
            if($booking->paid_amount >= $booking->payable_amount){
                $booking->booking_status = 'paid';
            }
            $booking->property_booking_status = 'Confirmed';
            $booking->save();

            
            DB::table('booking_guest_ids')->insert(['name'=>$paymentRequest->name, 'email'=>$paymentRequest->email]);

            $bookingDetail = $booking->load('property');
            blockPropertyAvailabilityInRu($bookingDetail->property->ru_property_id, date('Y-m-d', strtotime($bookingDetail->checkin_date)) , date('Y-m-d', strtotime($bookingDetail->checkout_date)) );
            $email = $paymentRequest->email;
            if($booking->booking_status == 'paid'){
                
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
            }
            else{
                $mailData = PropertyBookingPaymentRequest::with('booking')->where('id', $detail->property_booking_payment_request_id)->first();
                Mail::to($mailData->email)->send(new PaymentRequestConfirmationEmail(array('mailData'=>$mailData, 'type'=>'customer')));

                if($mailData->booking->property->admin_emails){
                    if(isset($mailData->booking->property->admin_emails->vacation_manager_email) && $mailData->booking->property->admin_emails->vacation_manager_email){
                        Mail::to($mailData->booking->property->admin_emails->vacation_manager_email)->send(new PaymentRequestConfirmationEmail(array('mailData'=>$mailData, 'type'=>'booking_manager')));
                    }
                }

                if($mailData->booking->property->admin_emails){
                    if(isset($mailData->booking->property->admin_emails->account_team_email) && $mailData->booking->property->admin_emails->account_team_email){
                        Mail::to($mailData->booking->property->admin_emails->account_team_email)->send(new PaymentRequestConfirmationEmail(array('mailData'=>$mailData, 'type'=>'account_manager')));
                    }
                }

                if($mailData->booking->property->admin_emails){
                    if(isset($mailData->booking->property->admin_emails->site_team_manager_email) && $mailData->booking->property->admin_emails->site_team_manager_email){
                        Mail::to($mailData->booking->property->admin_emails->site_team_manager_email)->send(new PaymentRequestConfirmationEmail(array('mailData'=>$mailData, 'type'=>'site_team_manager')));
                    }
                }

                if($mailData->booking->property->user_id){
                    if($mailData->booking->property->owner){
                        Mail::to($mailData->booking->property->owner->email)->send(new PaymentRequestConfirmationEmail(array('mailData'=>$mailData, 'type'=>'owner')));
                    } 
                }  
            }
            return redirect()->route('booking.advance.payment.thankyou', $detail->property_booking_payment_request_id);
        }
        else{
            dd('Something wen Wromg');
        }    
       
    }

    public function failure(Request $request){
        dd('Something went wrong');
    }

    public function thankyou($id){
        $data = PropertyBookingPaymentRequest::with('booking')->where('id', $id)->first();
        return view('frontend.booking-advance-thankyou', compact('data'));
    }
}
