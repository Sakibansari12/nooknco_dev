<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\TblHome;
use App\Models\TblTestimonial;
use Livewire\Component;
use App\Models\TblLocation;
use App\Models\TblOurDifference;
use App\Models\TblSpecialInvitation;
use App\Models\TblHomeBanner;
use App\Models\TblSecondHome;
use App\Models\TblBlog;
use App\Models\RuPropertyAvailability;
use Livewire\Mechanisms\FrontendAssets\FrontendAssets;
use Illuminate\Support\Facades\Validator;
use App\helper\MasterHelper;
use App\Models\BookingEnquiry;
use App\Models\BookingQuotation;
use App\Models\BookingQuotationProperty;
use App\Models\TblGst;
use App\Models\DiscountCoupon;
use App\Models\DiscountCouponCodeMapping; 
use App\Models\PropertyBooking;
use App\Models\TblHomeImageVideo;
use App\Mail\BookingEnquiryEmail;
use App\Mail\BookingPropertyHoldEmail;
use Mail;


class BookingController extends Controller{

    public function index(Request $request) {
        $last_date =  date('Y-m-d', strtotime($request->departure_date. '-1 days'));
        $checkin_date =  $request->arrival_date;
        if($last_date == $request->arrival_date){
            $date_difference_count = 1;
        }
        else{
            $date_difference_count = MasterHelper::getDateDifference($request->arrival_date, $request->departure_date);
        }
        $arrivalDate = Carbon::createFromFormat('jS M', $request->arrival_date)->format('Y-m-d');
        $departureDate = Carbon::createFromFormat('jS M', $request->departure_date)->format('Y-m-d');
        $destination = TblLocation::where('location_name', $request->destination)->first();

        if($destination){
            $location_id = $destination->id;
        }
        else{
            $location_id = '';
        }
        $search_parameters = array('destination'=>$destination, 'arrival_date'=>$request->arrival_date, 'departure_date'=>$request->departure_date, 'age_18_plus'=>$request->age_18_plus, 'age_6_17'=>$request->age_6_17, 'under_5'=>$request->under_5, 'total_guests'=>(int)$request->age_18_plus + (int)$request->age_6_17 + (int)$request->under_5, 'arrivalDate'=>$arrivalDate, 'departureDate'=>$departureDate, 'location_id'=>$location_id);
        session(['search_parameters'=> $search_parameters]);

        $home_banner = TblHomeBanner::where('status', 1)->whereNull('deleted_at')->orderBy('position', 'asc')->get();
        $diffrences = TblOurDifference::where('status', 1)->whereNull('deleted_at')->orderBy('position', 'asc')->get();
        $special_invitation = TblSpecialInvitation::where('status', 1)->whereNull('deleted_at')->orderBy('position', 'asc')->get();

        $locations = TblLocation::where('status', 1)->whereNull('deleted_at')->whereNull('deleted_at')->get();
        $second_home = TblSecondHome::where('status', 1)->whereNull('deleted_at')->get();
        $recent_blog = TblBlog::where('status', 1)
            ->whereNull('deleted_at')
            ->orderByDesc('created_at')
            ->get();
        // Iterate over each testimonial to fetch the home name
        $testimonials = TblTestimonial::leftJoin('tbl_homes', 'tbl_testimonials.home_name', '=', 'tbl_homes.id')
        ->select('tbl_testimonials.*', 'tbl_homes.home_name as home_name', 'tbl_homes.location as location')
        ->where('tbl_testimonials.status', 1)
        ->whereNull('tbl_testimonials.deleted_at')
        ->orderBy('tbl_testimonials.position', 'asc')
        ->get();

        $guests = $request->age_18_plus + $request->age_6_17 + $request->under_5;
        // ***************  if price is empty for any property then exclude these property from final data
        $properties = propertyList($search_parameters);
        $guestOptions = guestOptions();
        return view('frontend.properties', compact( 'properties', 'home_banner', 'locations', 'diffrences', 'special_invitation', 'second_home', 'recent_blog', 'testimonials', 'guestOptions', 'date_difference_count'));

    }


