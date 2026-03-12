<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use App\Models\RuPropertyMinstay;
use App\Models\TblHome;
use App\Models\RuMinStay;
use DB;


class MinStayController extends Controller{
    // public function syncMinStay($date, $id){
    //     set_time_limit(0);
    //     $list = TblHome::where('id', $id)->whereNotNull('ru_property_id')->get();
    //     $client = new Client();
    //     $headers = ['Content-Type' => 'application/xml'];
        
    //     $from = $date;
    //     $to = date('Y-m-d', strtotime($date . ' +1 day'));
    //     $minStayNo = 1;
    //     foreach ($list as $detail) {
    //         $body = "<Pull_ListPropertyMinStay_RQ>
    //             <Authentication>
    //                 <UserName>" . config('ru.RU_USER_NAME') . "</UserName>
    //                 <Password>" . config('ru.RU_PASSWORD') . "</Password>
    //             </Authentication>
    //             <PropertyID>" . $detail->ru_property_id . "</PropertyID>
    //             <DateFrom>".$from."</DateFrom>
    //             <DateTo>".$to."</DateTo>
    //         </Pull_ListPropertyMinStay_RQ>";           
    //         $request = new Request('POST', 'https://rm.rentalsunited.com/api/Handler.ashx', $headers, $body);
    //         $res = $client->sendAsync($request)->wait();
    //         $res->getBody();
    //         $xml = new \SimpleXMLElement($res->getBody());
    //         $status = (string)$xml->Status;
    //         if(isset($xml->Status) &&  (string)$xml->Status == 'Success'){
    //             $response_id = (string)$xml->ResponseID;
    //             $property_id = (string)$xml->PropertyMinStay['PropertyID'];
    //             foreach ($xml->PropertyMinStay->MinStay as $minStay) {
    //                 if(date('Y-m-d', strtotime((string)$minStay['DateFrom'])) == $date){
    //                     $minStayNo = (string)$minStay;
    //                 }    
    //             }
    //         }
    //     }
    //     return $minStayNo;
    // }
    
    
    public function syncMinStay($date, $id){
        set_time_limit(0);
        $property = TblHome::where('id', $id)->whereNotNull('ru_property_id')->first();
       
        $date = date('Y-m-d', strtotime($date));
        $minStayNo = 1;
        
        $minStayDetail = RuMinStay::where(['ru_property_id'=>$property->ru_property_id, 'minstay_date'=>$date])->first();
        if($minStayDetail){
            $minStayNo = $minStayDetail->minstay;
        }
        return $minStayNo;
    }


    // public function syncMinStayFromTo($date, $id){
    //     set_time_limit(0);
    //     $list = TblHome::where('id', $id)->whereNotNull('ru_property_id')->get();
    //     $client = new Client();
    //     $headers = ['Content-Type' => 'application/xml'];

    //     $from = $date;
    //     $to = date('Y-m-d', strtotime($date . ' +180 day'));
    //     $minStay = 1;
    //     foreach ($list as $detail) {
    //         $body = "<Pull_ListPropertyMinStay_RQ>
    //             <Authentication>
    //                 <UserName>" . config('ru.RU_USER_NAME') . "</UserName>
    //                 <Password>" . config('ru.RU_PASSWORD') . "</Password>
    //             </Authentication>
    //             <PropertyID>" . $detail->ru_property_id . "</PropertyID>
    //             <DateFrom>".$from."</DateFrom>
    //             <DateTo>".$to."</DateTo>
    //         </Pull_ListPropertyMinStay_RQ>";

    //         $request = new Request('POST', 'https://rm.rentalsunited.com/api/Handler.ashx', $headers, $body);
    //         $res = $client->sendAsync($request)->wait();
    //         $res->getBody();
    //         $xml = new \SimpleXMLElement($res->getBody());
    //         $status = (string)$xml->Status;



    //         $minStayArray = array();
    //         if(isset($xml->Status) &&  (string)$xml->Status == 'Success'){

    //             $response_id = (string)$xml->ResponseID;
    //             $property_id = (string)$xml->PropertyMinStay['PropertyID'];

    //             foreach ($xml->PropertyMinStay->MinStay as $minStay) {
    //                 $arr = array('from'=>(string)$minStay['DateFrom'], 'to'=>(string)$minStay['DateTo'], 'minStay'=>(string) (string)$minStay);
    //                 array_push($minStayArray, $arr);
    //             }
    //         }
    //     }


    //     $datesWithMinStay = [];

    //     $currentDate = Carbon::now()->startOfDay();

    //     // Determine the start date of the first range
       
        
    //     if(isset($minStayArray[0]['from'])){
    //          $firstRangeStartDate = Carbon::parse($minStayArray[0]['from']);

    //     // Populate dates from today until the first range's start date with minStay of 1
    //         while ($currentDate->lt($firstRangeStartDate)) {
    //             $dateString = $currentDate->format('Y-m-d');
    //             $datesWithMinStay[$dateString] = 1;
    //             $currentDate->addDay();
    //         }
    
    //         // Loop through each range
    //         foreach ($minStayArray as $range) {
    //             // Use Carbon for date handling
    //             $startDate = Carbon::parse($range['from']);
    //             $endDate = Carbon::parse($range['to']);
    //             $minStay = $range['minStay'];
    
    //             // Loop from start date to end date
    //             while ($startDate->lte($endDate)) {
    //                 // Format the date as string and store with min stay
    //                 $dateString = $startDate->format('Y-m-d');
    //                 $datesWithMinStay[$dateString] = (integer)$minStay;
    
    //                 // Move to the next day
    //                 $startDate->addDay();
    //             }
    //         }
    //     }
    //     else{
    //         $form = date('Y-m-d');
    //         $to = date('Y-m-d', strtotime($form . ' +180 day'));
    //         $startDate = Carbon::parse($form);
    //         $endDate = Carbon::parse($to);
       
    //         // Loop from start date to end date
    //         while ($startDate->lte($endDate)) {
    //             // Format the date as string and store with min stay
    //             $dateString = $startDate->format('Y-m-d');
    //             $datesWithMinStay[$dateString] =1;

    //             // Move to the next day
    //             $startDate->addDay();
    //         }
    //     }
        
    //     return $datesWithMinStay;
    // }
    
    
    public function syncMinStayFromTo($date, $id){
        set_time_limit(0);
        $property = TblHome::where('id', $id)->whereNotNull('ru_property_id')->first();
        $client = new Client();
        $headers = ['Content-Type' => 'application/xml'];

        $from = $date;
        $to = date('Y-m-d', strtotime($date . ' +180 day'));
        $minStay = 1;

        $minStayDetail = RuMinStay::where(['ru_property_id'=>$property->ru_property_id])->whereBetween('minstay_date', [$from, $to])->get(['minstay_date', 'minstay'])->toArray();

        $datesWithMinStay = array();
        if($minStayDetail){
            $datesWithMinStay = array_column($minStayDetail, 'minstay', 'minstay_date');
        }
        return $datesWithMinStay;
    }
}
