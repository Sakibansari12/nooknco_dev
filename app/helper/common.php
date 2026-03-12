<?php

use App\Models\TblLocation;
use App\Models\TblSitesetting;
use App\Models\TblGst;
use App\helper\MasterHelper;
use App\Models\TblHome;
use App\Models\RuPropertyAvailability;
use App\Models\PropertyBooking;
use App\Models\TblAboutUs;
use App\Models\PropertyBookingPaymentRequest;
use App\Models\TblAboutInformation;
use App\Models\RuPropertyPrice;
use App\Models\HomeFooterBanner;
use App\Models\TBGuest;
use App\Models\TblTag;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MinStayController;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

function getLocationList(){
    return TblLocation::where('status', 1)->get()->toArray();

}

function checkAuth(){
    return Auth::guard('users')->check();
}

if (!function_exists('BookingDetails')) {
    function BookingDetails($string)
    {
        $sess = session('BookingDetail');
        return $sess[$string] ?? '';
    }
}

if (!function_exists('getTags')) {
    function getTags() {
        $tags_data = TblTag::where('tag_show_on_page', 1)->first();
        return $tags_data;
    }
}

if (!function_exists('getuserdetail')) {
    function getuserdetail($string)
    {
        $sess = session('session_user');
        return $sess[$string] ?? '';
    }
}

if (!function_exists('getHomeFooterBanners')) {
    function getHomeFooterBanners() {
        $home_footer_banners = HomeFooterBanner::get();
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
            $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
            return $home_footer_banner;
        });
        return $home_footer_banners;
    }
}

if (!function_exists('getGuestData')) {
    function getGuestData() {
        $guest_data = TBGuest::get();
        return $guest_data;
    }
}


// if (!function_exists('getLocationData')) {
//     function getLocationData() {
//         $location_data = TblLocation::with('property.homeImageVideo')
//             ->where('tbl_location.status', 1)
//             ->whereNull('tbl_location.deleted_at')->get();
//         return $location_data;
//     }
// }


if (!function_exists('getLocationData')) {
    function getLocationData() {
        $location_data = TblLocation::where('tbl_location.status', 1)
            ->whereNull('tbl_location.deleted_at')->get();
        return $location_data;
    }
}




function makeXmlRequest($xml){
    try{
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'Content-type: application/x-www-form-urlencoded; charset=utf-8'
        ));
        curl_setopt($curl, CURLOPT_URL,env('RU_URL'));
        curl_setopt($curl, CURLOPT_FRESH_CONNECT, true);
        if ($xml != ""){
            if(is_array($xml)){
                $xml = implode("&",$xml);
            }
            curl_setopt($curl, CURLOPT_POST,1);
            curl_setopt($curl, CURLOPT_POSTFIELDS,$xml);
        }
        $xml_result=curl_exec($curl);
        $result = simplexml_load_string($xml_result);
        curl_close($curl);
        $data = array('success'=>true, 'message'=>'Listed successfully', 'code'=>200, 'data'=>$result);
    }
    catch(Exception $e){
        $data = array('success'=>false, 'message'=>$e->getmessge(), 'code'=>500, 'data'=>null);
    }
    return $data;
}


function setting(){
    return TblSitesetting::first();
}

function getAppliedGst($price){
    return TblGst::where('slabs_start', '<=', $price)->where('slabs_upto', '>=', $price)->first();
}



function blockPropertyAvailabilityInRu($ru_id, $checkin_date, $checkout_date){
    // $ck = date('Y-m-d', strtotime($checkout_date));
    // if($checkout_date > $checkin_date){
    //     $checkoutDate = date('Y-m-d', strtotime($ck . '-1 day'));
    // }
    // else{
    //     $checkoutDate = $checkout_date;
    // }
    // RuPropertyAvailability::where('ru_property_id', $ru_id)->whereBetween('availability_date', [date('Y-m-d', strtotime($checkin_date . '+1 day')), $checkoutDate])->update(['is_available'=>'no']);
    // $xml = "<Push_PutAvbUnits_RQ>
    //             <Authentication>
    //                 <UserName>".config('ru.RU_USER_NAME')."</UserName>
    //                 <Password>".config('ru.RU_PASSWORD')."</Password>
    //             </Authentication>
    //             <MuCalendar PropertyID='".$ru_id."'>
    //                 <Date From='".date('Y-m-d', strtotime($checkin_date))."' To='".date('Y-m-d', strtotime($checkoutDate))."'>
    //                     <U>0</U>
    //                     <C>3</C>
    //                 </Date>
    //             </MuCalendar>
    //         </Push_PutAvbUnits_RQ>";
    // $xmlResponse = MasterHelper::makeXmlRequest($xml);
    // RuPropertyAvailability::where('ru_property_id', $ru_id)->where('availability_date',date('Y-m-d', strtotime($checkin_date . '+1 day')))->update(['is_available'=>'no']);
    return true;
}