    public function filter_booking(Request $request){

        $home_banner = TblHomeBanner::where('status', 1)->whereNull('deleted_at')->get();
        $locations = TblLocation::where('status', 1)->whereNull('deleted_at')->get();
        $diffrences = TblOurDifference::where('status', 1)->whereNull('deleted_at')->get();
        $special_invitation = TblSpecialInvitation::where('status', 1)
        ->whereNull('deleted_at')
        ->orderBy('position', 'asc')
        ->get();
        $second_home = TblSecondHome::where('status', 1)->whereNull('deleted_at')->get();
        $recent_blog = TblBlog::where('status', 1)
            ->whereNull('deleted_at')
            ->orderByDesc('created_at')
            ->get();
        // Iterate over each testimonial to fetch the home name
        $testimonials = TblTestimonial::leftJoin('tbl_homes', 'tbl_testimonials.home_name', '=', 'tbl_homes.id')
            ->select('tbl_testimonials.*', 'tbl_homes.home_name as home_name','tbl_homes.location as location' )
            ->where('tbl_testimonials.status', 1)
            ->whereNull('tbl_testimonials.deleted_at')
            ->get();
        $guestOptions  = array(
            0=>array(
                'name'=>'age_18_plus',
                'title'=>'Adults',
                'sub_title'=>'Ages 18+',
                'count'=>0
            ),
            1=>array(
                'name'=>'age_6_17',
                'title'=>'Children',
                'sub_title'=>'Ages 6 -17',
                'count'=>0
            ),
            2=>array(
                'name'=>'under_5',
                'title'=>'Infants',
                'sub_title'=>'Under 5',
                'count'=>0
            )
        );
        $guests = $request->age_18_plus + $request->age_6_17 + $request->under_5;
        $propertiesQuery = TblHome::with(['images', 'price']);
        // Check if pets_friendly key exists in the request
        if ($request->has('pets_friendly')) {
            $propertiesQuery->where('pet_friendly', 1);
        }
        $properties = $propertiesQuery->get();
        // If pets_friendly key doesn't exist in the request, set $properties to an empty collection
        if (!$request->has('pets_friendly')) {
            $properties = collect();
        }
        return view('frontend.properties', compact('properties','home_banner', 'locations', 'diffrences', 'special_invitation', 'second_home', 'recent_blog', 'testimonials', 'guestOptions'));
    }

