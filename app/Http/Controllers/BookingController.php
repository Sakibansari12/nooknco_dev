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
use Illuminate\Support\Collection;
use Mail;



class BookingController extends Controller{

    // public function saveBookingDetail(Request $request){
    //     // dd($request);
    //     $count = DB::table("ru_property_availabilities")
    //                     ->where("ru_property_id", $request->propertyId)
    //                     ->where(
    //                         "availability_date",
    //                         ">=",
    //                         date('y-m-d', strtotime($request->checkin_date))
    //                     )
    //                     ->where(
    //                         "availability_date",
    //                         "<=",
    //                         date('y-m-d', strtotime($request->checkout_date))
    //                     )
    //                     ->where("is_available", "no")
    //                     ->count();
    //     $count = 0;           
    //     if($count == 0){                
    //         session(['bookingDetail'=>$request->all()]);
    //         session(['checkin_date' => date('y-m-d', strtotime($request->checkin_date))]);
    //         session(['checkout_date' => date('y-m-d', strtotime($request->checkout_date))]);
    //         session(['adultsCount' => $request->adults]);
    //         session(['childrenCount' => $request->children]);
    //         session(['petsCount' => $request->pets]);
    //         session(['tot_guest' => $request->tot_guest]);
    //         session(['all_total_guests' => $request->all_total_guests]);
            
            
    //         return response()->json([
    //                 'status' => true,
    //                 'type' => 'success',
    //                 'message' => "Success",
    //             ], 200);
            
            
    //         // if (!checkAuth()) {
    //         //     return response()->json([
    //         //         'status' => false,
    //         //         'type' => 'login',
    //         //         'redirect' => route('customer.login'). '?uri=' . urlencode($request->url),
    //         //         'message' => 'Please login to continue.',
    //         //     ]);
    //         // }
    //         // else{
    //         //     return response()->json([
    //         //         'status' => true,
    //         //         'type' => 'success',
    //         //         'message' => "Success",
    //         //     ], 200);
    //         // }
            
            
    //     }
    //     else{
    //         return response()->json([
    //             'status' => false,
    //             'type' => 'unavailable',
    //             'message' => 'The property has already been booked for the selected date range.',
    //         ]);
    //     }
    // }
    
    
    public function saveBookingDetail(Request $request){
        $xmlReqForPropertyPrice = "<Pull_ListPropertyAvailabilityCalendar_RQ>
                <Authentication>
                    <UserName>".config('ru.RU_USER_NAME')."</UserName>
                    <Password>".config('ru.RU_PASSWORD')."</Password>
                </Authentication>
                <PropertyID>".$request->propertyId."</PropertyID>
                <DateFrom>".date('Y-m-d', strtotime($request->checkin_date))."</DateFrom>
                <DateTo>".date('Y-m-d', strtotime($request->checkout_date))."</DateTo>
            </Pull_ListPropertyAvailabilityCalendar_RQ>";
        $ruPropertyPriceResponse = MasterHelper::makeXmlRequest($xmlReqForPropertyPrice);
        
      
        $minstay = 1;
        $changeover = 1;
        $isBlockedArr = array();
        $minStayArray = array();
        if(isset($ruPropertyPriceResponse['data']['PropertyCalendar']['CalDay'])){
            foreach($ruPropertyPriceResponse['data']['PropertyCalendar']['CalDay'] as $key=> $calendra){
                if($key==0){
                  // $minstay = $calendra['MinStay'];
                   //$changeover = $calendra['Changeover'];
                }
                if($calendra['IsBlocked']=='true'){
                    array_push($isBlockedArr, 1);
                }
                array_push($minStayArray, $calendra['MinStay']);
            }
        }
        
        if($minStayArray){
           //array_pop($minStayArray);
           $minstay = max($minStayArray);
        }
     
        if(count($isBlockedArr) == 0){ 
            $date_difference_count = MasterHelper::getDateDifference(
                date('Y-m-d', strtotime($request->checkin_date)),
                date('Y-m-d', strtotime($request->checkout_date))
            );
            
            if($changeover == 1){
                if ((int)$minstay <= (int)$date_difference_count) {
                    session(['bookingDetail'=>$request->all()]);
                    session(['checkin_date' => date('y-m-d', strtotime($request->checkin_date))]);
                    session(['checkout_date' => date('y-m-d', strtotime($request->checkout_date))]);
                    session(['adultsCount' => $request->adults]);
                    session(['childrenCount' => $request->children]);
                    session(['petsCount' => $request->pets]);
                    session(['tot_guest' => $request->tot_guest]);
                    session(['all_total_guests' => $request->all_total_guests]);
                    return response()->json(['status' => true, 'type' => 'success', 'message' => "Success",], 200);
                }
                else{
                    return response()->json([
                        'status' => false,
                        'type' => 'unavailable',
                        'message' => 'The minimum booking date should be ' . (int) $minstay . ' days',
                    ]);
                    
                }
            }
            else{
                return response()->json([
                    'status' => false,
                    'type' => 'unavailable',
                    'message' => 'The '.$request->checkin_date.' is not available for the checkin.',
                ]);
            }
        }
        else{
            return response()->json([
                'status' => false,
                'type' => 'unavailable',
                'message' => 'The property has already been booked for the selected date range.',
            ]);
        }
    }
}