// function unBlockPropertyAvailabilityInRu($ru_id, $checkin_date, $checkout_date){
//     $ck = date('Y-m-d', strtotime($checkout_date));
//     if($checkout_date > $checkin_date){
//         $checkoutDate = date('Y-m-d', strtotime($ck . '-1 day'));
//     }
//     else{
//         $checkoutDate = $ck;
//     }
//     $checkoutDate = $ck;
//     RuPropertyAvailability::where('ru_property_id', $ru_id)->whereBetween('availability_date', [date('Y-m-d', strtotime($checkin_date)), $checkoutDate])->update(['is_available'=>'yes']);
//     $ck = date('Y-m-d', strtotime($checkout_date));
//     if($checkout_date > $checkin_date){
//         $checkoutDate = date('Y-m-d', strtotime($ck . '-1 day'));
//     }
//     else{
//         $checkoutDate = $ck;
//     }
//     $xml = "<Push_PutAvbUnits_RQ>
//                 <Authentication>
//                     <UserName>".config('ru.RU_USER_NAME')."</UserName>
//                     <Password>".config('ru.RU_PASSWORD')."</Password>
//                 </Authentication>
//                 <MuCalendar PropertyID='".$ru_id."'>
//                     <Date From='".date('Y-m-d', strtotime($checkin_date))."' To='".date('Y-m-d', strtotime($checkoutDate))."'>
//                         <U>1</U>
//                         <C>4</C>
//                     </Date>
//                 </MuCalendar>
//             </Push_PutAvbUnits_RQ>";
//     $xmlResponse = MasterHelper::makeXmlRequest($xml);
    
//     return true;
// }


function unBlockPropertyAvailabilityInNook($ru_id, $checkin_date, $checkout_date){
    $ck = date('Y-m-d', strtotime($checkout_date));
    if($checkout_date > $checkin_date){
        $checkoutDate = date('Y-m-d', strtotime($ck . '-1 day'));
    }
    else{
        $checkoutDate = $ck;
    }
    $checkoutDate = $ck;
    RuPropertyAvailability::where('ru_property_id', $ru_id)->whereBetween('availability_date', [date('Y-m-d', strtotime($checkin_date)), $checkoutDate])->update(['is_available'=>'yes']);
    $ck = date('Y-m-d', strtotime($checkout_date));
    if($checkout_date > $checkin_date){
        $checkoutDate = date('Y-m-d', strtotime($ck . '-1 day'));
    }
    else{
        $checkoutDate = $ck;
    }
    $xml = "<Push_PutAvbUnits_RQ>
                <Authentication>
                    <UserName>".config('ru.RU_USER_NAME')."</UserName>
                    <Password>".config('ru.RU_PASSWORD')."</Password>
                </Authentication>
                <MuCalendar PropertyID='".$ru_id."'>
                    <Date From='".date('Y-m-d', strtotime($checkin_date))."' To='".date('Y-m-d', strtotime($checkoutDate))."'>
                        <U>1</U>
                        <C>4</C>
                    </Date>
                </MuCalendar>
            </Push_PutAvbUnits_RQ>";
    $xmlResponse = MasterHelper::makeXmlRequest($xml);
    
    return true;
}


function guestOptions(){
    $c1 =1;
    $c2 =0;
    $c3 =0;
    if(session()->has('search_parameters')){
        $c1 =session('search_parameters')['age_18_plus'];
        $c2 =session('search_parameters')['age_6_17'];
    }
    $guestOptions  = array(
        0=>array(
            'name'=>'age_18_plus',
            'title'=>'GUEST 4+',
            'sub_title'=>'Ages 4+',
            'count'=>$c1
        ),
        1=>array(
            'name'=>'age_6_17',
            'title'=>'Children',
            'sub_title'=>'Up to 4 Yrs',
            'count'=>$c2
        )
    );
    return $guestOptions;
}


function ratings($rating){
    return explode('.', $rating);
}