    public function property_details($slug) {
        // Fetch property details from TblHome modal where tbl_home.id = $id
        $property = TblHome::with(['imagesVideos', 'homeFeatures', 'homeReviews', 'additionalCharge'])->where('url_key', $slug)->first();
        // If property is not found, you may want to handle this case based on your application logic
        if (!$property) {
            abort(404); // or return a view with a message indicating that the property was not found
        }
        // Load the view and pass the property details
        $propertyUnavailableDates = DB::table('ru_property_availabilities')->where('ru_property_id', $property->ru_property_id)->where('is_available', 'no')->get()->pluck('availability_date')->toArray();
        $propertyAailableDates = DB::table('ru_property_availabilities')->where('ru_property_id', $property->ru_property_id)->where('is_available', 'yes')->where('availability_date', '>=', date('Y-m-d'))->get()->pluck('availability_date')->toArray();
        $checkInDate =  date('Y-m-d', strtotime(date('Y-m-d'). '+1 days'));
        $checkOutDate = date('Y-m-d', strtotime($checkInDate. '+1 days'));
        $age_18_plus_count = 1;
        $age_6_17_count = 0;
        $under_5_count = 0;
        $total_guest_count = 1;
        $no_of_nights = 1;

        $no_of_nights = 1;
        $no_of_nights = 1;
        $total_price = 0;

        if(session()->has('search_parameters')){
            $checkInDate = Carbon::createFromFormat('jS M', session('search_parameters')['arrival_date'])->format('d M Y');
            $checkOutDate = Carbon::createFromFormat('jS M', session('search_parameters')['departure_date'])->format('d M Y');
            $age_18_plus_count = session('search_parameters')['age_18_plus'];
            $age_6_17_count = session('search_parameters')['age_6_17'];
            $under_5_count = session('search_parameters')['under_5'];
            $total_guest_count = session('search_parameters')['total_guests'];
            $day = MasterHelper::getDateDifference($checkInDate, $checkOutDate);
            $no_of_nights = (int)$day;
            $total_price = $total_price*$no_of_nights;
        }
        
        $xmlReqForPropertyPrice = "<Pull_ListPropertyPrices_RQ>
            <Authentication>
                <UserName>".config('ru.RU_USER_NAME')."</UserName>
                <Password>".config('ru.RU_PASSWORD')."</Password>
            </Authentication>
            <PropertyID>".$property->ru_property_id."</PropertyID>
            <DateFrom>".date('Y-m-d', strtotime($checkInDate))."</DateFrom>
            <DateTo>".date('Y-m-d', strtotime(date('Y-m-d', strtotime($checkOutDate)). '-1 days'))."</DateTo>
        </Pull_ListPropertyPrices_RQ>";
    
        $ruPropertyPriceResponse = MasterHelper::makeXmlRequest($xmlReqForPropertyPrice);
       
        $priceListDateWise = $ruPropertyPriceResponse['data']['Prices']['Season'];
        $price = 0;
        $per_night_price = 0;
        $tax_amount = 0;
        $tax = "12%";
        $extra_guest_charge = 0;
        $no_of_guests = $age_18_plus_count + $age_6_17_count;
        $total_additional_charges = 0;
        $taxable_amount = 0;
        if(date('Y-m-d', strtotime(date('Y-m-d', strtotime($checkOutDate)). '-1 days')) == date('Y-m-d', strtotime($checkInDate))){
            $price  = $priceListDateWise['Price'];
        }
        else{
            foreach($priceListDateWise as $key=>$value){
                $price  = $price + $value['Price'];
            }
        }
        
        $base_price = $price;
        $base_price_per_night = $base_price/$no_of_nights;

        if($no_of_guests >$property->guests_included && $no_of_guests <= $property->maximum_number_of_guests){
            if($property->maximum_number_of_guests == $no_of_guests){
                $extra_no_of_guest = $property->maximum_number_of_guests - $property->guests_included;
            }
            else{
                $extra_no_of_guest = $property->maximum_number_of_guests - $no_of_guests;
            }
            $extra_guest_charge = $extra_no_of_guest*$property->extra_guest_charges*$no_of_nights;
            $price = $price + $extra_guest_charge;
        }


        $additionalCharges = array();
        if($property->additionalCharge){
            foreach($property->additionalCharge as $akey=>$avalue){
                $price =  $price + $avalue->price*$no_of_nights;
                $total_additional_charges =  $total_additional_charges + $avalue->price*$no_of_nights;
                $property->additionalCharge[$akey]->final_additional_charge = $avalue->price*$no_of_nights;
            }
            $additionalCharges = $property->additionalCharge;
        }
        $taxable_amount = $price;
        $per_night_price = $price/$no_of_nights;
        $getAppliedGst  = getAppliedGst($per_night_price);
        if($getAppliedGst){
            $precentageAmount = ($price*$getAppliedGst->gst_percentage)/100;
            $tax_amount = $precentageAmount;
            $tax = $getAppliedGst->gst_percentage;
            $price = $tax_amount + $price;
        }
        $bookingInfo = array('base_price'=>$base_price, 'total_price'=>round($price), 'tax_amount'=>$tax_amount, 'tax'=>$tax, 'price_per_night'=>$per_night_price, 'per_night_price'=>round($per_night_price), 'extra_guest_charge'=>$extra_guest_charge, 'total_additional_charges'=>$total_additional_charges, 'taxable_amount'=>$taxable_amount, 'base_price_per_night'=>$base_price_per_night);

        $guestOptions = guestOptions();
        $guestOptions[0]['count'] = $age_18_plus_count;
        $guestOptions[1]['count'] = $age_6_17_count;

        return view('frontend.property_details', compact('property', 'guestOptions', 'propertyUnavailableDates', 'checkInDate', 'checkOutDate', 'total_guest_count', 'no_of_nights', 'bookingInfo', 'additionalCharges'));
    }


    public function customerPropertyBook(Request $request){
        $properties = TblHome::with(['imagesVideos', 'cprice', 'homeFeatures', 'homeReviews'])->where('id', $request->id)->first();
        // If property is not found, you may want to handle this case based on your application logic
        $bookingInfo = $request->all();

        $propertyBookingDetail = BookingQuotationProperty::query()
        ->when($request->bookingPropertyId, function ($query) use ($request) {
            return $query->where('id', $request->bookingPropertyId);
        })->with(['bookingQuotationDetail', 'propertyDetail'])->first();
        return view('frontend.book-property', compact('properties', 'bookingInfo', 'propertyBookingDetail'));
    }

