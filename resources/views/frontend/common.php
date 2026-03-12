<?php

use App\Models\TblLocation;
use App\Models\TblSitesetting;
use App\Models\TblGst;
use App\helper\MasterHelper;
use App\Models\TblHome;
use App\Models\RuPropertyAvailability;
use App\Models\PropertyBooking;

function getLocationList(){
    return TblLocation::where('status', 1)->get()->toArray();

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
    $ck = date('Y-m-d', strtotime($checkout_date));
    if($checkout_date > $checkin_date){
        $checkoutDate = date('Y-m-d', strtotime($ck . '-1 day'));
    }
    else{
        $checkoutDate = $checkout_date;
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
                        <C>3</C>
                    </Date>
                </MuCalendar>
            </Push_PutAvbUnits_RQ>";
    $xmlResponse = MasterHelper::makeXmlRequest($xml);
    return $xmlResponse;
}

function unBlockPropertyAvailabilityInRu($ru_id, $checkin_date, $checkout_date){
    $ck = date('Y-m-d', strtotime($checkout_date));
    if($checkout_date > $checkin_date){
        $checkoutDate = date('Y-m-d', strtotime($ck . '-1 day'));
    }
    else{
        $checkoutDate = $ck;
    }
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
    return $xmlResponse;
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
            'title'=>'Adults',
            'sub_title'=>'Ages 18+',
            'count'=>$c1
        ),
        1=>array(
            'name'=>'age_6_17',
            'title'=>'Children',
            'sub_title'=>'Ages 6 -17',
            'count'=>$c2
        ),
        2=>array(
            'name'=>'under_5',
            'title'=>'Infants',
            'sub_title'=>'Under 5',
            'count'=>0
        )
    );
    return $guestOptions;
}


function ratings($rating){
    return explode('.', $rating);
}


function propertyList($search_parameters){
    try {
        $no_of_guests = (integer)$search_parameters['age_18_plus'] + (integer)$search_parameters['age_6_17'];
        $last_date =  date('Y-m-d', strtotime($search_parameters['departureDate']. '-1 days'));
        $checkin_date =  $search_parameters['arrivalDate'];
        if($last_date == $search_parameters['arrivalDate']){
            $date_difference_count = 1;
        }
        else{
            $date_difference_count = MasterHelper::getDateDifference($search_parameters['arrivalDate'], $search_parameters['arrivalDate']);
        }
        if($date_difference_count > 1){
            $date_difference_count = $date_difference_count;
        }
        else{
            $date_difference_count = 1;
        }
        $location_id = $search_parameters['location_id'];
        $query = TblHome::query();
        $query->when($location_id != '', function ($q) use ($location_id) {
            return $q->where('location_id', $location_id);
        });
        $query->when($no_of_guests != 0, function ($q) use ($no_of_guests) {
            return $q->where('maximum_number_of_guests', '>=', $no_of_guests);
        });
        $list = $query->with(['additionalCharge', 'images'])->whereNotNull('ru_property_id')->get();
        
        

        $filtered_property_list = array();
        if(!empty($list)){
            foreach($list as $detail){
                $checkIsAvailable = DB::table('ru_property_availabilities')->where('ru_property_id', $detail->ru_property_id)->where('availability_date', $checkin_date)->first('is_available');

                // $checkIsAvailable = DB::table('ru_property_availabilities')->where('ru_property_id', $detail->ru_property_id)->whereDateBetween('availability_date', [$checkin_date, $search_parameters['departureDate']])->where('is_available', 'no')->count();
                $price = 0;
                if($checkIsAvailable && $checkIsAvailable->is_available =='yes'){
                    $price = $initial_price = 0;
                    do {
                        $xmlReqForPropertyPrice = "<Pull_ListPropertyPrices_RQ>
                            <Authentication>
                                <UserName>".config('ru.RU_USER_NAME')."</UserName>
                                <Password>".config('ru.RU_PASSWORD')."</Password>
                            </Authentication>
                            <PropertyID>".$detail->ru_property_id."</PropertyID>
                            <DateFrom>".$checkin_date."</DateFrom>
                            <DateTo>".$checkin_date."</DateTo>
                        </Pull_ListPropertyPrices_RQ>";
                        $ruPropertyPriceResponse = MasterHelper::makeXmlRequest($xmlReqForPropertyPrice);

                        if($ruPropertyPriceResponse){
                            if(isset($ruPropertyPriceResponse['data']['Prices'])){
                                if(isset($ruPropertyPriceResponse['data']['Prices']['Season'])){
                                    if(isset($ruPropertyPriceResponse['data']['Prices']['Season']['Price'])){
                                        $price = $price +  $ruPropertyPriceResponse['data']['Prices']['Season']['Price'];
                                    }
                                }
                            }
                        }
                        $checkin_date = date('Y-m-d', strtotime($checkin_date . '+1 day'));
                    }while ($checkin_date <=$last_date);
                }
                if($price >0){
                    $gst_amount = 0;
                    $gstPrecentage = 0;
                    $getAppliedGst  = getAppliedGst($price);
                    if($getAppliedGst){
                        $precentageAmount = ($price*$getAppliedGst->gst_percentage)/100;
                        $gst_amount = $precentageAmount;
                        $gstPrecentage = $getAppliedGst->gst_percentage;
                    }
                    $detail->price = $price;
                    $detail->per_night_price = $price/$date_difference_count;
                    $detail->initial_price = $price;
                    $detail->gst_amount = $gst_amount;
                    $detail->gst_percentage = $gstPrecentage;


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
        0                   => 'Zero',
        1                   => 'One',
        2                   => 'Two',
        3                   => 'Three',
        4                   => 'Four',
        5                   => 'Five',
        6                   => 'Six',
        7                   => 'Seven',
        8                   => 'Eight',
        9                   => 'Nine',
        10                  => 'Ten',
        11                  => 'Eleven',
        12                  => 'Twelve',
        13                  => 'Thirteen',
        14                  => 'Fourteen',
        15                  => 'Fifteen',
        16                  => 'Sixteen',
        17                  => 'Seventeen',
        18                  => 'Eighteen',
        19                  => 'Nineteen',
        20                  => 'Twenty',
        30                  => 'Thirty',
        40                  => 'Forty',
        50                  => 'Fifty',
        60                  => 'Sixty',
        70                  => 'Seventy',
        80                  => 'Eighty',
        90                  => 'Ninety',
        100                 => 'Hundred',
        1000                => 'Thousand',
        100000              => 'Lakh',
        10000000            => 'Crore'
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