function propertyList($search_parameters){
   
    try {
        $no_of_guests = $search_parameters['guest_count'];
        $last_date =  date('Y-m-d', strtotime($search_parameters['departureDate']. '-1 days'));
        $checkin_date =  $search_parameters['arrivalDate'];
        if($last_date == $search_parameters['arrivalDate']){
            $date_difference_count = 1;
        }
        else{
            $date_difference_count = MasterHelper::getDateDifference($search_parameters['arrivalDate'], $search_parameters['departureDate']);
        }
        if($date_difference_count > 1){
            $date_difference_count = $date_difference_count;
        }
        else{
            $date_difference_count = 1;
        }
        $location_id = $search_parameters['location_id'];
        $areasId = $search_parameters['areasId'];
        $query = TblHome::query();
        $query->when($location_id != '', function ($q) use ($location_id) {
            return $q->where('location_id', $location_id);
        });
        $query->when($no_of_guests != 0, function ($q) use ($no_of_guests) {
            return $q->where('maximum_number_of_guests', '>=', $no_of_guests);
        });
        
        $query->when(!empty($areasId) && is_array($areasId), function ($q) use ($areasId) {
         
            return $q->whereIn('area_id', $areasId);
        });
        
        $list = $query->with(['additionalCharge', 'images'])->whereNotNull('ru_property_id')->get();

      

        $filtered_property_list = array();
        if(!empty($list)){
            foreach($list as $detail){
                
                $checkinDate = $search_parameters['arrivalDate'];
                $checkoutDate = $search_parameters['departureDate'];
                $next_date_after_checkout_date = date(
                    "Y-m-d",
                    strtotime($search_parameters['departureDate'] . "+1 days")
                );
                
                $count1 = DB::table("ru_property_availabilities")
                    ->where("ru_property_id", $detail->ru_property_id)
                    ->where("availability_date", $last_date)
                    ->where("is_available", "no")->count();
                
                $count2 = DB::table("ru_property_availabilities")
                    ->where("ru_property_id", $detail->ru_property_id)
                    ->where("availability_date", ">=",$search_parameters['departureDate'])
                    ->where("availability_date", "<=",$next_date_after_checkout_date)->where("is_available", "no")->count();
                
                if($count1 == 0 && $count2 == 2){
                    $checkoutDate = $last_date;
                }    
                $count = DB::table('ru_property_availabilities')->where('ru_property_id', $detail->ru_property_id)->where('availability_date', '>=', $checkinDate)->where('availability_date', '<=', $checkoutDate)->where('is_available', 'no')->count();
                $minStayController = new MinStayController();
                $minStay =  $minStayController->syncMinStay($checkin_date, $detail->id); 
              
                if($count ==0 && (integer)$date_difference_count >= (integer)$minStay){
                    $price = 0;
                    $price = $initial_price = 0;

                    $price = RuPropertyPrice::where('ru_property_id', $detail->ru_property_id)->whereBetween('price_date', [$checkin_date, $last_date])->sum('price');
                    if($price >0){
                        $gst_amount = 0;
                        $gstPrecentage = 0;

                        $detail->price = $price;
                        $per_night_price = $price/$date_difference_count;
                        if(setting()->website_markup){
                        
                            $per_night_price = $per_night_price +  ($per_night_price*setting()->website_markup)/100;
                        }
                        $detail->per_night_price = round($per_night_price);
                        $detail->per_room_price = $per_night_price/$detail->no_of_bedrooms;
                        $detail->initial_price = $price;
                        $detail->gst_amount = $gst_amount;
                        $detail->gst_percentage = $gstPrecentage;
                        $detail->noOfNights = $date_difference_count;
                     
                        $getAppliedGst  = getAppliedGst($price);
                        if($getAppliedGst){
                            $precentageAmount = ($price*$getAppliedGst->gst_percentage)/100;
                            $gst_amount = $precentageAmount;
                            $gstPrecentage = $getAppliedGst->gst_percentage;
                        }

                        $extra_no_of_guest = 0;
                        $extra_guest_charge = 0;

                       

                        if($no_of_guests >$detail->guests_included && $no_of_guests <= $detail->maximum_number_of_guests){
                            if($detail->maximum_number_of_guests == $no_of_guests){
                                $extra_no_of_guest = $detail->maximum_number_of_guests - $detail->guests_included;
                            }
                            else if($no_of_guests == $detail->maximum_number_of_guests){
                                $extra_no_of_guest = 1;
                            }
                            else{
                                $extra_no_of_guest = $detail->maximum_number_of_guests - $no_of_guests;
                            }
                            $extra_guest_charge = $extra_no_of_guest*$detail->extra_guest_charges;
                            $getAppliedGeusetChargeGst  = getAppliedGst($extra_guest_charge);
                            if($getAppliedGst){
                                $precentageExtraGuestChargeAmount = ($extra_guest_charge*$getAppliedGst->gst_percentage)/100;
                                $extra_guest_charge = $precentageExtraGuestChargeAmount + $extra_guest_charge;
                            }
                        }
                        $detail->extra_no_of_guest = $extra_no_of_guest;
                        $detail->final_extra_guest_charge = $extra_guest_charge;
                        array_push($filtered_property_list, $detail);
                    }
                }
            }
        }
     
        return $filtered_property_list;
    }
    catch (\Exception $e) {
        return $e->getMessage();
    }
}