    public function customerEnquiry(Request $request){
        $rules = array();
        $rules['enquiry_person_name'] = 'required||regex:/^[\pL\s]+$/u|min:3';
        $rules['enquiry_person_mobile'] = 'required|numeric|digits:10';
        $rules['enquiry_person_email'] = 'required|email';
        $rules['enquiry_person_message'] = 'required';
        $validator = $request->validate($rules);

        $enquiryDetail = new BookingEnquiry();
        $enquiryDetail->location_id = $request->location_id;
        $enquiryDetail->property_id = $request->property_id;
        $enquiryDetail->no_of_guest = $request->total_guest;
        $enquiryDetail->no_of_night = $request->no_of_nights;
        $enquiryDetail->name = $request->enquiry_person_name;
        $enquiryDetail->phone_no = $request->enquiry_person_mobile;
        $enquiryDetail->email = $request->enquiry_person_email;
        $enquiryDetail->enquiry_message = $request->enquiry_person_message;
        $enquiryDetail->total_amount = (integer)(str_replace(",", "", $request->total_price));
        $enquiryDetail->checkin_date = $request->checkin_date;
        $enquiryDetail->checkout_date = $request->checkout_date;
        $enquiryDetail->save();
        $mailData = BookingEnquiry::with('property')->find($enquiryDetail->id);
        Mail::to($request->enquiry_person_email)->send(new BookingEnquiryEmail(array('mailData'=>$mailData, 'type'=>'customer')));
        
        if($mailData->property->admin_emails){
            if(isset($mailData->property->admin_emails->vacation_manager_email) && $mailData->property->admin_emails->vacation_manager_email){
                Mail::to($mailData->property->admin_emails->vacation_manager_email)->send(new BookingEnquiryEmail(array('mailData'=>$mailData, 'type'=>'booking_manager')));
            }
        }
        if($mailData->property->user_id){
            Mail::to($mailData->property->owner->email)->send(new BookingEnquiryEmail(array('mailData'=>$mailData, 'type'=>'owner')));
        }
        return response()->json(['status'=>true, 'errors'=>'', 'message'=>'Thank you for your query. We will get back to you soon.']);
    }


