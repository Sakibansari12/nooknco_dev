<?php



namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Encryption\DecryptException;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\TblHome;
use App\Models\TblTestimonial;
use App\Models\RuPropertyAvailability;
use Illuminate\Support\Facades\Validator;
use App\helper\MasterHelper;
use App\Models\TblLocation;
use App\Models\HomeFooterBanner;
use App\Models\TblHomeImageVideo;
use App\Models\BookingQuotation;
use App\Models\TBGuest;
use Razorpay\Api\Api;
use App\Models\BookingQuotationProperty;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use App\Models\PropertyBooking;
use App\Services\RazorpayService;
use Illuminate\Support\Facades\Session;
use App\Mail\BookingConfirmationEmail;
use App\Models\User;
use App\Mail\UserRegister; 
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Mail;


class BookingQuotationController extends Controller{


public function __construct(RazorpayService $razorpayService)
    {
        $this->razorpayService = $razorpayService;
    }


public function razorpayProcess(Request $request){
        $location_data = TblLocation::with('property.homeImageVideo')
    ->where('tbl_location.status', 1)
    ->whereNull('tbl_location.deleted_at')->get();

    $home_footer_banners = HomeFooterBanner::get();
    $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
        $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
        return $home_footer_banner;
    });
    $pagename = 'booking-confirmation.php';
    $guest_data = TBGuest::get();
    
    
       $razorpayId = config('services.razorpay.key');
       $Razorpay_secret_key  = config('services.razorpay.secret');
    
        return view('websitefrontend.razorpay.process',  compact('guest_data',  'pagename', 'razorpayId', 'Razorpay_secret_key', 'location_data','home_footer_banners'));
    }




    public function handlePayment(Request $request){
        $PropertyBooking_data  = PropertyBooking::with('property')->where('razorpay_order_id', $request->razorpay_order_id)->first();
        $PropertyBooking_data->update([
            'payment_status' => 'Paid',
            'booking_status' => 'paid',   
            'paid_amount' => $PropertyBooking_data->payable_amount,    
            'property_booking_status' => 'Confirmed',
            'transcation_id' => $request->razorpay_payment_id,
        ]);
        

       // $ruResponse = MasterHelper::makeXmlRequest(reservationXmlRequest($PropertyBooking_data));
       // return response()->json(['success' => 'Payment successful']);
       
        return response()->json([
            'status' => true,
            'orderId' => base64_encode($request->razorpay_order_id),
            'message' => "Payment successful",
        ]);


    }

    public function thankYouPage(Request $request){
        if ($request->missing('orderId')) {
            abort(404);
        }
        $orderId = $request->query('orderId');
        $razorpay_order_id = base64_decode($orderId);
        $PropertyBooking_data  = PropertyBooking::with('property.homeImageVideo')->where('razorpay_order_id', $razorpay_order_id)->first();
        if(!$PropertyBooking_data){
            abort('404');
        } 
        $prorpertyAssetsDetail = TblHomeImageVideo::where('home_id', $PropertyBooking_data->property_id)->where('type', 'image')->first();
        //dd($prorpertyAssetsDetail->filename);
        $location_data = TblLocation::with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')->get();
        $home_footer_banners = HomeFooterBanner::get();
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
            $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
            return $home_footer_banner;
        });
        $pagename = 'booking-confirmation.php';
        $guest_data = TBGuest::get();
        // session()->forget([ 'razorpay_order_id']);
        $booking  = PropertyBooking::with(['home', 'property'])->where('razorpay_order_id', $razorpay_order_id)->first();
        $ruResponse = MasterHelper::makeXmlRequest(reservationXmlRequest($booking));
        // dd($ruResponse);
        if(isset($ruResponse['data']['ReservationID'])  && $ruResponse['data']['ReservationID'] !="0"){
            PropertyBooking::where('id', $booking->id)->update(['ru_booking_id'=>$ruResponse['data']['ReservationID'], 'booking_id'=>$ruResponse['data']['ReservationID'], 'is_pushed_on_ru'=>1]);
        }
        else{
           PropertyBooking::where('id', $booking->id)->update(['ru_response'=>json_encode($ruResponse, true)]); 
        }
        $customerDetails = json_decode($booking->customer_detail);
        
        Mail::to($customerDetails->email)->send(new BookingConfirmationEmail(array('mailData'=>$booking, 'type'=>'customer')));
        Mail::to('reservations@nooknco.com')->send(new BookingConfirmationEmail(array('mailData'=>$booking, 'type'=>'customer')));
        
        blockPropertyAvailabilityInRuNook(
            $booking->home->ru_property_id,
            date('Y-m-d', strtotime($booking->checkin_date)),
            date('Y-m-d', strtotime($booking->checkout_date))
        );
        return view('websitefrontend.property.thankyou',  compact('guest_data', 'prorpertyAssetsDetail', 'PropertyBooking_data', 'pagename', 'location_data','home_footer_banners'));
    }
    
    public function PaymentFaild(Request $request, $orderId = null){
        $propertyBooking = PropertyBooking::with('property')->where('razorpay_order_id', $request->orderId)->first();
        // $xmlRequest = "<Push_CancelReservation_RQ>
        //         <Authentication>
        //             <UserName>".config('ru.RU_USER_NAME')."</UserName>
        //             <Password>".config('ru.RU_PASSWORD')."</Password>
        //         </Authentication>
        //         <ReservationID>".$propertyBooking->booking_id."</ReservationID>
        //         <CancelTypeID>1</CancelTypeID>
        //     </Push_CancelReservation_RQ>";
        // $ruResponse = MasterHelper::makeXmlRequest($xmlRequest);
        $propertyBooking = PropertyBooking::find($propertyBooking->id);
        $propertyBooking->property_booking_status = 'Canceled';
        $propertyBooking->save();
        //PropertyBooking::where('booking_id', $propertyBooking->booking_id)->delete();
        $location_data = TblLocation::with('property.homeImageVideo')->where('tbl_location.status', 1)->whereNull('tbl_location.deleted_at')->get();
        $home_footer_banners = HomeFooterBanner::get();
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
            $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
            return $home_footer_banner;
        });
        $pagename = 'booking-confirmation.php';
        $guest_data = TBGuest::get();
        return view('websitefrontend.property.payment-faild',  compact('guest_data', 'pagename', 'location_data','home_footer_banners'));
    }


    public function savePropertyBookingWebsite(Request $request){
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'city' => 'required',
            'address_line_1' => 'required',
            'postal_code' => 'required',
            'country' => 'required',
        ]);
        
        
        $existingUser = User::where('email', $request->email)->first();
        $authenticatedUser = Auth::guard('users')->id();
        if (!$authenticatedUser && $existingUser) {
            return response()->json([
                'status' => false,
                'message_email' => 'The email has already been taken please login',
             ]);
        }
        
      
        if($validator->passes()){
            // if (!checkAuth()) {
            //     $data = [
            //         'first_name' => $request->first_name,
            //         'last_name' => $request->last_name,
            //         'phone' => $request->phone,
            //         'email' => $request->email,
            //         'address_line_1' => $request->address_line_1,
            //         'address_line_2' => $request->address_line_1 ?? '',
            //         'city' => $request->city,
            //         'postal_code' => $request->postal_code,
            //         'country' => $request->country
            //     ];
            //     session()->put('BookingDetail', $data);
            //     return response()->json([
            //         'status' => false,
            //         'redirect' => route('customer.login'). '?uri=' . urlencode($request->uri),
            //         'message' => 'Please login to continue.',
            //     ]);
            // }
            
            $bookingDetail = session('bookingDetail');
            $amount = $request->netPayableAmount;
            
            $homeDetail = TblHome::where('id', $request->property_id)->first();
            $propertyBooking = new PropertyBooking();
            $propertyBooking->location_id = $homeDetail->location_id;
            $propertyBooking->property_id = $request->property_id;
            // $propertyBooking->razorpay_order_id = $orderId;
            // $propertyBooking->total_amount = round($bookingDetail['price']);
            $propertyBooking->total_amount = $bookingDetail['totalPayableAmount'] - $bookingDetail['taxAmount'];
            if($bookingDetail['discountCode'] && $bookingDetail['discountAmount']){
                $propertyBooking->discount_amount = $bookingDetail['discountAmount'];
                $propertyBooking->applied_discount_coupon = $bookingDetail['discountCode'];
            }
          
            $propertyBooking->payable_amount = $bookingDetail['totalPayableAmount'];
            if(isset($bookingDetail['additionalCharges'])){
                $propertyBooking->additional_charges_detail = json_encode($bookingDetail['additionalCharges']);
                $propertyBooking->tot_additional_charge = $bookingDetail['additionalChargesAmount'];
            }
            $propertyBooking->tax_amount = $bookingDetail['taxAmount'];
            $propertyBooking->booking_id = rand(10000000, 99999999);
            $propertyBooking->booking_status = 'Pending';
            $propertyBooking->booking_created_by = 'admin';
            $propertyBooking->type = 'location';
            $propertyBooking->no_of_children = $bookingDetail['children'];
            $propertyBooking->no_of_adult = $bookingDetail['adults'];
            $propertyBooking->customer_detail = json_encode(array('first_name'=>$request->first_name, 'last_name'=>$request->last_name, 'email'=>$request->email , 'mobile_number'=>$request->phone));
            $propertyBooking->checkin_date = date('Y-m-d', strtotime($bookingDetail['checkin_date']));
            $propertyBooking->checkout_date = date('Y-m-d', strtotime($bookingDetail['checkout_date']));  
            $propertyBooking->per_night_price = $bookingDetail['price_per_night'];
            $propertyBooking->no_of_nights = $bookingDetail['no_of_nights'];
            $propertyBooking->tax = $bookingDetail['tax'];
            
            if(isset($bookingDetail['pets'])){
              $propertyBooking->no_of_pet = $bookingDetail['pets'];
            }
            if(isset($bookingDetail['petCharge'])){
              $propertyBooking->pet_charge = $bookingDetail['petCharge'];
            }
            $propertyBooking->channel = 'Website';
            $propertyBooking->user_id = Auth::guard('users')->id();
            $propertyBooking->add_ip = $request->ip();
            $propertyBooking->save();
            $property  = $propertyBooking->load('property')->property;
            
            
            if($request->option == 'create_account'){
                $newPassword = Str::random(8);
                $password = hash::make($newPassword);
                $userdata = User::where('email', $request->email)->first();
                if(empty($userdata)){
                    $data = [
                        'name' => $request->first_name,
                        'last_name' => $request->last_name,
                        'mobile_no' => $request->phone,
                        'email' => $request->email,
                        'city' => $request->city,
                        'address' => $request->address_line_1,
                        'address_2' => $request->address_line_2,
                        'zipcode' => $request->postal_code,
                        'country_code' => 91,
                        'country_name' => $request->country,
                        'role' => 'Customer',
                        'password' => $password,
                    ];
                    Mail::to($request->email)->send(new UserRegister($newPassword, $request->email,$request->name));
                    //User::create($data);
                    $user = new User();
                    $user->fill($data);
                    $user->save();

                    $propertyBooking->user_id = $user->id;
                    $propertyBooking->save();
                }
                
            }
            
            
            
            
            //$ruResponse = MasterHelper::makeXmlRequest(reservationXmlRequestNew($propertyBooking->load('property')));
            $isBookingAllowed = verifyBooking($request->property_id, $propertyBooking->checkin_date, $propertyBooking->checkout_date);
            if($isBookingAllowed){
                $razorpayId = config('services.razorpay.key');
                $orderId = $this->razorpayService->createOrder((integer)$bookingDetail['totalPayableAmount']);
                $propertyBooking->razorpay_order_id = $orderId;
                
                $propertyBooking->save();
                return response()->json([
                    'status' => true,
                    'orderId' => $orderId,
                    'razorpayId' => $razorpayId,
                    'amount' => $amount,
                    'message' => "Property Booked Successfully",
                ]);
            }
            else{
                return response()->json([
                    'status' => false,
                    'redirect' => 'http://nooknco.com/booking/faliure/'.$propertyBooking->id,
                    'message' => "There is issue in property booking",
                ]);
            }
        }
        else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
             ]);
        }    
    }
    
    public function bookingFaliure(Request $request, $id){
        $detail =  PropertyBooking::where('id', $id)->first();
        if(!$detail){
            abort('404');
        }
        //PropertyBooking::where('id', $id)->update(['property_booking_status'=>'Canceled']);
       // PropertyBooking::where('id', $id)->delete();
        return view('websitefrontend.property.booking-failed');
    }

    // public function bookingQuotationDetail(Request $request, $id) {
    //     try{
    //       abort('404');
    //         $id = base64_decode($id);

    //         $quotationDetail = BookingQuotation::with(['bookingProperties', 'location'])->where('id', $id)->first();

    //         if($quotationDetail->count() > 0){

    //             if($quotationDetail->is_link_expired  || $quotationDetail->booking_status !='Not Booked'){

    //                 abort(404);

    //             }

    //             $guestOptions = guestOptions();

    //             return view('frontend.booking-quotation-detail', compact('quotationDetail', 'guestOptions'));

    //         }

    //         else{

    //             abort(404);

    //         }

    //     }

    //     catch(Exception $e){

    //         abort(404);

    //     }

    // }

    // public function bookingQuotationPropertyDetail(Request $request, $id) {

    //     $id = base64_decode($id);

    //     $property = BookingQuotationProperty::with(['bookingQuotationDetail', 'propertyDetail'])->where('id', $id)->first();

    //     if($property){

    //         $guestOptions = guestOptions();

    //         return view('frontend.booking-quotation-property-detail', compact('property', 'guestOptions'));

    //     }

    //     else{

    //         abort(404);

    //     }

    // }
    
    public function bookingQuotationDetail(Request $request, $id) {

        try{
            $id = base64_decode($id);
            $quotationDetail = BookingQuotation::with(['bookingProperties', 'location'])->where('id', $id)->first();
           // dd($quotationDetail->bookingProperties);
          // dd($quotationDetail->bookingProperties);
          
             if(empty($quotationDetail)){
               abort(404);
             }
          
            if($quotationDetail->count() > 0){
                if($quotationDetail->is_link_expired  || $quotationDetail->booking_status !='Not Booked'){
                    abort(404);
                }
                $guestOptions = guestOptions();
                return view('websitefrontend.bookingQuotation.booking-quotation-list', compact('quotationDetail', 'guestOptions'));
            }
            else{
                abort(404);
            }
        }
        catch(Exception $e){
            abort(404);

        }

    }

    public function bookingQuotationPropertyDetail(Request $request, $id) {
        $id = base64_decode($id);
        $property = BookingQuotationProperty::with(['bookingQuotationDetail', 'propertyDetail'])->where('id', $id)->first();
        $minStayController = new MinStayController();
        $minStayArray = $minStayController->syncMinStayFromTo(date('Y-m-d'), $property->property_id);
        if($property){
            $guestOptions = guestOptions();
            $importantInformation = [
                'House Rules' => $property->propertyDetail->ImportantInformation->where('type_option', 'House Rules'),
                'Safety & Property' => $property->propertyDetail->ImportantInformation->where('type_option', 'Safety & Property'),
                'Cancellation Policy' => $property->propertyDetail->ImportantInformation->where('type_option', 'Cancellation Policy'),
            ];
            $iconMap = [
                'House Rules' => 'icon-house-rules',
                'Safety & Property' => 'icon-home',
                'Cancellation Policy' => 'icon-cancellation-policy',
            ];
            $bookingDetail = NULL;
            $totGuest = 0;
            $propertyUnavailableDates = DB::table('ru_property_availabilities')->where('ru_property_id', $property->ru_property_id)->where('is_available', 'no')->get()->pluck('availability_date')->toArray();
            $guest_data = TBGuest::get();
            return view('websitefrontend.bookingQuotation.booking-quotation-property-detail', compact('property', 'minStayArray', 'importantInformation', 'iconMap', 'guestOptions' ,'bookingDetail','totGuest','propertyUnavailableDates','guest_data'));
        }
        else{
            abort(404);
        }
    }

    public function BookingQuotationBook(Request $request, $id) {
        // if (!checkAuth()) {
        //     return redirect()->route('customer.login', ['type' => $id]);
        // }else{
            $id = base64_decode($id);
           
            $property = BookingQuotationProperty::with(['bookingQuotationDetail', 'propertyDetail'])->where('id', $id)->first();

            if($property){
                $guestOptions = guestOptions();

                $importantInformation = [
                    'HouseRules' => $property->propertyDetail->ImportantInformation->where('type_option', 'House Rules'),
                    'SafetyProperty' => $property->propertyDetail->ImportantInformation->where('type_option', 'Safety & Property'),
                    'CancellationPolicy' => $property->propertyDetail->ImportantInformation->where('type_option', 'Cancellation Policy'),
                ];
                
                $HouseRules = $property->propertyDetail->ImportantInformation->where('type_option', 'House Rules');
                $CancellationPolicy = $property->propertyDetail->ImportantInformation->where('type_option', 'Cancellation Policy');

                $bookingDetail = NULL;
                $totGuest = 0;
                $propertyUnavailableDates = DB::table('ru_property_availabilities')->where('ru_property_id', $property->ru_property_id)->where('is_available', 'no')->get()->pluck('availability_date')->toArray();
                $guest_data = TBGuest::get();
                $userData = User::where('id', Auth::guard('users')->id())->first();
                return view('websitefrontend.bookingQuotation.booking-quotation-confirmation', compact('property', 'userData', 'importantInformation', 'HouseRules', 'CancellationPolicy', 'guestOptions' ,'bookingDetail','totGuest','propertyUnavailableDates','guest_data'));
            }
            else{
                abort(404);
            }

        // }

        
    }


    public function savePropertyBookingQuotation(Request $request){
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'city' => 'required',
            'address_line_1' => 'required',
            'postal_code' => 'required',
            'country' => 'required',
        ]);
      
        $existingUser = User::where('email', $request->email)->first();
        $authenticatedUser = Auth::guard('users')->id();
        if (!$authenticatedUser && $existingUser) {
            return response()->json([
                'status' => false,
                'message_email' => 'The email has already been taken please login',
             ]);
        }
      
      
        if($validator->passes()){
           // $bookingDetail = session('bookingDetail');
            $amount = $request->netPayableAmount;
            $booking_quotation = BookingQuotationProperty::with('bookingQuotationDetail')->where('id', $request->booking_quotation_property_id)->first();
            $orderId = $this->razorpayService->createOrder((integer)($booking_quotation->payable_amount));
            $homeDetail = TblHome::where('id', $request->property_id)->first();
            $propertyBooking = new PropertyBooking();
            $propertyBooking->location_id = $homeDetail->location_id;
            $propertyBooking->property_id = $request->property_id;
            $propertyBooking->razorpay_order_id = $orderId;
            $propertyBooking->total_amount = round($booking_quotation->price);
            if($booking_quotation->discountAmount){
                $propertyBooking->discount_amount = $booking_quotation->discountAmount;
                //$propertyBooking->applied_discount_coupon = $bookingDetail['discountCode'];
            } 
            $propertyBooking->payable_amount = $booking_quotation->payable_amount;
            if($booking_quotation->additional_charges_detail){
                $propertyBooking->additional_charges_detail = json_encode($booking_quotation->additional_charges_detail);
                $propertyBooking->tot_additional_charge = $booking_quotation->addon_total_amount;
            }
            $propertyBooking->tax_amount = $booking_quotation->gst_amount;
            $propertyBooking->booking_id = rand(10000000, 99999999);
            $propertyBooking->booking_status = 'Pending';
            $propertyBooking->booking_created_by = 'admin';
            $propertyBooking->type = 'location';
            $propertyBooking->no_of_children = $booking_quotation->bookingQuotationDetail->no_children;
            $propertyBooking->no_of_adult = $booking_quotation->bookingQuotationDetail->no_adults;
            $propertyBooking->customer_detail = json_encode(array('first_name'=>$request->first_name, 'last_name'=>$request->last_name, 'email'=>$request->email , 'mobile_number'=>$request->phone));
            $propertyBooking->checkin_date = $request->checkInDate;
            $propertyBooking->checkout_date = $request->checkOutDate;  
            $propertyBooking->per_night_price = $booking_quotation->per_night_price;
            $propertyBooking->no_of_nights = $booking_quotation->bookingQuotationDetail->no_of_nights;
            $propertyBooking->tax = $booking_quotation->gst;
            $propertyBooking->channel = 'Quotation';
            $propertyBooking->booking_quotation_id = $request->booking_quotation_id;
            $propertyBooking->user_id = Auth::guard('users')->id();
            
            if(isset($booking_quotation->bookingQuotationDetail->no_pet)){
                $propertyBooking->no_of_pet = $booking_quotation->bookingQuotationDetail->no_pet;
            }
            if(isset($booking_quotation->total_pet_charge)){
                $propertyBooking->pet_charge = $booking_quotation->total_pet_charge;
            }
            $propertyBooking->save();
            $property  = $propertyBooking->load('property')->property;
            if($request->option == 'create_account'){
                $newPassword = Str::random(8);
                $password = hash::make($newPassword);
                $userdata = User::where('email', $request->email)->first();
                if(empty($userdata)){
                    $data = [
                        'name' => $request->first_name,
                        'last_name' => $request->last_name,
                        'mobile_no' => $request->phone,
                        'email' => $request->email,
                        'city' => $request->city,
                        'address' => $request->address_line_1,
                        'address_2' => $request->address_line_2,
                        'zipcode' => $request->postal_code,
                        'country_code' => 91,
                        'country_name' => $request->country,
                        'role' => 'Customer',
                        'password' => $password,
                    ];
                    Mail::to($request->email)->send(new UserRegister($newPassword, $request->email,$request->name));
                   // User::create($data);
                    $user = new User();
                    $user->fill($data);
                    $user->save();
                    $propertyBooking->user_id = $user->id;
                    $propertyBooking->save();
                }
                
            }
            
            
            
            
            
            $razorpayId = config('services.razorpay.key');
            return response()->json([
                'status' => true,
                'orderId' => $orderId,
                'razorpayId' => $razorpayId,
                'amount' => $amount,
                'message' => "Property Booked Successfully",
            ]);

        }
        else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
             ]);
        }    
    }

    public function handlePaymentQuotation(Request $request){
        $PropertyBooking_data  = PropertyBooking::with('property')->where('razorpay_order_id', $request->razorpay_order_id)->first();
        $PropertyBooking_data->update([
            'payment_status' => 'Paid',
            'booking_status' => 'paid',   
            'paid_amount' => $PropertyBooking_data->payable_amount,    
            'property_booking_status' => 'Confirmed',
            'transcation_id' => $request->razorpay_payment_id,
        ]);
        BookingQuotation::where('id', $PropertyBooking_data->booking_quotation_id)->update(['booking_status'=>'Booked']);
        blockPropertyAvailabilityInRu(
            $PropertyBooking_data->property->ru_property_id, 
            date('Y-m-d', strtotime($PropertyBooking_data->checkin_date)), 
            date('Y-m-d', strtotime($PropertyBooking_data->checkout_date))
        );
        return response()->json([
            'status' => true,
            'orderId' => base64_encode($request->razorpay_order_id),
            'message' => "Payment successful",
        ]);


    }

    

    public function bookProperty(Request $request) {

        $property = BookingQuotationProperty::with(['bookingQuotationDetail', 'propertyDetail'])->where('id', $request->id)->first();

        return view('frontend.booking-from-quotation', compact('property'));

    }



    public function customerPropertyBookFormPost(Request $request){

        $rules = array();

        $rules['first_name'] = 'required';

        $rules['last_name'] = 'required';

        $rules['phone_number'] = 'required';

        $rules['email'] = 'required';

        $rules['state'] = 'required';

        $rules['city'] = 'required';

        if(isset($request->company_info)){

            $rules['company_name'] = 'required';

            $rules['gst_no'] = 'required';

            $rules['company_state'] = 'required';

            $rules['company_city'] = 'required';

        }

        if(!$request->consent ){

            $rules['consent'] = 'required';

        }

        if(!$request->check_terms){

            $rules['check_terms'] = 'required';

        }

        if(!$request->check_home_rules){

            $rules['check_home_rules'] = 'required';

        }

        $validated = $request->validate($rules);

        $property = BookingQuotationProperty::with(['bookingQuotationDetail', 'propertyDetail'])->where('id', $request->id)->first();

        $bookingArray = array();

        $propertyBooking = (object)$bookingArray;

        $propertyBooking->location_id = $property->propertyDetail->location_id;

        $propertyBooking->property_id = $property->property_id;

        $propertyBooking->total_amount = $property->total_amount;

        $propertyBooking->payable_amount = round($property->payable_amount);

        $bookingInfo = json_decode($request->bookingInfo, true);

        if($property->additional_charges_detail){

            $propertyBooking->tot_additional_charge = $property->addon_total_amount;

            $propertyBooking->additional_charges_discount = $property->addon_discount_amount;

            $propertyBooking->additional_charges_detail = json_encode($property->additional_charges_detail);

        }

        $propertyBooking->tax_amount = $property->tax_amount;

        $propertyBooking->booking_id = rand(10000000, 99999999);

        $propertyBooking->booking_status = 'pending';

        $propertyBooking->booking_created_by = 'admin';

        $propertyBooking->type = 'location';

        $propertyBooking->no_of_children = $property->bookingQuotationDetail->no_children;

        $propertyBooking->no_of_adult = $property->bookingQuotationDetail->no_adults;

        $propertyBooking->customer_detail = json_encode(array('first_name'=>$request->first_name, 'last_name'=>$request->last_name, 'email'=>$request->email , 'mobile_number'=>$request->phone_number));

        $propertyBooking->customer_location_detail = json_encode(array('state'=>$request->state, 'city'=>$request->city, 'addresss'=>$request->addresss));

        $propertyBooking->is_company_info = $request->company_info=='checked'?1:0;

        $propertyBooking->customer_company_info = $request->company_info=='checked'?json_encode(array('company_name'=>$request->company_name, 'gst_no'=>$request->gst_no, 'company_state'=>$request->company_state , 'company_city'=>$request->company_city, 'company_address'=>$request->company_address)):NULL;

        $propertyBooking->checkin_date = date('Y-m-d', strtotime($property->bookingQuotationDetail->checkin_date));

        $propertyBooking->checkout_date = date('Y-m-d', strtotime($property->bookingQuotationDetail->checkout_date));

        $propertyBooking->is_blocking_hour = 0;

        $propertyBooking->channel = 'Website';

        $propertyBooking->per_night_price = $property->per_night_price;

        $propertyBooking->no_of_nights = $property->bookingQuotationDetail->no_of_nights;

        $propertyBooking->tax = $property->gst;

        $propertyBooking->base_price = $property->basePrice;

        $propertyBooking->taxable_amount = $property->taxable_amount;

        $propertyBooking->property_booking_status = 'Confirmed';

        $propertyBooking->payment_status = 'Paid';

        try{

            session(['cart'=>$propertyBooking]);

            BookingQuotation::where('id', $property->booking_quotation_id)->update(['booking_status'=>'Booked']);

            return response()->json([

                'status' => true,

                

                'message' => 'Listed successfully.'

            ], 200);

        }

        catch(Exception $e){

           dd($e->getMessage());

        }

    }

}