function convertNumberToIndianCurrencyWords($number) {
    $hyphen      = '-';
    $conjunction = ' and ';
    $separator   = ', ';
    $negative    = 'Negative ';
    $dictionary  = [
        0 => 'Zero',
        1  => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety',
        100 => 'Hundred',
        1000 => 'Thousand',
        100000 => 'Lakh',
        10000000 => 'Crore'
    ];
    if (!is_numeric($number)) {
        return false;
    }
    if ($number < 0) {
        return $negative . convertNumberToIndianCurrencyWords(abs($number));
    }
    $string = $fraction = null;
    if (strpos($number, '.') !== false) {
        list($number, $fraction) = explode('.', $number);
    }

    switch (true) {
        case $number < 21:
            $string = $dictionary[$number];
            break;
        case $number < 100:
            $tens   = ((int) ($number / 10)) * 10;
            $units  = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
            break;
        case $number < 1000:
            $hundreds  = (int) ($number / 100);
            $remainder = $number % 100;
            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
            if ($remainder) {
                $string .= $conjunction . convertNumberToIndianCurrencyWords($remainder);
            }
            break;
        case $number < 100000:
            $thousands = (int) ($number / 1000);
            $remainder = $number % 1000;
            $string = convertNumberToIndianCurrencyWords($thousands) . ' ' . $dictionary[1000];
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= convertNumberToIndianCurrencyWords($remainder);
            }
            break;
        case $number < 10000000:
            $lakhs = (int) ($number / 100000);
            $remainder = $number % 100000;
            $string = convertNumberToIndianCurrencyWords($lakhs) . ' ' . $dictionary[100000];
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= convertNumberToIndianCurrencyWords($remainder);
            }
            break;
        default:
            $crores = (int) ($number / 10000000);
            $remainder = $number % 10000000;
            $string = convertNumberToIndianCurrencyWords($crores) . ' ' . $dictionary[10000000];
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= convertNumberToIndianCurrencyWords($remainder);
            }
            break;
    }
    if (null !== $fraction && is_numeric($fraction)) {
        $string .= $decimal;
        $words = [];
        foreach (str_split((string) $fraction) as $number) {
            $words[] = $dictionary[$number];
        }
        $string .= implode(' ', $words);
    }
    return $string;
}


function getInvoiceSerialNo(){
    $bookingDetail = PropertyBooking::whereNotNull('invoice_serial_no')->orderBy('id', 'desc')->first('invoice_serial_no');
    if($bookingDetail){
       return $bookingDetail->invoice_serial_no + 1;
    }
    return 1;
}


function getPartPayments($booikngId){
    return PropertyBookingPaymentRequest::where('property_booking_id', $booikngId)->where('booking_request_status', 'Payment Received')->pluck('amount')->implode(', ');
}


function covertTime12HourFormat($time){
    return date("g:i A", strtotime($time));
}

function countPaymentReq($booikngId){
    return PropertyBookingPaymentRequest::where('property_booking_id', $booikngId)->where('booking_request_status', 'Payment Received')->count();
}


function aboutus(){
    return TblAboutUs::first();
}


function aboutuUsCertainty(){
    return TblAboutInformation::get();
}

function sendWhatsAppMessage($requestParameters, $phone_no){
    try{
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => env('WHATSAPP_API_END_POINT').'/api/v1/sendTemplateMessage?whatsappNumber='.$phone_no,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>$requestParameters,
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'Authorization: Bearer '.env('WHATSAPP_API_TOKEN')
        ),
        ));
        $response = curl_exec($curl);      
        curl_close($curl);
        return array('status'=>true, 'result'=>json_decode($response, true));
    }
    catch(Exception $e){
        return array('status'=>false, 'result'=>$e->getMessage());
    }
}