    public function getPropertyPrice(Request $request){
        try {
            $xmlReqForPropertyPrice = "<Pull_ListPropertyPrices_RQ>
                <Authentication>
                    <UserName>".config('ru.RU_USER_NAME')."</UserName>
                    <Password>".config('ru.RU_PASSWORD')."</Password>
                </Authentication>
                <PropertyID>".$request->propertyId."</PropertyID>
                <DateFrom>".$request->checkin_date."</DateFrom>
                <DateTo>".date('Y-m-d', strtotime($request->checkout_date. '-1 days'))."</DateTo>
            </Pull_ListPropertyPrices_RQ>";
            $ruPropertyPriceResponse = MasterHelper::makeXmlRequest($xmlReqForPropertyPrice);
            $priceListDateWise = $ruPropertyPriceResponse['data']['Prices']['Season'];
            $price = 0;
            $per_night_price = 0;
            $tax_amount = 0;
            $tax = "12%";
            $no_of_guests = $request->tot_guest;

            if(date('Y-m-d', strtotime($request->checkout_date. '-1 days')) == date('Y-m-d', strtotime($request->checkin_date))){
                $price  = $priceListDateWise['Price'];
            }
            else{
                foreach($priceListDateWise as $key=>$value){
                    $price  = $price + $value['Price'];
                }
            }
            $base_price = $price;
            $property = TblHome::with('additionalCharge')->where('ru_property_id', $request->propertyId)->first();
            if($no_of_guests >$property->guests_included && $no_of_guests <= $property->maximum_number_of_guests){
                if($property->maximum_number_of_guests == $no_of_guests){
                    $extra_no_of_guest = $property->maximum_number_of_guests - $property->guests_included;
                }
                else{
                    $extra_no_of_guest = $property->maximum_number_of_guests - $no_of_guests;
                }
                $extra_guest_charge = $extra_no_of_guest*$property->extra_guest_charges*$request->tot_no_of_days;
                $price = $price + $extra_guest_charge;
            }

            $additionalCharges = array();
            if($property->additionalCharge){
                foreach($property->additionalCharge as $akey=>$avalue){
                   $price =  $price + $avalue->price*$request->tot_no_of_days;
                   $property->additionalCharge[$akey]->final_price =  number_format($avalue->price*$request->tot_no_of_days);
                }
                $additionalCharges = $property->additionalCharge;
            }
            $per_night_price = $price/$request->tot_no_of_days;
            $total_taxable_amount = $price;
            $getAppliedGst  = getAppliedGst($per_night_price);
            if($getAppliedGst){
                $precentageAmount = ($price*$getAppliedGst->gst_percentage)/100;
                $tax_amount = $precentageAmount;
                $tax = $getAppliedGst->gst_percentage;
                $price = $tax_amount + $price;
            }
            $per_night_price = $base_price/$request->tot_no_of_days;
            return response()->json([
                'status' => true,
                'data' => array('base_price'=>$base_price, 'total_price'=>round($price), 'tax_amount'=>$tax_amount, 'tax'=>$tax, 'num_formatted_tot_price'=>number_format(round($price)), 'price_per_night'=>$per_night_price, 'price_per_night_num_formatted'=>number_format(round($per_night_price)), 'per_night_price'=>round($per_night_price), 'formatted_base_price'=>number_format(round($base_price)), 'formatted_total_taxable_amount'=>number_format(round($total_taxable_amount)), 'additionalCharges'=>$additionalCharges),
                'message' => 'Listed successfully.'
            ], 200);
        }
        catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => "Internal Error",
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    public function bookProperty(Request $request){
        try {
            $checkin_date  = date('Y-m-d', strtotime($request->check_in_date));
            $checkout_date  = date('Y-m-d', strtotime($request->check_out_date));
            $xmlReqForPropertyPrice = "<Pull_ListPropertyPrices_RQ>
                <Authentication>
                    <UserName>".config('ru.RU_USER_NAME')."</UserName>
                    <Password>".config('ru.RU_PASSWORD')."</Password>
                </Authentication>
                <PropertyID>".$request->ruID."</PropertyID>
                <DateFrom>".$checkin_date."</DateFrom>
                <DateTo>".date('Y-m-d', strtotime($checkout_date. '-1 days'))."</DateTo>
            </Pull_ListPropertyPrices_RQ>";
            $ruPropertyPriceResponse = MasterHelper::makeXmlRequest($xmlReqForPropertyPrice);
            $priceListDateWise = $ruPropertyPriceResponse['data']['Prices']['Season'];
            $price = 0;
            $per_night_price = 0;
            $tax_amount = 0;
            $tax = "12%";
            $extra_guest_charge = 0;
            $no_of_guests = $request->total_guest;
            $total_additional_charges = 0;
            $taxable_amount = 0;

            if(date('Y-m-d', strtotime($checkout_date. '-1 days')) == date('Y-m-d', strtotime($checkin_date))){
                $price  = $priceListDateWise['Price'];
            }
            else{
                foreach($priceListDateWise as $key=>$value){
                    $price  = $price + $value['Price'];
                }
            }
            $base_price = $price;
            $base_price_per_night = $base_price/$request->total_night;
            $property = TblHome::with('additionalCharge')->where('ru_property_id', $request->ruID)->first();

            if($no_of_guests >$property->guests_included && $no_of_guests <= $property->maximum_number_of_guests){
                if($property->maximum_number_of_guests == $no_of_guests){
                    $extra_no_of_guest = $property->maximum_number_of_guests - $property->guests_included;
                }
                else{
                    $extra_no_of_guest = $property->maximum_number_of_guests - $no_of_guests;
                }
                $extra_guest_charge = $extra_no_of_guest*$property->extra_guest_charges*$request->total_night;
                $price = $price + $extra_guest_charge;
            }

            if($property->additionalCharge){
                foreach($property->additionalCharge as $akey=>$avalue){
                   $price =  $price + $avalue->price*$request->total_night;
                   $total_additional_charges =  $total_additional_charges + $avalue->price*$request->total_night;
                }
            }
            $taxable_amount = $price;
            $per_night_price = $price/$request->total_night;
            $getAppliedGst  = getAppliedGst($per_night_price);
            if($getAppliedGst){
                $precentageAmount = ($price*$getAppliedGst->gst_percentage)/100;
                $tax_amount = $precentageAmount;
                $tax = $getAppliedGst->gst_percentage;
                $price = $tax_amount + $price;
            }
            $bookingInfo = array('base_price'=>$base_price, 'total_price'=>round($price), 'tax_amount'=>$tax_amount, 'tax'=>$tax, 'price_per_night'=>$per_night_price, 'per_night_price'=>round($per_night_price), 'extra_guest_charge'=>$extra_guest_charge, 'total_additional_charges'=>$total_additional_charges, 'taxable_amount'=>$taxable_amount, 'base_price_per_night'=>$base_price_per_night, 'additiona_charges'=>$property->additionalCharge);
            $requestParameters = $request->all();
            session(['bookingInfo'=>$bookingInfo, 'requestParameters'=>$requestParameters]);
            return view('frontend.booking-from-website', compact('bookingInfo', 'property', 'requestParameters'));
        }
        catch (\Exception $e) {

        }
    }

    public function applyBookingCouponCode(Request $request){
        try{
            $currDate = date('Y-m-d');
            $checkin_date = date('Y-m-d', strtotime($request->checkin_date));
            $checkout_date = date('Y-m-d', strtotime($request->checkout_date));
            $detail = DiscountCouponCodeMapping::with('discountCoupon')->where('code', $request->coupon_code)->first();
          
            if($detail){
                if($detail->discountCoupon->status==1){
                    if($detail->discountCoupon->start_date <=$currDate && $detail->discountCoupon->end_date >=$currDate){
                        if($detail->discountCoupon->stay_date_from && $detail->discountCoupon->stay_date_to){
                            if($detail->discountCoupon->stay_date_from <=$checkin_date && $detail->discountCoupon->stay_date_to >=$checkout_date){
                                if($detail->discountCoupon->property_id){
                                    if(in_array($request->propertyId, $detail->discountCoupon->property_id)){
                                        return response()->json([
                                            'status' => true,
                                            'message' => "Success",
                                            'discount' => $detail->discountCoupon->discount,
                                            'discount_type' => $detail->discountCoupon->discount_type,
                                        ], 200);
                                    }
                                    else{
                                        return response()->json([
                                            'status' => false,
                                            'message' => "Invalid Coupon!",
                                        ], 200);
                                    }
                                }
                                else{
                                    return response()->json([
                                        'status' => true,
                                        'message' => "Success",
                                        'discount' => $detail->discountCoupon->discount,
                                        'discount_type' => $detail->discountCoupon->discount_type,
                                    ], 200);
                                }
                                
                            }
                            else{
                                return response()->json([
                                    'status' => false,
                                    'message' => "Invalid Coupon!",
                                ], 200);
                            }
                        }
                        else{
                            if($detail->discountCoupon->property_id){
                                if(in_array($request->propertyId, $detail->discountCoupon->property_id)){
                                    return response()->json([
                                        'status' => true,
                                        'message' => "Success",
                                        'discount' => $detail->discountCoupon->discount,
                                        'discount_type' => $detail->discountCoupon->discount_type,
                                    ], 200);
                                }
                                else{
                                    return response()->json([
                                        'status' => false,
                                        'message' => "Invalid Coupon!",
                                    ], 200);
                                }
                            }
                            else{
                                return response()->json([
                                    'status' => true,
                                    'message' => "Success",
                                    'discount' => $detail->discountCoupon->discount,
                                    'discount_type' => $detail->discountCoupon->discount_type,
                                ], 200);
                            }
                        }
                    }
                    else{
                        return response()->json([
                            'status' => false,
                            'message' => "Invalid Coupon!",
                        ], 200);
                    }
                }
                else{
                    return response()->json([
                        'status' => false,
                        'message' => "Invalid Coupon!",
                    ], 200);
                }    
            }
            else{
                return response()->json([
                    'status' => false,
                    'message' => "Invalid Coupon!",
                ], 200);
            }
        }
        catch(Exception $e){
            return response()->json([
                'status' => false,
                'message' => "Internal Error",
                'error' => $e->getMessage(),
            ], 200);
        }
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
        $homeDetail = TblHome::where('id', $request->property_id)->first();
        $bookingArray = array();
        $propertyBooking = (object)$bookingArray;
        $propertyBooking->location_id = $homeDetail->location_id;
        $propertyBooking->property_id = $request->property_id;
        $propertyBooking->total_amount = (float)(str_replace(",", '', $request->total_payable_amount));
        $total_payable_amount = $total_amount = (float)(str_replace(",", '', $request->total_payable_amount));
        if(isset($request->discount_amount) && $request->discount_amount){
            $discount_amount =  (float)($request->discount_amount);
            $total_payable_amount = $total_payable_amount - $discount_amount;
            $propertyBooking->discount_amount = round($discount_amount);
        }
        $propertyBooking->payable_amount = round($total_payable_amount);
        $bookingInfo = json_decode($request->bookingInfo, true);
        if($bookingInfo['total_additional_charges']){
            foreach($bookingInfo['additiona_charges'] as $key => $additional_charge){
                $bookingInfo['additiona_charges'][$key]['final_price'] = $additional_charge['price']*(int)$request->total_night*(int)$request->age_18_plus;
            }
            $propertyBooking->tot_additional_charge = $bookingInfo['total_additional_charges'];
            $propertyBooking->additional_charges_detail = $bookingInfo['additiona_charges']?json_encode($bookingInfo['additiona_charges']):NULL;
        }
        $propertyBooking->tax_amount = $bookingInfo['tax_amount'];
        $propertyBooking->booking_id = rand(10000000, 99999999);
        $propertyBooking->booking_status = 'pending';
        $propertyBooking->booking_created_by = 'admin';
        $propertyBooking->type = 'location';
        $propertyBooking->no_of_children = $request->age_6_17;
        $propertyBooking->no_of_adult = $request->age_18_plus?$request->age_18_plus:1;
        $propertyBooking->customer_detail = json_encode(array('first_name'=>$request->first_name, 'last_name'=>$request->last_name, 'email'=>$request->email , 'mobile_number'=>$request->phone_number));
        $propertyBooking->customer_location_detail = json_encode(array('state'=>$request->state, 'city'=>$request->city, 'addresss'=>$request->addresss));
        $propertyBooking->is_company_info = $request->company_info=='checked'?1:0;
        $propertyBooking->customer_company_info = $request->company_info=='checked'?json_encode(array('company_name'=>$request->company_name, 'gst_no'=>$request->gst_no, 'company_state'=>$request->company_state , 'company_city'=>$request->company_city, 'company_address'=>$request->company_address)):NULL;
        $propertyBooking->checkin_date = date('Y-m-d', strtotime($request->check_in_date));
        $propertyBooking->checkout_date = date('Y-m-d', strtotime($request->check_out_date));
        $propertyBooking->is_blocking_hour = 0;
        $propertyBooking->channel = 'Website';
        $propertyBooking->per_night_price = $bookingInfo['price_per_night'];
        $propertyBooking->no_of_nights = $request->total_night;
        $propertyBooking->tax = $bookingInfo['tax'];
        $propertyBooking->base_price = $bookingInfo['base_price'];
        $propertyBooking->extra_guest_charge = ($bookingInfo['extra_guest_charge']!=0)?$bookingInfo['extra_guest_charge']:NULL;
        $propertyBooking->taxable_amount = $bookingInfo['taxable_amount'];
        if(isset($request->discount_amount) && $request->discount_amount){
            $propertyBooking->discount_amount = $request->discount_amount;
            $propertyBooking->applied_discount_coupon = $request->coupon_code;
        }
        try{
            session(['cart'=>$propertyBooking]);
            return response()->json([
                'status' => true,
                'message' => 'Listed successfully.'
            ], 200);
        }
        catch(Exception $e){
           dd($e->getMessage());
        }
    }

    public function bookingTermsAndConditions(){
        return view('frontend.booking-term-and-conditions');
    }

    public function bookingThankYou($id){
        $data = PropertyBooking::where('id', $id)->first();
        $prorpertyAssetsDetail = TblHomeImageVideo::where('home_id', $data->property_id)->where('type', 'image')->first();
        return view('frontend.booking-thankyou', compact('data', 'prorpertyAssetsDetail'));
    }

    public function refundAndCancellationPolicy(){
        return view('frontend.refund-and-cancellation-policy');
    }
}
