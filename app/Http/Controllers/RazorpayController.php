<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblHome;
use App\Services\RazorpayService;
use App\Models\PropertyBooking;
use App\Models\PropertyBookingPaymentRequest;
use App\Models\TblHomeImageVideo;
use App\Mail\BookingConfirmationEmail;
use Mail;
use DB;
use Config;


class RazorpayController extends Controller{
    
    
     public function handleWebhookCallBack(Request $request) {
    
        try {
            if(!$request->all()){
                return response()->json([
                    'status' => true,
                    'message' => "Invalid Request",
                ], 200);
            }
            
            if($request->missing('razorpay_invoice_id')){
                return response()->json([
                    'status' => true,
                    'message' => "Invalid Request",
                ], 200);
            }
            
            $signature = $request->header('X-Razorpay-Signature');
            $fullpayload = $request->getContent();
            $data = $request->all();
            
        
            $payload = array(
                'razorpay_invoice_id'=>$request->query('razorpay_invoice_id'),
                'razorpay_invoice_receipt'=>$request->query('razorpay_invoice_receipt'),
                'razorpay_invoice_status'=>$request->query('razorpay_invoice_status'),
                'razorpay_payment_id'=>$request->query('razorpay_payment_id'),
                'razorpay_signature'=>$request->query('razorpay_signature')
            );
          
            // if ($payload) {
            //     $order_id = $data['payload']['payment']['entity']['order_id'];
            //     $status = $data['payload']['payment']['entity']['status'];
            //     DB::table('webhook_callback_history')->insert([
            //         'order_id' => $order_id,
            //         'order_details' => json_encode($data),
            //         'event_status' => $status,
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ]);
            // }
            // $razorpaySecret =  'Nook@1140';
            // if (!$this->verifyWebhook($fullpayload, $signature, $razorpaySecret)) {
            //     return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 403);
            // }
            
            
            
    
            if($data['razorpay_invoice_status'] =='paid'){
                $handleCallBackRes = RazorpayService::handleWebhookCallBack($payload);
                return redirect()->route('payment.received.thankyou', ['id' => $handleCallBackRes['id']]);
            }
            else{
                dd('Something went wrong');
            }
            
            // if($payload){
            //     $order_id = $data['payload']['payment']['entity']['order_id'];
            //     $status = $data['payload']['payment']['entity']['status'];
            //     DB::table('webhook_callback_history')->insert([
            //         'order_id' => $order_id,
            //         'order_details' => json_encode($data),
            //         'event_status' => $status,
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ]);
            // }
        }
        catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
    
    
    private function verifyWebhook($payload, $signature, $secret) {
        $generatedSignature = hash_hmac('sha256', $payload, $secret);
        return hash_equals($generatedSignature, $signature);
    }
    
    
    public function paymentThankyou($id) {
        
        $paymentRequestInfo = PropertyBookingPaymentRequest::find(['id'=>$id])->first();
        $data = PropertyBooking::withTrashed()->with(['home', 'property'])->where('id', $paymentRequestInfo->property_booking_id)->first();

        $customerDetails = json_decode($data->customer_detail, true);

        $bookingDetail = $data;
        Mail::to($customerDetails['email'])->send(new BookingConfirmationEmail(array('mailData'=>$data, 'type'=>'customer')));
        
        $prorpertyAssetsDetail = TblHomeImageVideo::where('home_id', $data->home->id)->where('type', 'image')->first();
        return view('emails.thankyou', compact('paymentRequestInfo', 'customerDetails', 'data', 'prorpertyAssetsDetail'));
    }
}