function reservationXmlRequest($booking){
    $xmlReqForPropertyPrice =
        "<Pull_ListPropertyPrices_RQ>
        <Authentication>
        <UserName>" .
        config("ru.RU_USER_NAME") .
        "</UserName>
        <Password>" .
                config("ru.RU_PASSWORD") .
        "</Password>
        </Authentication>
        <PropertyID>" .
        $booking->property->ru_property_id .
        "</PropertyID>
         <DateFrom>".date('Y-m-d', strtotime($booking->checkin_date))."</DateFrom>
                        <DateTo>".date('Y-m-d', strtotime($booking->checkout_date.' -1 day'))."</DateTo>
    </Pull_ListPropertyPrices_RQ>";
    $ruPropertyPriceResponse = MasterHelper::makeXmlRequest(
        $xmlReqForPropertyPrice
    );
    $price = 0;
    if(isset($ruPropertyPriceResponse['data']['Prices'])){
        if(isset($ruPropertyPriceResponse['data']['Prices']['Season'][0]['@attributes'])){
            foreach ($ruPropertyPriceResponse['data']['Prices']['Season'] as $season) {
                $from = Carbon::parse($season['@attributes']['DateFrom']);
                $to = Carbon::parse($season['@attributes']['DateTo']);
                $pricePerDay = (float)$season['Price'];
                $period = CarbonPeriod::create($from, $to);
                $daysCount = $period->count();
                $price =$price + $pricePerDay * $daysCount;
            }
        }
        else{
            $from = Carbon::parse($ruPropertyPriceResponse['data']['Prices']['Season']['@attributes']['DateFrom']);
            $to = Carbon::parse($ruPropertyPriceResponse['data']['Prices']['Season']['@attributes']['DateTo']);
            $pricePerDay = (float)$ruPropertyPriceResponse['data']['Prices']['Season']['Price'];
            $period = CarbonPeriod::create($from, $to);
            $daysCount = $period->count();
            $price =$price + $pricePerDay * $daysCount;
        }
    }
    $total_price = $price;
    $req='<Push_PutConfirmedReservationMulti_RQ>
            <Authentication>
                <UserName>'.config('ru.RU_USER_NAME').'</UserName>
                <Password>'.config('ru.RU_PASSWORD').'</Password>
            </Authentication>
            <Reservation>
                <StayInfos>
                    <StayInfo>
                        <PropertyID>'.$booking->property->ru_property_id.'</PropertyID>
                        <DateFrom>'.date('Y-m-d', strtotime($booking->checkin_date)).'</DateFrom>
                        <DateTo>'.date('Y-m-d', strtotime($booking->checkout_date)).'</DateTo>
                        <NumberOfGuests>'.$booking->no_of_adult.'</NumberOfGuests>
                        <Costs>
                            <RUPrice>'.round($total_price).'</RUPrice>
                            <ClientPrice>'.$booking->payable_amount.'</ClientPrice>
                            <AlreadyPaid>'.$booking->payable_amount.'</AlreadyPaid>
                            <ChannelCommission>0.00</ChannelCommission>
                        </Costs>
                    </StayInfo>
                </StayInfos>
                <CancellationPolicyInfo>
                    <PolicyText>Cancellation Policy</PolicyText>
                    <CancellationPolicies>
                        <CancellationPolicy ValidFrom="0" ValidTo="3">100</CancellationPolicy>
                        <CancellationPolicy ValidFrom="4" ValidTo="10">50</CancellationPolicy>
                    </CancellationPolicies>
                </CancellationPolicyInfo>
                <CustomerInfo>
                    <Name>'.json_decode($booking->customer_detail)->first_name.'</Name>
                    <SurName>'.json_decode($booking->customer_detail)->last_name.'</SurName>
                    <Email>'.json_decode($booking->customer_detail)->email.'</Email>
                    <Phone>'.json_decode($booking->customer_detail)->mobile_number.'</Phone>
                    <CountryID>42</CountryID>
                </CustomerInfo>
                <GuestDetailsInfo>
                    <NumberOfAdults>'.$booking->no_of_adult.'</NumberOfAdults>
                    <NumberOfChildren>0</NumberOfChildren>
                    <NumberOfInfants>0</NumberOfInfants>
                    <NumberOfPets>0</NumberOfPets>
                </GuestDetailsInfo>
                <Comments>Booking from nook and co website</Comments>
            </Reservation>
        </Push_PutConfirmedReservationMulti_RQ>';
    return $req;
}

function getAllLocation(){
    $mainQuery = TblLocation::get();
    return $mainQuery;
}


function saveGuestId($name=NULL, $email=NULL, $mobile_no=NULL){
    DB::table('booking_guest_ids')->insert(['name'=>$name,'email'=>$email, 'mobile_no'=>$mobile_no]);
    return true;
}



function propertyListByLocation($ids, $guests){

    $query = TblHome::query();
    $query->whereIn('tbl_homes.id', $ids);
    $query->where('tbl_homes.status', 1);
    $query->where('tbl_homes.maximum_number_of_guests', '>=', $guests);
    $query->whereNull('tbl_homes.deleted_at');
    $query->leftJoin('tbl_location', 'tbl_homes.location_id', '=', 'tbl_location.id');
    $query->with(['price', 'images', 'imagesVideos', 'ImportantInformation.iconImage', 'tags', 'amenities', 'homeAmenities', 'homeFaqs', 'homeFeatures', 'homeReviews', 'additionalCharge', 'homeImageVideo']);
    $properties = $query->get(['tbl_homes.*', 'tbl_location.id as location_id', 'tbl_location.location_name']);

    $finalArray = array();
    foreach($properties as $key=>$property){
        $propertyCheckInDate = DB::table('ru_property_availabilities')->where('ru_property_id', $property->ru_property_id)->where('is_available', 'yes')->where('availability_date', '>=', date('Y-m-d'))->orderBy('availability_date', 'asc')->first();
        if(isset($propertyCheckInDate->availability_date)){
            $checkInDate =  $propertyCheckInDate->availability_date;
        }
        else{
            $checkInDate =  date('Y-m-d'); 
        }
        $checkOutDate = date('Y-m-d', strtotime($checkInDate. '+1 days'));
        $price = RuPropertyPrice::where('ru_property_id', $property->ru_property_id)->whereBetween('price_date', [date('Y-m-d', strtotime($checkInDate)),date('Y-m-d', strtotime(date('Y-m-d', strtotime($checkOutDate)). '-1 days'))])->sum('price');

        if($price > 0){
            $property->price =  $price;
            $per_night_price = $price;
        }
        // else{
        //     $xmlReqForPropertyPrice = "<Pull_ListPropertyPrices_RQ>
        //         <Authentication>
        //             <UserName>".config('ru.RU_USER_NAME')."</UserName>
        //             <Password>".config('ru.RU_PASSWORD')."</Password>
        //         </Authentication>
        //         <PropertyID>".$property->ru_property_id."</PropertyID>
        //         <DateFrom>".date('Y-m-d', strtotime($checkInDate))."</DateFrom>
        //         <DateTo>".date('Y-m-d', strtotime(date('Y-m-d', strtotime($checkOutDate)). '-1 days'))."</DateTo>
        //     </Pull_ListPropertyPrices_RQ>";

        //     $ruPropertyPriceResponse = MasterHelper::makeXmlRequest($xmlReqForPropertyPrice);
        //     $priceListDateWise = $ruPropertyPriceResponse['data']['Prices']['Season'];
        //     $property->price =  $priceListDateWise['Price'];
        //     $per_night_price = $priceListDateWise['Price'];
        // }
        if(setting()->website_markup){
            $per_night_price = $per_night_price +  ($per_night_price*setting()->website_markup)/100;
        }
        $property->checkInDate =  $checkInDate;
        $property->checkOutDate =  $checkOutDate;
        $date_difference_count = MasterHelper::getDateDifference($checkInDate, $checkOutDate);
        $property->noOfNights =  (integer)$date_difference_count;  
        $property->per_room_price = $per_night_price/$property->no_of_bedrooms;
        $property->per_night_price =  round($per_night_price);
        array_push($finalArray, $property);
    }
    return $finalArray;
}

