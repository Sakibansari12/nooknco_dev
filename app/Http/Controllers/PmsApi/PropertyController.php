<?php

namespace App\Http\Controllers\PmsApi;

use Maatwebsite\Excel\Facades\Excel;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Str;  

use Illuminate\Support\Facades\Storage;

use App\Models\TblHome;

use App\Models\PropertyBooking;
use App\Models\PropertyBookingPaymentRequest;

use App\helper\MasterHelper;
use Illuminate\Support\Collection;
use App\Models\BookingGuestId;

use App\Models\BookingEnquiry;
use App\Models\TblGst;
use App\Models\TblSitesetting;
use App\Exports\BookingExport;
use App\Mail\BookingConfirmationEmail;
use App\Mail\BookingEnquiryUnavailableEmail;
use App\Mail\BookingCancellationEmail;
use App\Mail\BookingPropertyHoldEmail;
use App\Mail\BookingPaymentRequestEmail;

use App\Mail\PaymentRequestConfirmationEmail;
use App\Services\RazorpayService;
use App\Models\RuPropertyPrice;
use DB;
use Mail;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\MinStayController;

use Carbon\Carbon;


class PropertyController extends Controller{

    public function propertyList(Request $request){
        try {
            $no_of_guests = $request->no_adults;
            $last_date = date(
                "Y-m-d",
                strtotime($request->checkout_date . "-1 days")
            );
            $checkin_date = $request->checkin_date;
            if ($last_date == $request->checkin_date) {
                $date_difference_count = 1;
            } else {
                $date_difference_count = MasterHelper::getDateDifference(
                    $request->checkin_date,
                    $request->checkout_date
                );
            }
            $location_id = $request->location_id;
            $query = TblHome::query();
            $query->when($location_id != "", function ($q) use ($location_id) {
                return $q->where("location_id", $location_id);
            });
            $query->when($no_of_guests != 0, function ($q) use ($no_of_guests) {
                return $q->where(
                    "maximum_number_of_guests",
                    ">=",
                    $no_of_guests
                );
            });
            $list = $query
                ->with("additionalCharge")
                ->whereNotNull("ru_property_id")
                ->get();

            $filtered_property_list = [];

            if (!empty($list)) {
                foreach ($list as $detail) {
                    $checkoutDate = $request->checkout_date;
                    $next_date_after_checkout_date = date(
                        "Y-m-d",
                        strtotime($request->checkout_date . "+1 days")
                    );
                    
                    $count1 = DB::table("ru_property_availabilities")
                        ->where("ru_property_id", $detail->ru_property_id)
                        ->where("availability_date", $last_date)
                        ->where("is_available", "no")->count();
                    
                    $count2 = DB::table("ru_property_availabilities")
                        ->where("ru_property_id", $detail->ru_property_id)
                        ->where("availability_date", ">=",$request->checkout_date)
                        ->where("availability_date", "<=",$next_date_after_checkout_date)->where("is_available", "no")->count();
                    
                    if($count1 == 0 && $count2 == 2){
                        $checkoutDate = $last_date;
                    }
                    
                    $checkinDate = $request->checkin_date;
                    $checkCheckoutDate = PropertyBooking::where('property_id', $detail->id)->where('checkout_date', $request->checkin_date)->first();
                    // if($checkCheckoutDate){
                    //     $checkinDate = date('Y-m-d', strtotime($checkinDate.'+1 day'));
                    // }
                    
                    
                   
                    // $checkCheckinDate = PropertyBooking::where('property_id', $detail->id)->where('checkin_date', $request->checkout_date)->first();
                    // $checkCheckinDateNext  = PropertyBooking::where('property_id', $detail->id)->where('checkin_date', '>=', $request->checkin_date)->where('checkout_date', '<=', $request->checkin_date)->first();
                    // if($checkCheckinDate && !$checkCheckinDateNext){
                    //     $checkoutDate = date('Y-m-d', strtotime($request->checkout_date.'-1 day'));
                    // }
                    
                    
                    $count = DB::table("ru_property_availabilities")
                        ->where("ru_property_id", $detail->ru_property_id)
                        ->where(
                            "availability_date",
                            ">=",
                            $checkinDate
                        )
                        ->where(
                            "availability_date",
                            "<=",
                            $checkoutDate
                        )
                        ->where("is_available", "no")
                        ->count();

                  

                    $price = 0;

                    $minStayController = new MinStayController();
                    $minstay =  $minStayController->syncMinStay(date('Y-m-d', strtotime($request->checkin_date)), $detail->id);

                    if ($count == 0  && (integer)$date_difference_count >=(integer)$minstay) {
                        $price = $initial_price = 0;
 
                        $price = RuPropertyPrice::where('ru_property_id', $detail->ru_property_id)->whereBetween('price_date', [$request->checkin_date, $last_date])->sum('price');

                        if($price ==0){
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
                                $detail->ru_property_id .
                                "</PropertyID>
                                <DateFrom>" .
                                $checkin_date .
                                "</DateFrom>
                                <DateTo>" .
                                $last_date .
                                "</DateTo>
                            </Pull_ListPropertyPrices_RQ>";
                            $ruPropertyPriceResponse = MasterHelper::makeXmlRequest(
                                $xmlReqForPropertyPrice
                            );

                            if(isset( $ruPropertyPriceResponse["data"]["Prices"])){
                                $priceListDateWise = $ruPropertyPriceResponse["data"]["Prices"]["Season"];
                                if ($last_date == date("Y-m-d", strtotime($checkin_date))) {
                                    $price = $priceListDateWise["Price"];
                                }
                                else {
                                    foreach ($priceListDateWise as $key => $value) {
                                        $price = $price + $value["Price"];
                                    }
                                }   
                            }
                        }    
                            
                        if ($price > 0) {
                            $gst_amount = 0;
                            $gstPrecentage = 0;
                            $getAppliedGst = getAppliedGst($price);
                            if ($getAppliedGst) {
                                $precentageAmount =
                                    ($price * $getAppliedGst->gst_percentage) /
                                    100;

                                $gst_amount = $precentageAmount;

                                $gstPrecentage = $getAppliedGst->gst_percentage;
                            }

                            $per_night_price = $price / $date_difference_count;

                            if (setting()->website_markup) {
                                $per_night_price =
                                    $per_night_price +
                                    ($per_night_price *
                                        setting()->website_markup) /
                                        100;
                            }

                            $price = $per_night_price * $date_difference_count;

                            $detail->per_night_price = $per_night_price;

                            $detail->price = $price;

                            $detail->initial_price = $price;

                            $detail->gst_amount = $gst_amount;

                            $detail->gst_percentage = $gstPrecentage;

                            $extra_no_of_guest = 0;

                            $extra_guest_charge = 0;

                            if (
                                $no_of_guests > $detail->guests_included &&
                                $no_of_guests <=
                                    $detail->maximum_number_of_guests
                            ) {
                                if (
                                    $detail->maximum_number_of_guests ==
                                    $no_of_guests
                                ) {
                                    $extra_no_of_guest =
                                        $detail->maximum_number_of_guests -
                                        $detail->guests_included;
                                } else {
                                    $extra_no_of_guest =
                                        $detail->maximum_number_of_guests -
                                        $no_of_guests;
                                }

                                $extra_guest_charge =
                                    $extra_no_of_guest *
                                    $detail->extra_guest_charges;

                                if ($request->tax_inclusive == 1) {
                                    $getAppliedGeusetChargeGst = getAppliedGst(
                                        $extra_guest_charge
                                    );

                                    if ($getAppliedGst) {
                                        $precentageExtraGuestChargeAmount =
                                            ($extra_guest_charge *
                                                $getAppliedGst->gst_percentage) /
                                            100;

                                        $extra_guest_charge =
                                            $precentageExtraGuestChargeAmount +
                                            $extra_guest_charge;
                                    }
                                }
                            }

                            $detail->extra_no_of_guest = $extra_no_of_guest;

                            $detail->final_extra_guest_charge = $extra_guest_charge;

                            array_push($filtered_property_list, $detail);
                        }
                    }
                }
            }

            $gst_slab = TblGst::get();

            return response()->json(
                [
                    "status" => true,

                    "data" => [
                        "property_list" => $filtered_property_list,
                        "no_of_nights" => $date_difference_count,
                        "is_gst_allowed" => setting()->is_allow_gst,
                        "states" => MasterHelper::getStateList(),
                        "gst_slab" => $gst_slab,
                    ],

                    "message" => "Listed successfully.",
                ],
                200
            );
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => false,

                    "message" => "Internal Error",

                    "error" => $e->getMessage(),
                ],
                500
            );
        }
    }

    public function propertyAvailabilityDetail(Request $request){
        try {
            $no_of_guests = $request->no_adults;

            $id = $request->propertyId;

            $last_date = date(
                "Y-m-d",
                strtotime($request->checkout_date . "-1 days")
            );

            $checkin_date = $request->checkin_date;
            
            if ($last_date == $request->checkin_date) {
                $date_difference_count = 1;
                
            } else {
                $date_difference_count = MasterHelper::getDateDifference(
                    $request->checkin_date,
                    $request->checkout_date
                );
            }
            $location_id = $request->location_id;
            $propertyId = $request->propertyId;
            
            $checkout_date = $request->checkout_date;
            
            $checkAllreadyBooking = PropertyBooking::where('checkin_date', '>=', $request->checkin_date)->where('checkout_date', $request->checkout_date)->where('property_id', $request->propertyId)->count();
            
            if($checkAllreadyBooking > 0){
                $checkout_date = $last_date;
            }
            $checkout_date = $last_date;
            
            $query = TblHome::query();
            $query->when($location_id != "", function ($q) use ($location_id) {
                return $q->where("location_id", $location_id);
            });
            $query->when($id, function ($q) use ($id) {
                return $q->where("id", $id);
            });

            $query->when($no_of_guests != 0, function ($q) use ($no_of_guests) {
                return $q->where(
                    "maximum_number_of_guests",
                    ">=",
                    $no_of_guests
                );
            });

            $detail = $query
                ->with("additionalCharge")
                ->where("maximum_number_of_guests", ">=", $no_of_guests)
                ->whereNotNull("ru_property_id")
                ->first();

            $filtered_property_list = [];

            if (!empty($detail)) {
                
                $checkinDate = $request->checkin_date;
                $checkCheckoutDate = PropertyBooking::where('property_id', $detail->id)->where('checkout_date', $request->checkin_date)->first();
                if($checkCheckoutDate){
                    $checkinDate = date('Y-m-d', strtotime($checkinDate.'+1 day'));
                }
                
                $checkCheckinDate = PropertyBooking::where('property_id', $detail->id)->where('checkin_date', $request->checkout_date)->first();
                if($checkCheckinDate){
                    $checkout_date = date('Y-m-d', strtotime($request->checkout_date.'-1 day'));
                }
                
                
                $count = DB::table("ru_property_availabilities")
                    ->where("ru_property_id", $detail->ru_property_id)
                    ->where("availability_date", ">=", $checkinDate)
                    ->where("availability_date", "<=", $checkout_date)
                    ->where("is_available", "no")
                    ->count();

                $price = 0;
                if ($count == 0) {
                    $price = $initial_price = 0;
                    $price = RuPropertyPrice::where('ru_property_id', $detail->ru_property_id)->whereBetween('price_date', [$request->checkin_date, $last_date])->sum('price');
                    if($price ==0){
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
                            $detail->ru_property_id .
                            "</PropertyID>
                            <DateFrom>" .
                            $checkin_date .
                            "</DateFrom>
                            <DateTo>" .
                            $last_date .
                            "</DateTo>
                        </Pull_ListPropertyPrices_RQ>";
                        $ruPropertyPriceResponse = MasterHelper::makeXmlRequest(
                            $xmlReqForPropertyPrice
                        );
                        $priceListDateWise = $ruPropertyPriceResponse["data"]["Prices"]["Season"];
                        if ($last_date == date("Y-m-d", strtotime($checkin_date))) {
                            $price = $priceListDateWise["Price"];
                        }
                        else {
                            foreach ($priceListDateWise as $key => $value) {
                                $price = $price + $value["Price"];
                            }
                        }
                    }    
                    if ($price > 0) {
                        $gst_amount = 0;
                        $gstPrecentage = 0;
                        $getAppliedGst = getAppliedGst($price);
                        if ($getAppliedGst) {
                            $precentageAmount =
                                ($price * $getAppliedGst->gst_percentage) / 100;
                            $gst_amount = $precentageAmount;
                            $gstPrecentage = $getAppliedGst->gst_percentage;
                        }
                        $per_night_price = $price / $date_difference_count;
                        if (setting()->website_markup) {
                            $per_night_price =
                                $per_night_price +
                                ($per_night_price * setting()->website_markup) /
                                    100;
                        }
                        $price = $per_night_price * $date_difference_count;
                        $detail->per_night_price = $per_night_price;
                        $detail->price = $price;
                        $detail->initial_price = $price;
                        $detail->gst_amount = $gst_amount;
                        $detail->gst_percentage = $gstPrecentage;
                        $extra_no_of_guest = 0;
                        $extra_guest_charge = 0;
                        if (
                            $no_of_guests > $detail->guests_included &&
                            $no_of_guests <= $detail->maximum_number_of_guests
                        ) {
                            if (
                                $detail->maximum_number_of_guests ==
                                $no_of_guests
                            ) {
                                $extra_no_of_guest =
                                    $detail->maximum_number_of_guests -
                                    $detail->guests_included;
                            } else {
                                $extra_no_of_guest =
                                    $detail->maximum_number_of_guests -
                                    $no_of_guests;
                            }
                            $extra_guest_charge =
                                $extra_no_of_guest *
                                $detail->extra_guest_charges;

                            if ($request->tax_inclusive == 1) {
                                $getAppliedGeusetChargeGst = getAppliedGst(
                                    $extra_guest_charge
                                );
                                if ($getAppliedGst) {
                                    $precentageExtraGuestChargeAmount =
                                        ($extra_guest_charge *
                                            $getAppliedGst->gst_percentage) /
                                        100;

                                    $extra_guest_charge =
                                        $precentageExtraGuestChargeAmount +
                                        $extra_guest_charge;
                                }
                            }
                        }
                        $detail->extra_no_of_guest = $extra_no_of_guest;
                        $detail->final_extra_guest_charge = $extra_guest_charge;
                    }
                }
            }
            $gst_slab = TblGst::get();
            return response()->json(
                [
                    "status" => true,

                    "data" => [
                        "propertyDetail" => $detail,
                        "no_of_nights" => $date_difference_count,
                        "is_gst_allowed" => setting()->is_allow_gst,
                        "gst_slab" => $gst_slab,
                    ],

                    "message" => "Listed successfully.",
                ],
                200
            );
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => false,

                    "message" => "Internal Error",

                    "error" => $e->getMessage(),
                ],
                500
            );
        }
    }

    public function propertyListById(Request $request)
    {
        try {
            $location_id = $request->location_id;

            $query = TblHome::query();

            $query->when($location_id != "", function ($q) use ($location_id) {
                return $q->where("location_id", $location_id);
            });

            $list = $query
                ->with("additionalCharge")
                ->whereNotNull("ru_property_id")
                ->get();

            $filtered_property_list = [];

            if (!empty($list)) {
                foreach ($list as $detail) {
                    $price = 0.0;
                    $per_night_price = 0.0;
                    $detail->price = $price;
                    $detail->per_night_price = $per_night_price;
                    $detail->minStay = 2;
                    array_push($filtered_property_list, $detail);
                }
            }

            return response()->json(
                [
                    "status" => true,

                    "data" => [
                        "property_list" => $filtered_property_list,
                        "no_of_nights" => 0,
                    ],

                    "message" => "Listed successfully.",
                ],
                200
            );
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => false,

                    "message" => "Internal Error",

                    "error" => $e->getMessage(),
                ],
                500
            );
        }
    }
    
    
    
    
    
    //GET TOKEN
    public function getAccessToken(){
      //  $accessToken = $this->getAccessToken(); 
        
        $clientId ="1000.M1FKGRQ1K9WCOJRBIUFPT6G8QH82SK";
        $clientSecret ="90db4ec51dfe6e3aea213945b2348daeeeea5fe10c";
        $refreshToken ="1000.28b06b3a46d36e14b0e571266400bf9a.d571f5d18f04a5e886101d6bf78abfb7";
        $redirectUri ="http://www.zoho.com/books";
        $ZOHO_ORG_ID="60028361863";
            
       // dd($clientId, $clientSecret, $refreshToken, $redirectUri);
        $curl = curl_init();
      
        $url = 'https://accounts.zoho.in/oauth/v2/token';
        $postData = [
            'refresh_token' => $refreshToken,
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri' => $redirectUri,
            'grant_type' => 'refresh_token',
        ];

       
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => http_build_query($postData),
        ]);

        $response = curl_exec($curl);

        if (curl_errno($curl)) {
            Log::error('cURL error: ' . curl_error($curl));
        }

        curl_close($curl);

     
        if ($response === false) {
            Log::error('Error during cURL request: cURL execution failed.');
            return null; 
        }

        $data = json_decode($response, true);

        Log::info('Zoho OAuth Response: ', $data);

        if (isset($data['access_token'])) {
            return $data['access_token']; 
        } else {
         
            Log::error('Error fetching access token: ' . json_encode($data));
            return null; 
        }
    }

    public function savePropertyBooking(Request $request){
        $validator = Validator::make($request->all(), [
            "checkInDate" => "required",
            "checkOutDate" => "required",
            "email_address" => "required",
            "first_name" => "required",
            "last_name" => "required",
            "mobile_number" => "required",
            "propertyId" => "required",
            "locationId" => "required",
        ]);

        if ($validator->fails()) {
            return response()->json(
                [
                    "status" => false,
                    "message" => $validator->messages()->first(),
                ],
                500
            );
        }

        try {
            $isBooking = verifyBooking($request->propertyId, $request->checkInDate, $request->checkOutDate);
            if($isBooking == false){
                return response()->json(
                    [
                        "status" => false,
                        "message" => 'Booking failed due to some reason!',
                    ],
                    500
                );
            }
            $propertyBooking = new PropertyBooking();
            $propertyBooking->location_id = $request->locationId;
            $propertyBooking->property_id = $request->propertyId;
            $propertyBooking->total_amount = round($request->netAmount);
            $propertyBooking->discount_amount = round(
                $request->discount_amount
            );
            $propertyBooking->payable_amount = round(
                $request->netPayableAmount
            );
            $propertyBooking->additional_charges = $request->additional_charges
                ? json_encode($request->additional_charges)
                : null;
            $propertyBooking->tax_amount = $request->taxAmount;
            $propertyBooking->booking_id = rand(10000000, 99999999);
            $propertyBooking->booking_status = "pending";
            $propertyBooking->booking_created_by = "admin";
            $propertyBooking->type = $request->type;
            $propertyBooking->no_of_children = $request->no_children
                ? $request->no_children
                : 0;
            $propertyBooking->no_of_adult = $request->no_adult
                ? $request->no_adult
                : 1;
            $propertyBooking->customer_detail = json_encode([
                "first_name" => $request->first_name,
                "last_name" => $request->last_name,
                "email" => $request->email_address,
                "mobile_number" => $request->mobile_number,
            ]);
            $propertyBooking->checkin_date = $request->checkInDate;
            $propertyBooking->checkout_date = $request->checkOutDate;
            $propertyBooking->is_blocking_hour = $request->dont_block;
            $propertyBooking->per_night_price = $request->per_night_price;
            $propertyBooking->no_of_nights = $request->noOfNights;
            $propertyBooking->tax = $request->tax;
            $propertyBooking->additional_charges_detail = $request->additional_charges
                ? json_encode($request->additional_charges)
                : null;
            $propertyBooking->additional_charges_discount =$request->add_ons_discount_amount;
            $propertyBooking->tot_additional_charge =$request->tot_additional_charge_amount;
            $propertyBooking->base_price = $request->base_price;
            $propertyBooking->extra_guest_charge =$request->extra_guest_charge == 0? null: $request->extra_guest_charge;
            $propertyBooking->taxable_amount = $request->totalTaxableAmount;
            $propertyBooking->booking_notes = $request->booking_note;
            $propertyBooking->channel = "Offline";
            $propertyBooking->add_ip = $request->ip();
            if($request->has('no_pet')){
                $propertyBooking->no_of_pet = $request->no_pet;
            }
            if($request->has('perPetCharge')){
                $propertyBooking->pet_charge = $request->perPetCharge;
            }
            $propertyBooking->save();
            
            $property = $propertyBooking->load("property")->property;
            saveGuestId($request->first_name.' '.$request->last_name, $request->email_address, $request->mobile_number);
            return response()->json(
                [
                    "status" => true,
                    "data" => "",
                    "message" => "Booking Created Successfully.",
                ],
                200
            );
        } catch (Exception $e) {
            return response()->json(
                [
                    "status" => false,

                    "message" => $e->getMessage(),
                ],
                500
            );
        }
    }

    public function propertyBookingList(
        Request $request,
        $role = null,
        $userId = null
    ) {
        try {
            $query = PropertyBooking::query()

                ->when(isset($request->property_id), function ($query) use (
                    $request
                ) {
                    return $query->where("property_id", $request->property_id);
                })

                ->when(isset($role) && $role == "Owner", function ($query) use (
                    $userId
                ) {
                    return $query->where("tbl_homes.user_id", $userId);
                })

                ->when(isset($request->booking_id), function ($query) use (
                    $request
                ) {
                    return $query->where("booking_id", $request->booking_id);
                })

                ->when(isset($request->channel), function ($query) use (
                    $request
                ) {
                    return $query->where("channel", $request->channel);
                })

                ->when(isset($request->payment_status), function ($query) use (
                    $request
                ) {
                    return $query->where(
                        "payment_status",
                        $request->payment_status
                    );
                })

                ->when(isset($request->booking_status), function ($query) use (
                    $request
                ) {
                    return $query->where(
                        "property_booking_status",
                        $request->booking_status
                    );
                })

                ->when(
                    isset($request->checkin_date) &&
                        isset($request->checkout_date),
                    function ($query) use ($request) {
                        return $query
                            ->where(
                                "checkin_date",
                                ">=",
                                $request->checkin_date
                            )
                            ->where(
                                "checkout_date",
                                "<=",
                                $request->checkout_date
                            );
                    }
                )

                ->leftJoin(
                    "tbl_homes",
                    "tbl_homes.id",
                    "=",
                    "property_bookings.property_id"
                )
                ->with("paymentRequests")
                ->where("payable_amount", ">", 0)
                ->orderBy("id", "desc")
                ->select([
                    "tbl_homes.home_name",
                    "tbl_homes.internal_id",
                    "tbl_homes.ru_property_id",
                    "tbl_homes.home_type",
                    "tbl_homes.state",
                    "tbl_homes.location",
                    "property_bookings.*",
                ]);
                
                 $perPage = $request->has('take') ? $request->get('take') : 50;
        $list = $query->paginate($perPage); // Now pagination will work

            $proeprtyQuery = TblHome::query()

                ->when(isset($role) && $role == "Owner", function (
                    $proeprtyQuery
                ) use ($userId) {
                    return $proeprtyQuery->where("user_id", $userId);
                })
                ->with("additionalCharge")
                ->whereNotNull("ru_property_id")
                ->get();

            return response()->json(
                [
                    "status" => true,

                    "data" => $list,

                    "proeprtyList" => $proeprtyQuery,

                    "message" => "Booking Listed Successfully.",
                ],
                200
            );
        } catch (Exception $e) {
            return response()->json(
                [
                    "status" => false,

                    "message" => $e->getMessage(),
                ],
                500
            );
        }
    }

    public function getPropertyBookingDetail($id)
    {
        try {
            $bookingDetail = PropertyBooking::leftJoin(
                "tbl_location",
                "tbl_location.id",
                "=",
                "property_bookings.location_id"
            )
                ->leftJoin(
                    "tbl_homes",
                    "tbl_homes.id",
                    "=",
                    "property_bookings.property_id"
                )
                ->with("bookingGuests")
                ->where("property_bookings.id", $id)
                ->first();

            $bookingDetail->bookingGuestsIds = BookingGuestId::where(
                "property_booking_id",
                $id
            )->get();

            $paidAmount = PropertyBookingPaymentRequest::where(
                "property_booking_id",
                $id
            )->sum("amount");

            $availableAmount = 0.0;

            if ($paidAmount < $bookingDetail->payable_amount) {
                $availableAmount = $bookingDetail->payable_amount - $paidAmount;
            }

            return response()->json(
                [
                    "status" => true,

                    "data" => $bookingDetail,

                    "availableAmount" => $availableAmount,

                    "id_path" => "/storage/guest_idproof/",

                    "message" => "Booking Listed Successfully.",
                ],
                200
            );
        } catch (Exception $e) {
            return response()->json(
                [
                    "status" => false,

                    "message" => $e->getMessage(),
                ],
                500
            );
        }
    }

    public function saveBookingPaymentRequest(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required',
            'amount' => 'required',
            'property_booking_id' => 'required',
            'payment_mode' => 'required'
        ]);
        if($validator->fails()){
            return response()->json([
                'status' => false,
                'message' => $validator->messages()->first()
            ], 500);
        }
        try{
            $propertyBookingDetail = PropertyBooking::where('id', $request->property_booking_id)->first();
            $lastEntery = PropertyBookingPaymentRequest::orderBy('id', 'desc')->first();
            if($lastEntery){
                $count = $lastEntery->id;
            }
            else{
                $count = 1;
            }
            if($request->booking_request_id ==''){
                $detail = new PropertyBookingPaymentRequest();
                $detail->booking_request_id = rand(10000000, 99999999);
                $detail->property_booking_id = $request->property_booking_id;
                $detail->name = $request->name;
                $detail->email = $request->email;
                $detail->amount = $request->amount;
                $detail->mobile_no = $request->mobile_no;
                $detail->payment_mode = $request->payment_mode;
                $detail->booking_request_status = 'Pending';
                $detail->save();

                saveGuestId($detail->name, $detail->email, $detail->mobile_no);
                
                $amount = $detail->amount;
                if($request->payment_mode == 'Cash' || $request->payment_mode == 'NEFT'){
                    $bookingPaidAmount = $propertyBookingDetail->paid_amount + $amount;
                    //PropertyBooking::where('id', $request->property_booking_id)->update(['paid_amount'=>$bookingPaidAmount]);
                }
                $paymentRequestDetail = PropertyBookingPaymentRequest::where('id', $detail->id)->first();
                $payload = array('booking_id'=>$paymentRequestDetail->property_booking_id, 'booking_payment_request_id'=>$paymentRequestDetail->id, 'amount'=>$paymentRequestDetail->amount, 'name'=>$paymentRequestDetail->name, 'email'=>$paymentRequestDetail->email, 'contact_no'=>$paymentRequestDetail->mobile_no);
                RazorpayService::createPaymentLink($payload);
            }
            else{
                $amount = $request->amount;
                $detail = $paymentRequestDetail = PropertyBookingPaymentRequest::where('booking_request_id', $request->booking_request_id)->first();
                $paidAmount  = $propertyBookingDetail->paid_amount + $amount - $paymentRequestDetail->amount;
                PropertyBooking::where('id', $request->property_booking_id)->update(['paid_amount'=>$paidAmount]);
                PropertyBookingPaymentRequest::where('booking_request_id', $request->booking_request_id)->update(['amount'=>$amount, 'payment_mode'=>$request->payment_mode]);
            }
            $propertyBookingDetail = PropertyBooking::where('id', $request->property_booking_id)->first();
            $totalRequestedAmount = PropertyBookingPaymentRequest::where('property_booking_id', $request->property_booking_id)->sum('amount');
            return response()->json([
                'status' => true,
                'data' => $detail,
                'propertyBookingDetail'=>$propertyBookingDetail,
                'totalRequestedAmount' =>$totalRequestedAmount,
                'message' => 'Payment Requested Successfully.'
            ], 200);
        }
        catch(Exception $e){
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updatePaymentRequest(Request $request){
        $validator = Validator::make($request->all(), [
            'note' => 'required',
            'id' => 'required'
        ]);
        if($validator->fails()){
            return response()->json([
                'status' => false,
                'message' => $validator->messages()->first()
            ], 500);
        }
        try{
            $paymentStatus = PropertyBookingPaymentRequest::where('id', $request->id)->first();
            $detail =  PropertyBookingPaymentRequest::findOrFail($request->id);
            $detail->note = $request->note;
            $detail->booking_request_status = $request->booking_request_status;
            $detail->save();

            if($paymentStatus->booking_request_status !='Payment Received'){
                $booking = PropertyBooking::findOrFail($detail->property_booking_id);
                $paidAmount = $booking->paid_amount + $detail->amount;
                $booking->paid_amount = $paidAmount;
                if($booking->paid_amount + $detail->amount >= $booking->payable_amount){
                    $booking->payment_status = 'Paid';
                }
                $booking->property_booking_status = 'Confirmed';
                $booking->save();
                $bookingDetail = $booking->load(['home', 'property']);
                $guestDetail = json_decode($bookingDetail->customer_detail);
                $ruResponse = MasterHelper::makeXmlRequest(reservationXmlRequest($bookingDetail));
                
                if(isset($ruResponse['data']['ReservationID'])  && $ruResponse['data']['ReservationID'] !="0"){
                    PropertyBooking::where('id', $booking->id)->update(['ru_booking_id'=>$ruResponse['data']['ReservationID'], 'booking_id'=>$ruResponse['data']['ReservationID']]);
                }
                
                if($ruResponse['data']['Status']=='Success'){
                    $booking = PropertyBooking::findOrFail($detail->property_booking_id); 
                    $booking->booking_id = $ruResponse['data']['ReservationID'];
                    $booking->save();
                }
                
                
                Mail::to($detail->email)->send(new BookingConfirmationEmail(array('mailData'=>$bookingDetail, 'type'=>'customer')));
                $customerDetails = json_decode($bookingDetail->customer_detail, true);
                
                Mail::to('reservations@nooknco.com')->send(new BookingConfirmationEmail(array('mailData'=>$bookingDetail, 'type'=>'customer')));
                $customerDetails = json_decode($bookingDetail->customer_detail, true);
                
                if($customerDetails['email'] !=$detail->email){
                    Mail::to($customerDetails['email'])->send(new BookingConfirmationEmail(array('mailData'=>$bookingDetail, 'type'=>'customer')));
                }
                
            }
            return response()->json([
                'status' => true,
                'data' => '',
                'message' => 'Data Updated Successfully.'
            ], 200);
        }
        catch(Exception $e){
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updatePaymentRequestStatus(Request $request){
        $validator = Validator::make($request->all(), [
            "booking_request_status" => "required",

            "id" => "required",
        ]);

        if ($validator->fails()) {
            return response()->json(
                [
                    "status" => false,

                    "message" => $validator->messages()->first(),
                ],
                500
            );
        }

        try {
            $detail = PropertyBookingPaymentRequest::findOrFail($request->id);

            $detail->booking_request_status = $request->booking_request_status;

            $detail->save();

            return response()->json(
                [
                    "status" => true,

                    "data" => "",

                    "message" => "Status Changed Successfully.",
                ],
                200
            );
        } catch (Exception $e) {
            return response()->json(
                [
                    "status" => false,

                    "message" => $e->getMessage(),
                ],
                500
            );
        }
    }

    // public function getPropertyBookingUnavailableDates(Request $request)
    // {
    //     try {
    //         $id = $request->id;

    //         $detail = TblHome::where("id", $id)
    //             ->whereNotNull("ru_property_id")
    //             ->first();
                
                
                

    //         $propertyUnavailableDates = DB::table("ru_property_availabilities")
    //             ->where("ru_property_id", $detail->ru_property_id)
    //             ->where("is_available", "no")
    //             ->get()
    //             ->pluck("availability_date")
    //             ->toArray();

    //         return response()->json(
    //             [
    //                 "status" => true,

    //                 "propertyUnavailableDates" => $propertyUnavailableDates,

    //                 "message" => "Listed successfully.",
    //             ],
    //             200
    //         );
    //     } catch (\Exception $e) {
    //         return response()->json(
    //             [
    //                 "status" => false,

    //                 "message" => "Internal Error",

    //                 "error" => $e->getMessage(),
    //             ],
    //             500
    //         );
    //     }
    // }
    
    public function getPropertyBookingUnavailableDates(Request $request){
        try {
            $id = $request->id;
            $detail = TblHome::where('id', $id)->whereNotNull('ru_property_id')->first();
            $propertyUnavailableDates = DB::table('ru_property_availabilities')->where('ru_property_id', $detail->ru_property_id)->where('is_available', 'no')->get()->pluck('availability_date')->toArray();
            
            //dd($detail->id);
            $previouslyBookedCheckoutDates = PropertyBooking::where('property_id', $detail->id)
                ->where('checkout_date', '>', date('Y-m-d'))
                ->where('property_booking_status', '!=', 'Canceled')
                ->pluck('checkout_date')
                ->toArray();
                
                
          
            foreach ($previouslyBookedCheckoutDates as $checkoutDate) {
                $checkin = PropertyBooking::where('property_id', $detail->ru_property_id)->where('checkin_date', $checkoutDate)->where('property_booking_status', '!=', 'Canceled')
                    ->first();
                    
                if ($checkin) {
                    $previouslyBookedCheckoutDates = array_filter($previouslyBookedCheckoutDates, function ($date) use ($checkin) {
                        return $date !== $checkin->checkin_date;
                    });
                    // Reset indexes
                    $previouslyBookedCheckoutDates = array_values($previouslyBookedCheckoutDates);
                }
            }

            $propertyUnavailableDates = array_unique($propertyUnavailableDates);
            $previouslyBookedCheckoutDates = array_unique($previouslyBookedCheckoutDates);
            $updatedUnavailableDates = array_values(array_diff($propertyUnavailableDates, $previouslyBookedCheckoutDates));
            
        
            if($updatedUnavailableDates){
                $lastDate = Carbon::parse(max($updatedUnavailableDates));
                $startDate = $lastDate->copy()->addDay();
                $endDate = $lastDate->copy()->addYears(5);
                
                $futureDates = [];
                while ($startDate <= $endDate) {
                    $futureDates[] = $startDate->toDateString();
                    $startDate->addDay();
                }
                $updatedUnavailableDates = array_merge($updatedUnavailableDates, $futureDates);
                
                
                if($request->bookingId){
                    $detail = PropertyBooking::where('id', $request->bookingId)->first();
                    $startDate =  date('Y-m-d', strtotime($detail->checkin_date));
                    $endDate =  date('Y-m-d', strtotime($detail->checkout_date));
                    $startDate = Carbon::create($startDate); // YYYY, MM, DD
                    $endDate = Carbon::create($endDate); // YYYY, MM, DD
                    for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
                        $cDate = $date->toDateString();
                        if($cDate >= date('Y-m-d')){
                            $updatedUnavailableDates = array_diff($updatedUnavailableDates, [$cDate]);
                            $updatedUnavailableDates = array_values($updatedUnavailableDates);
                        }    
                    }
                }
            }
            
            
            $previouslyBookedCheckoutDates = PropertyBooking::where('property_id', $detail->id)->where('checkout_date', '>', date('Y-m-d'))->where('property_booking_status', '!=', 'Canceled')->
                get();
                
            foreach($previouslyBookedCheckoutDates as $c){
                $date1 = PropertyBooking::where('property_id', $detail->id)->where('checkin_date', date('Y-m-d', strtotime($c->checkin_date)))->where('property_booking_status', '!=', 'Canceled')->first();
                $date2 = PropertyBooking::where('property_id', $detail->id)->where('checkout_date', date('Y-m-d', strtotime($c->checkin_date)))->where('property_booking_status', '!=', 'Canceled')->first();
                if($date1 && $date2){
                    $updatedUnavailableDates[] = date('Y-m-d', strtotime($c->checkin_date));
                }
            }    
          
            return response()->json([
                'status' => true,
                'propertyUnavailableDates' => $updatedUnavailableDates,
                'bookingId'=>$request->bookingId,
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

    public function getPaymentRequestDetail($id)
    {
        try {
            $propertyBookingPaymentRequest = PropertyBookingPaymentRequest::where(
                "id",
                $id
            )->first();

            $bookingDetail = PropertyBooking::leftJoin(
                "tbl_location",
                "tbl_location.id",
                "=",
                "property_bookings.location_id"
            )
                ->leftJoin(
                    "tbl_homes",
                    "tbl_homes.id",
                    "=",
                    "property_bookings.property_id"
                )
                ->where(
                    "property_bookings.id",
                    $propertyBookingPaymentRequest->property_booking_id
                )
                ->first(["property_bookings.*", "tbl_homes.home_name"]);

            $paidAmount = PropertyBookingPaymentRequest::where(
                "property_booking_id",
                $propertyBookingPaymentRequest->property_booking_id
            )
                ->where("id", "!=", $id)
                ->sum("amount");

            $availableAmount = 0.0;

            if ($paidAmount < $bookingDetail->payable_amount) {
                $availableAmount = $bookingDetail->payable_amount - $paidAmount;
            }

            return response()->json(
                [
                    "status" => true,

                    "data" => $bookingDetail,

                    "availableAmount" => $availableAmount,

                    "propertyBookingPaymentRequest" => $propertyBookingPaymentRequest,

                    "message" => "Booking Listed Successfully.",
                ],
                200
            );
        } catch (Exception $e) {
            return response()->json(
                [
                    "status" => false,

                    "message" => $e->getMessage(),
                ],
                500
            );
        }
    }

    public function deleteBooking(Request $request, $id){
        try {
            $bookingDetail = PropertyBooking::with("property")
                ->where(["id" => $id])
                ->first();

            // unBlockPropertyAvailabilityInRu(
            //     $bookingDetail->property->ru_property_id,
            //     $bookingDetail->checkin_date,
            //     $bookingDetail->checkout_date
            // );
            
            if($bookingDetail->booking_id){
                $xmlRequest = "<Push_CancelReservation_RQ>
                        <Authentication>
                            <UserName>".config('ru.RU_USER_NAME')."</UserName>
                            <Password>".config('ru.RU_PASSWORD')."</Password>
                        </Authentication>
                        <ReservationID>".$bookingDetail->booking_id."</ReservationID>
                        <CancelTypeID>1</CancelTypeID>
                    </Push_CancelReservation_RQ>";
                $ruResponse = MasterHelper::makeXmlRequest($xmlRequest);
            }
            PropertyBooking::where(["id" => $id])->update(['deleted_ip'=>$request->ip()]);
            $delete = PropertyBooking::where(["id" => $id])->delete();
            $customerDetail = json_decode($bookingDetail->customer_detail);
            return response()->json(
                [
                    "status" => true,

                    "message" => "Successfully Deleted",
                ],
                200
            );
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => false,

                    "message" => "Internal Error",

                    "error" => $e->getMessage(),
                ],
                500
            );
        }
    }

    public function savePropertyBookingIds(Request $request)
    {
        try {
            foreach ($request->guest_list as $key => $guest) {
                if (isset($guest["id"])) {
                    $id = $guest["id"];
                } else {
                    $id = "";
                }

                $guestDetail = BookingGuestId::where(["id" => $id])->first();

                $detail = [];

                $detail["property_booking_id"] = $request->property_booking_id;

                $detail["name"] = $guest["name"];

                $detail["email"] = $guest["email"];

                $detail["mobile_no"] = $guest["mobile_no"];

                $detail["checkin_date"] = $request->checkin_date;

                $detail["checkout_date"] = $request->checkout_date;

                $detail["dob"] = $guest["dob"]
                    ? date("Y-m-d", strtotime($guest["dob"]))
                    : null;

                $detail["anniversary"] = $guest["anniversary"]
                    ? date("Y-m-d", strtotime($guest["anniversary"]))
                    : null;

                if ($guest["isFileUpload"]) {
                    $temp_file = $guest["id_proof_img"];

                    $path = "public/";

                    $oldpath = $path . "temp_images/" . $temp_file;

                    $storingPath = $path . "guest_idproof/" . $temp_file;

                    Storage::move($oldpath, $storingPath);

                    $detail["id_proof_img"] = $guest["id_proof_img"];
                }

                if (empty($guestDetail)) {
                    BookingGuestId::create($detail);
                } else {
                    BookingGuestId::where("id", $guestDetail->id)->update(
                        $detail
                    );
                }
            }

            return response()->json(
                [
                    "status" => true,

                    "message" => "Data saved successfully",
                ],
                200
            );
        } catch (\Exception $e) {
            return response()->json(
                [
                    "status" => false,

                    "message" => "Internal Error",

                    "error" => $e->getMessage(),
                ],
                500
            );
        }
    }

    public function bookingExport(Request $request)
    {
        return Excel::download(
            new BookingExport($request->all()),
            "bookings.xlsx"
        );
    }

    public function getBookingEnquiry()
    {
        try {
            $list = BookingEnquiry::with(["location", "property"])
                ->orderBy("id", "desc")
                ->get();

            return response()->json(
                [
                    "status" => true,

                    "data" => $list,

                    "message" => "Booking Enquiry Listed Successfully.",
                ],
                200
            );
        } catch (Exception $e) {
            return response()->json(
                [
                    "status" => false,

                    "message" => $e->getMessage(),
                ],
                500
            );
        }
    }

    public function downloadInvoice($id)
    {
        set_time_limit(0);

        //return view('frontend.invoice');

        $pdf = Pdf::loadView("frontend.invoice");

        return $pdf->stream();
    }

    public function updateEmailStatus(Request $request)
    {
        try {
            $detail = BookingEnquiry::find($request->id);

            $detail->enquiry_status = $request->status;

            $detail->email_status = "Sent";

            $detail->save();

            $mailData = BookingEnquiry::with("property")->find($detail->id);

            if ($request->status == "Unavailable") {
                Mail::to($detail->email)->send(
                    new BookingEnquiryUnavailableEmail([
                        "mailData" => $mailData,
                        "type" => "customer",
                    ])
                );

                if (setting()->booking_manager_email) {
                    Mail::to(setting()->booking_manager_email)->send(
                        new BookingEnquiryUnavailableEmail([
                            "mailData" => $mailData,
                            "type" => "booking_manager",
                        ])
                    );
                }

                if ($mailData->property->user_id) {
                    Mail::to($mailData->property->owner->email)->send(
                        new BookingEnquiryUnavailableEmail([
                            "mailData" => $mailData,
                            "type" => "owner",
                        ])
                    );
                }
            }

            return response()->json(
                [
                    "status" => true,

                    "data" => "",

                    "message" => "Email sent Successfully.",
                ],
                200
            );
        } catch (Exception $e) {
            return response()->json(
                [
                    "status" => false,

                    "message" => $e->getMessage(),
                ],
                500
            );
        }
    }

    public function cancelBooking($id){
        try {
            $list = PropertyBooking::where("id", $id)->update([
                "property_booking_status" => "Canceled",
            ]);

         
            $bookingDetail = PropertyBooking::with(["property", "home"])
                ->where(["id" => $id])
                ->first();
                
            unBlockPropertyAvailabilityInNook(
                $bookingDetail->property->ru_property_id,
                $bookingDetail->checkin_date,
                $bookingDetail->checkout_date
            );    
                
            if($bookingDetail->booking_id){
                $xmlRequest = "<Push_CancelReservation_RQ>
                        <Authentication>
                            <UserName>".config('ru.RU_USER_NAME')."</UserName>
                            <Password>".config('ru.RU_PASSWORD')."</Password>
                        </Authentication>
                        <ReservationID>".$bookingDetail->booking_id."</ReservationID>
                        <CancelTypeID>1</CancelTypeID>
                    </Push_CancelReservation_RQ>";
                $ruResponse = MasterHelper::makeXmlRequest($xmlRequest);
            }
            
            $customerDetail = json_decode($bookingDetail->customer_detail);
            Mail::to($customerDetail->email)->send(new BookingCancellationEmail(array('mailData'=>$bookingDetail, 'type'=>'customer')));

            return response()->json(
                [
                    "status" => true,
                    "data" => $list,
                    "message" => "Booking Canceled Successfully.",
                ],
                200
            );
        } catch (Exception $e) {
            return response()->json(
                [
                    "status" => false,

                    "message" => $e->getMessage(),
                ],
                500
            );
        }
    }


    public function getMinStay(Request $request){
        try{
            if(isset($request->checkin_date)){
                $date = $request->checkin_date;
            }
            else{
                $date = $request->minstay_date;
            }
            $minStayController = new MinStayController();
            $minStay =  $minStayController->syncMinStay($date, $request->home_id);
            return response()->json([
                'status' => true,
                'minStay' =>$minStay,
                'message'=> "Listed Successfully"
            ],200);
        }
        catch(\Exception $e){
            return response()->json([
                'status' => false,
                'message'=> "Internal Error",
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