function propertyListByLocationSlug($ids, $guests){

    $query = TblHome::query();
    $query->whereIn('tbl_homes.url_key', $ids);
    $query->where('tbl_homes.status', 1);
    $query->where('tbl_homes.maximum_number_of_guests', '>=', $guests);
    $query->whereNull('tbl_homes.deleted_at');
    $query->leftJoin('tbl_location', 'tbl_homes.location_id', '=', 'tbl_location.id');
    $query->with(['price', 'images', 'imagesVideos', 'ImportantInformation.iconImage', 'tags', 'amenities', 'homeAmenities', 'homeFaqs', 'homeFeatures', 'homeReviews', 'additionalCharge', 'homeImageVideo']);
    
    
    $query->whereHas('propertyAvailabilities', function ($query) {
        $query->where('availability_date', '>=', date('Y-m-01'));
        $query->where('is_available', '!=', 'no');
    });
    $properties = $query->get(['tbl_homes.*', 'tbl_location.id as location_id', 'tbl_location.location_name']);
    $guestOptions  = guestOptions();
    $finalArray = array();
    foreach($properties as $key=>$property){
        $propertyCheckInDate = DB::table('ru_property_availabilities')->where('ru_property_id', $property->ru_property_id)->where('is_available', 'yes')->where('availability_date', '>=', date('Y-m-d'))->orderBy('availability_date', 'asc')->first();
        if(isset($propertyCheckInDate->availability_date)){
            $checkInDate =  $propertyCheckInDate->availability_date;
        }
        else{
            $checkInDate =  date('Y-m-d'); 
        }
        $checkOutDate = date('Y-m-d', strtotime($checkInDate. '+1 days'));
        $price = RuPropertyPrice::where('ru_property_id', $property->ru_property_id)->whereBetween('price_date', [date('Y-m-d', strtotime($checkInDate)),date('Y-m-d', strtotime(date('Y-m-d', strtotime($checkOutDate)). '-1 days'))])->sum('price');

        if($price > 0){
            $property->price =  $price;
            $per_night_price = $price;
            if(setting()->website_markup){
                $per_night_price = $per_night_price +  ($per_night_price*setting()->website_markup)/100;
            }
            $property->checkInDate =  $checkInDate;
            $property->checkOutDate =  $checkOutDate;
            $date_difference_count = MasterHelper::getDateDifference($checkInDate, $checkOutDate);
            $property->noOfNights =  (integer)$date_difference_count;  
            $property->per_room_price = $per_night_price/$property->no_of_bedrooms;
            $property->per_night_price =  round($per_night_price);
            array_push($finalArray, $property);
        }
    }
    return $finalArray;
}

function propertyListByBasedLocation($ids, $guests){

    $query = TblHome::query();
    $query->whereIn('tbl_homes.id', $ids);
    $query->where('tbl_homes.status', 1);
    $query->where('tbl_homes.maximum_number_of_guests', '>=', $guests);
    $query->whereNull('tbl_homes.deleted_at');
    $query->leftJoin('tbl_location', 'tbl_homes.location_id', '=', 'tbl_location.id');
    $query->with(['price', 'images', 'imagesVideos', 'ImportantInformation.iconImage', 'tags', 'amenities', 'homeAmenities', 'homeFaqs', 'homeFeatures', 'homeReviews', 'additionalCharge', 'homeImageVideo']);
    
    
    $query->whereHas('propertyAvailabilities', function ($query) {
        $query->where('availability_date', '>=', date('Y-m-01'));
        $query->where('is_available', '!=', 'no');
    });
    $properties = $query->get(['tbl_homes.*', 'tbl_location.id as location_id', 'tbl_location.location_name']);

    

   

    $guestOptions  = guestOptions();
    $finalArray = array();
    foreach($properties as $key=>$property){
        $propertyCheckInDate = DB::table('ru_property_availabilities')->where('ru_property_id', $property->ru_property_id)->where('is_available', 'yes')->where('availability_date', '>=', date('Y-m-d'))->orderBy('availability_date', 'asc')->first();
        if(isset($propertyCheckInDate->availability_date)){
            $checkInDate =  $propertyCheckInDate->availability_date;
        }
        else{
            $checkInDate =  date('Y-m-d'); 
        }
        $checkOutDate = date('Y-m-d', strtotime($checkInDate. '+1 days'));
        $price = RuPropertyPrice::where('ru_property_id', $property->ru_property_id)->whereBetween('price_date', [date('Y-m-d', strtotime($checkInDate)),date('Y-m-d', strtotime(date('Y-m-d', strtotime($checkOutDate)). '-1 days'))])->sum('price');

        if($price > 0){
            $property->price =  $price;
            $per_night_price = $price;
            
            if(setting()->website_markup){
                $per_night_price = $per_night_price +  ($per_night_price*setting()->website_markup)/100;
            }
            $property->checkInDate =  $checkInDate;
            $property->checkOutDate =  $checkOutDate;
            $date_difference_count = MasterHelper::getDateDifference($checkInDate, $checkOutDate);
            $property->noOfNights =  (integer)$date_difference_count;  
            $property->per_room_price = $per_night_price/$property->no_of_bedrooms;
            $property->per_night_price =  $per_night_price;
            array_push($finalArray, $property);
        }
    }
    return $finalArray;
}


function getPriceAndAvalibility($ru_property_id){
    $checkInDate =  date('Y-m-d'); 
    $propertyCheckInDate = DB::table('ru_property_availabilities')->where('ru_property_id', $ru_property_id)->where('is_available', 'yes')->where('availability_date', '>=', $checkInDate)->orderBy('availability_date', 'asc')->first();
    if(isset($propertyCheckInDate->availability_date)){
        $checkInDate =  $propertyCheckInDate->availability_date;
    }
    $checkOutDate = date('Y-m-d', strtotime($checkInDate. '+1 days'));
    $price = RuPropertyPrice::where('ru_property_id', $ru_property_id)->whereBetween('price_date', [date('Y-m-d', strtotime($checkInDate)),date('Y-m-d', strtotime(date('Y-m-d', strtotime($checkOutDate)). '-1 days'))])->sum('price');

    if(setting()->website_markup){
        $price = $price +  ($price*setting()->website_markup)/100;
    }
    return array('per_night_price'=>$price, 'next_available_date_from'=>$checkInDate, 'next_available_date_to'=>$checkOutDate);
}


function reservationXmlRequestNew($booking){
    $price = RuPropertyPrice::where('ru_property_id', $booking->property->ru_property_id)->whereBetween('price_date', [date('Y-m-d', strtotime($booking->checkin_date)),date('Y-m-d', strtotime(date('Y-m-d', strtotime($booking->checkout_date)). '-1 days'))])->sum('price');
    $req='<Push_PutConfirmedReservationMulti_RQ>
            <Authentication>
                <UserName>'.config('ru.RU_USER_NAME').'</UserName>
                <Password>'.config('ru.RU_PASSWORD').'</Password>
            </Authentication>
            <Reservation>
                <StayInfos>
                    <StayInfo>
                        <PropertyID>'.$booking->property->ru_property_id.'</PropertyID>
                        <DateFrom>'.date('Y-m-d', strtotime($booking->checkin_date)).'</DateFrom>
                        <DateTo>'.date('Y-m-d', strtotime($booking->checkout_date)).'</DateTo>
                        <NumberOfGuests>'.$booking->no_of_adult.'</NumberOfGuests>
                        <Costs>
                            <RUPrice>'.round($price).'</RUPrice>
                            <ClientPrice>'.$booking->payable_amount.'</ClientPrice>
                            <AlreadyPaid>0.00</AlreadyPaid>
                            <ChannelCommission>0.00</ChannelCommission>
                        </Costs>
                    </StayInfo>
                </StayInfos>
                <CancellationPolicyInfo>
                    <PolicyText>Full refund until 11 days before arrival. 50% charge from 4 to 10 days before arrival. 100% charge from 0 to 3 days before arrival.</PolicyText>
                    <CancellationPolicies>
                        <CancellationPolicy ValidFrom="0" ValidTo="3">100</CancellationPolicy>
                        <CancellationPolicy ValidFrom="4" ValidTo="10">50</CancellationPolicy>
                    </CancellationPolicies>
                </CancellationPolicyInfo>
                <CustomerInfo>
                    <Name>'.json_decode($booking->customer_detail)->first_name.'</Name>
                    <SurName>'.json_decode($booking->customer_detail)->last_name.'</SurName>
                    <Email>'.json_decode($booking->customer_detail)->email.'</Email>
                    <Phone>'.json_decode($booking->customer_detail)->mobile_number.'</Phone>
                    <CountryID>42</CountryID>
                </CustomerInfo>
                <GuestDetailsInfo>
                    <NumberOfAdults>'.$booking->no_of_adult.'</NumberOfAdults>
                    <NumberOfChildren>0</NumberOfChildren>
                    <NumberOfInfants>0</NumberOfInfants>
                    <NumberOfPets>0</NumberOfPets>
                </GuestDetailsInfo>
                <Comments>This is the testing booking</Comments>
            </Reservation>
        </Push_PutConfirmedReservationMulti_RQ>';
    return $req;
}


function verifyBooking($propertyId, $checkin_date, $checkout_date){
    $checkInDate =  date('Y-m-d', strtotime($checkin_date)); 
    $checkOutDate =  date('Y-m-d', strtotime($checkout_date));
    $lastDate = date('Y-m-d', strtotime($checkout_date. '-1 days'));
    $property = TblHome::where('id', $propertyId)->first();
    $priceFormDB = RuPropertyPrice::where('ru_property_id', $property->ru_property_id)->whereBetween('price_date', [date('Y-m-d', strtotime($checkInDate)),date('Y-m-d', strtotime(date('Y-m-d', strtotime($checkOutDate)). '-1 days'))])->sum('price');
    $xmlReqForPropertyPrice = "<Pull_ListPropertyPrices_RQ>
        <Authentication>
            <UserName>".config('ru.RU_USER_NAME')."</UserName>
            <Password>".config('ru.RU_PASSWORD')."</Password>
        </Authentication>
        <PropertyID>".$property->ru_property_id."</PropertyID>
        <DateFrom>".$checkInDate."</DateFrom>
        <DateTo>".$lastDate."</DateTo>
    </Pull_ListPropertyPrices_RQ>";
    $ruPropertyPriceResponse = MasterHelper::makeXmlRequest($xmlReqForPropertyPrice);
    $price = 0;

    if(isset($ruPropertyPriceResponse['data']['Prices'])){
        if(isset($ruPropertyPriceResponse['data']['Prices']['Season'][0]['@attributes'])){
            foreach ($ruPropertyPriceResponse['data']['Prices']['Season'] as $season) {
                $from = Carbon::parse($season['@attributes']['DateFrom']);
                $to = Carbon::parse($season['@attributes']['DateTo']);
                $pricePerDay = (float)$season['Price'];
                $period = CarbonPeriod::create($from, $to);
                $daysCount = $period->count();
                $price =$price + $pricePerDay * $daysCount;
            }
        }
        else{
            $from = Carbon::parse($ruPropertyPriceResponse['data']['Prices']['Season']['@attributes']['DateFrom']);
            $to = Carbon::parse($ruPropertyPriceResponse['data']['Prices']['Season']['@attributes']['DateTo']);
            $pricePerDay = (float)$ruPropertyPriceResponse['data']['Prices']['Season']['Price'];
            $period = CarbonPeriod::create($from, $to);
            $daysCount = $period->count();
            $price =$price + $pricePerDay * $daysCount;
        }
    }
    $isPrice = false;
    
    if(round($price) == round($priceFormDB)){
        $isPrice = true;
    }
    return $isPrice;
}


function blockPropertyAvailabilityInRuNook($ru_id, $checkin_date, $checkout_date){
    $ck = date('Y-m-d', strtotime($checkout_date));
    if($checkout_date > $checkin_date){
        $checkoutDate = date('Y-m-d', strtotime($ck . '-1 day'));
    }
    else{
        $checkoutDate = $ck;
    }
    
     
    RuPropertyAvailability::where('ru_property_id', $ru_id)->whereBetween('availability_date', [$checkin_date, $checkoutDate])->update(['is_available'=>'no']);

    $xml = "<Push_PutAvbUnits_RQ>
                <Authentication>
                    <UserName>".config('ru.RU_USER_NAME')."</UserName>
                    <Password>".config('ru.RU_PASSWORD')."</Password>
                </Authentication>
                <MuCalendar PropertyID='".$ru_id."'>
                    <Date From='".date('Y-m-d', strtotime($checkin_date))."' To='".date('Y-m-d', strtotime($checkoutDate))."'>
                        <U>0</U>
                        <C>4</C>
                    </Date>
                </MuCalendar>
            </Push_PutAvbUnits_RQ>";
    $xmlResponse = MasterHelper::makeXmlRequest($xml);
    
    $home = TblHome::where('ru_property_id', $ru_id)->first();
    if (!empty($home) && !empty($home->hyper_guest_id)) {
        $hyperguestService = app(HyperGuestService::class);
        $hyperguestService->blockHyperguestAvailabilityfromRU($home->hyper_guest_id, $checkin_date, $checkoutDate);
    }
    
    return $xmlResponse;
}