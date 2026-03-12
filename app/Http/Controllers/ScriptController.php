<?php
namespace App\Http\Controllers;
// use Illuminate\Http\Request;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use App\Models\TblHome;
use App\Models\RuPropertyAvailability;
use App\Models\RuPropertyPrice;
use App\Models\BookingGuestId;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BookingExport;
use App\helper\MasterHelper;
use App\Models\PropertyBooking;
use App\Models\PropertyBookingPaymentRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\TblCompany;
use App\Mail\PaymentRequestConfirmationEmail;
use App\Mail\BookingConfirmationEmail;
use App\Mail\BookingPaymentRequestEmail;
use App\Mail\BookingPropertyHoldEmail;
use App\Mail\BookingCancellationEmail;
use App\Models\BookingQuotation;
use App\Mail\BookingEnquiryEmail;
use App\Models\BookingEnquiry;
use App\Models\RuMinStay;
use App\Mail\BookingQuotationEmail;
use App\Services\RazorpayService;
use App\Services\SendPaymentLinkService;
use Carbon\Carbon;
use Mail;
use DB;
use Storage;


class ScriptController extends Controller{


    public function ru(){
        $xml = "<Push_PutAvbUnits_RQ>
                <Authentication>
                    <UserName></UserName>
                    <Password></Password>
                </Authentication>
                <MuCalendar PropertyID=''>
                    <Date From='2024-06-25' To='2024-06-28'>
                    <U>0</U>
                    <C>3</C>
                    </Date>
                </MuCalendar>
            </Push_PutAvbUnits_RQ>";
        $ruPropertyPriceResponse = MasterHelper::makeXmlRequest($xml);
    }





    public function ruAvaliability(){
        set_time_limit(0);
        try {
            $i = 180;
            $date_from = date('Y-m-d');
            $date_to = date('Y-m-d', strtotime($date_from . ' +'.$i.' day'));
            $list = TblHome::whereNotNull('ru_property_id')->get();
            if(!empty($list)){
                $price_date=date('Y-m-d', strtotime(date('Y-m-d'). '-1 days'));
                foreach($list as $detail){
                    foreach($list as $detail){
                        $xmlReqForPropertyPrice = "<Pull_ListPropertyAvailabilityCalendar_RQ>
                                <Authentication>
                                    <UserName>".config('ru.RU_USER_NAME')."</UserName>
                                    <Password>".config('ru.RU_PASSWORD')."</Password>
                                </Authentication>
                                <PropertyID>".$detail['ru_property_id']."</PropertyID>
                                <DateFrom>".$date_from."</DateFrom>
                                <DateTo>".$date_to."</DateTo>
                            </Pull_ListPropertyAvailabilityCalendar_RQ>";
                        $ruPropertyPriceResponse = MasterHelper::makeXmlRequest($xmlReqForPropertyPrice);
                        
                        if(isset($ruPropertyPriceResponse['data']['PropertyCalendar']['CalDay'])){
                            $availabilityArray = array();
                            foreach($ruPropertyPriceResponse['data']['PropertyCalendar']['CalDay'] as $calendra){
                                $isAvailable =  'yes';
                                if($calendra['IsBlocked']=='true'){
                                    $isAvailable = 'no';
                                }
                                $detailA = array();
                                $detailA['is_available'] = $isAvailable;
                                $detailA['availability_date'] = $calendra['@attributes']['Date'];
                                $detailA['ru_property_id'] = $detail['ru_property_id'];
                                array_push($availabilityArray, $detailA);
                            }
                            DB::table('ru_property_availabilities')->where(['ru_property_id'=>$detail['ru_property_id']])->delete();
                            DB::table('ru_property_availabilities')->insert($availabilityArray);
                        }
                    }
                }
            }
            echo 'Done';
        }
        catch (\Exception $e) {
            dd($e->getMessage());
        }
    }



    public function bookingExport() {
        return Excel::download(new BookingExport('1'), 'bookings.xlsx');
    }





    public function pdf() {
        $propertyBooking = PropertyBooking::with('property')->where('id', '282')->first();
        Mail::to('puneet@iws.in')->send(new BookingCancellationEmail(array('mailData'=>$propertyBooking, 'type'=>'customer')));
        die();
    }



    public function ruMenualBooking($hash = NULL){
        try {
            $dateFrom = date("Y-m-d H:i:s", strtotime("-390 minutes"));
            $dateTo = date("Y-m-d H:i:s");
        
            // $dateFrom = '2024-06-23 00:00:00';
            // $dateTo = '2024-06-25 00:00:00';
            
            $xmlReq = "<Pull_ListReservations_RQ>
                        <Authentication>
                            <UserName>".config('ru.RU_USER_NAME')."</UserName>
                            <Password>".config('ru.RU_PASSWORD')."</Password>
                        </Authentication>
                        <DateFrom>".$dateFrom."</DateFrom>
                        <DateTo>".$dateTo."</DateTo>
                        <LocationID>0</LocationID>
                    </Pull_ListReservations_RQ>";
            $response = MasterHelper::makeXmlRequest($xmlReq);
            
            if(isset($response['data']['Reservations']['Reservation'])){
                Storage::disk('local')->put('booking_cron'.date('Y-m-d').'_'.time().'.txt', json_encode($response, true));
            }
            else{
                Storage::disk('local')->put('booking_cron_with_empty_'.date('Y-m-d').'_'.time().'.txt', json_encode($response, true));
            }
            if(isset($response['data']['Reservations']['Reservation'])){
                if(isset($response['data']['Reservations']['Reservation'][0])){
                    foreach($response['data']['Reservations']['Reservation'] as $key=>$reservation){
                        if(isset($reservation['ReservationID'])){
                            if($reservation['StatusID'] =='1' || $reservation['StatusID'] =='3'){
                             
                                $propertyBooking = array();
                                if($reservation['Creator']=='gagan@tisyastays.com'){
                                    $stayInfo =  $reservation['StayInfos']['StayInfo'];
                                    $customerInfo =  $reservation['CustomerInfo'];
    
                                    $home  = TblHome::where('ru_property_id', $stayInfo['PropertyID'])->first();
                                    $date_difference_count = MasterHelper::getDateDifference($stayInfo['DateFrom'], $stayInfo['DateTo']);
    
                                    $propertyBooking = array();
                                    $propertyBooking['location_id'] = $home->location_id;
                                    $propertyBooking['property_id'] = $home->id;
                                    $propertyBooking['total_amount'] = $stayInfo['Costs']['ClientPrice'];
                                    $propertyBooking['payable_amount'] = $stayInfo['Costs']['ClientPrice'];
                                    $propertyBooking['booking_id'] = $reservation['ReservationID'];
                                    $propertyBooking['booking_status'] = 'paid';
                                    $propertyBooking['booking_created_by'] = 'ru';
                                    $propertyBooking['booking_from'] = 'ru';
                                    $propertyBooking['ru_booking_status'] = 'Confirmed';
                                    $propertyBooking['type'] = 'Location';
                                    $propertyBooking['channel'] = 'RU';
                                    $propertyBooking['no_of_adult'] = $stayInfo['NumberOfGuests'];
                                    $propertyBooking['customer_detail'] = json_encode(array('first_name'=>$customerInfo['Name'], 'last_name'=>$customerInfo['SurName'], 'email'=>$customerInfo['Email'] , 'mobile_number'=>$customerInfo['MessagingContactId']));
                                    $propertyBooking['checkin_date'] = date('Y-m-d', strtotime($stayInfo['DateFrom']));
                                    $propertyBooking['checkout_date'] = date('Y-m-d', strtotime($stayInfo['DateTo']));
                                }

                                else if($reservation['Creator']=='agoda@rentalsunited.com'){
                                    $stayInfo =  $reservation['StayInfos']['StayInfo'];
                                    $customerInfo =  $reservation['CustomerInfo'];
    
                                    $home  = TblHome::where('ru_property_id', $stayInfo['PropertyID'])->first();
                                    $date_difference_count = MasterHelper::getDateDifference($stayInfo['DateFrom'], $stayInfo['DateTo']);
    
                                    $propertyBooking = array();
                                    $propertyBooking['location_id'] = $home->location_id;
                                    $propertyBooking['property_id'] = $home->id;
                                    $propertyBooking['total_amount'] = $stayInfo['Costs']['ClientPrice'];
                                    $propertyBooking['payable_amount'] = $stayInfo['Costs']['ClientPrice'];
                                    $propertyBooking['booking_id'] = $reservation['ReservationID'];
                                    $propertyBooking['booking_status'] = 'paid';
                                    $propertyBooking['booking_created_by'] = 'ru';
                                    $propertyBooking['booking_from'] = 'ru';
                                    $propertyBooking['ru_booking_status'] = 'Confirmed';
                                    $propertyBooking['type'] = 'Location';
                                    $propertyBooking['channel'] = 'Agoda';
                                    $propertyBooking['no_of_adult'] = $stayInfo['NumberOfGuests'];
                                    $propertyBooking['customer_detail'] = json_encode(array('first_name'=>$customerInfo['Name'], 'last_name'=>$customerInfo['SurName'], 'email'=>$customerInfo['Email'] , 'mobile_number'=>$customerInfo['MessagingContactId']));
                                    $propertyBooking['checkin_date'] = date('Y-m-d', strtotime($stayInfo['DateFrom']));
                                    $propertyBooking['checkout_date'] = date('Y-m-d', strtotime($stayInfo['DateTo']));
                                }
                                
                                else if($reservation['Creator']=='bookingcom@rentalsunited.com'){
                                    $stayInfo =  $reservation['StayInfos']['StayInfo'];
                                    $customerInfo =  $reservation['CustomerInfo'];
    
                                    $home  = TblHome::where('ru_property_id', $stayInfo['PropertyID'])->first();
                                    $date_difference_count = MasterHelper::getDateDifference($stayInfo['DateFrom'], $stayInfo['DateTo']);
    
                                    $propertyBooking = array();
                                    $propertyBooking['location_id'] = $home->location_id;
                                    $propertyBooking['property_id'] = $home->id;
                                    $propertyBooking['total_amount'] = $stayInfo['Costs']['ClientPrice'];
                                    $propertyBooking['payable_amount'] = $stayInfo['Costs']['ClientPrice'];
                                    $propertyBooking['booking_id'] = $reservation['ReservationID'];
                                    $propertyBooking['booking_status'] = 'paid';
                                    $propertyBooking['booking_created_by'] = 'ru';
                                    $propertyBooking['booking_from'] = 'ru';
                                    $propertyBooking['ru_booking_status'] = 'Confirmed';
                                    $propertyBooking['type'] = 'Location';
                                    $propertyBooking['channel'] = 'Booking.com';
                                    $propertyBooking['no_of_adult'] = $stayInfo['NumberOfGuests'];
                                    $propertyBooking['customer_detail'] = json_encode(array('first_name'=>$customerInfo['Name'], 'last_name'=>$customerInfo['SurName'], 'email'=>$customerInfo['Email'] , 'mobile_number'=>$customerInfo['Phone']));
                                    $propertyBooking['checkin_date'] = date('Y-m-d', strtotime($stayInfo['DateFrom']));
                                    $propertyBooking['checkout_date'] = date('Y-m-d', strtotime($stayInfo['DateTo']));
                                    
                                
                                }
                                else if($reservation['Creator']=='airbnb@rentalsunited.com'){
                                    if(isset($reservation['StayInfos'])){
                                        $stayInfo =  $reservation['StayInfos']['StayInfo'];
                                        $customerInfo =  $reservation['CustomerInfo'];
    
                                        $home  = TblHome::where('ru_property_id', $stayInfo['PropertyID'])->first();
                                        $date_difference_count = MasterHelper::getDateDifference($stayInfo['DateFrom'], $stayInfo['DateTo']);
    
                                        $propertyBooking = array();
                                        $propertyBooking['location_id'] = $home->location_id;
                                        $propertyBooking['property_id'] = $home->id;
                                        $propertyBooking['total_amount'] = $stayInfo['Costs']['ClientPrice'];
                                        $propertyBooking['payable_amount'] = $stayInfo['Costs']['ClientPrice'];
                                        $propertyBooking['booking_id'] = $reservation['ReservationID'];
                                        $propertyBooking['booking_status'] = 'paid';
                                        $propertyBooking['booking_created_by'] = 'ru';
                                        $propertyBooking['booking_from'] = 'ru';
                                        $propertyBooking['ru_booking_status'] = 'Confirmed';
                                        $propertyBooking['type'] = 'Location';
                                        $propertyBooking['channel'] = 'Airbnb';
                                        $propertyBooking['no_of_adult'] = $stayInfo['NumberOfGuests'];
                                        $propertyBooking['customer_detail'] = json_encode(array('first_name'=>$customerInfo['Name'], 'last_name'=>$customerInfo['SurName'], 'email'=>$customerInfo['Email'] , 'mobile_number'=>$customerInfo['Phone']));
                                        $propertyBooking['checkin_date'] = date('Y-m-d', strtotime($stayInfo['DateFrom']));
                                        $propertyBooking['checkout_date'] = date('Y-m-d', strtotime($stayInfo['DateTo']));
                                    }
                                    else{
                                        $customerInfo =  $reservation['CustomerInfo'];
                                        $home  = TblHome::where('ru_property_id', $reservation['PropertyID'])->first();
                                        $date_difference_count = MasterHelper::getDateDifference($reservation['DateFrom'], $reservation['DateTo']);
                                        $propertyBooking['location_id'] = $home->location_id;
                                        $propertyBooking['property_id'] = $home->id;
                                        $propertyBooking['total_amount'] = $reservation['Price'];
                                        $propertyBooking['payable_amount'] = $reservation['Price'];
                                        $propertyBooking['booking_id'] = $reservation['ReservationID'];
                                        $propertyBooking['booking_status'] = 'paid';
                                        $propertyBooking['booking_created_by'] = 'ru';
                                        $propertyBooking['booking_from'] = 'ru';
                                        $propertyBooking['ru_booking_status'] = 'Confirmed';
                                        $propertyBooking['type'] = 'Location';
                                        $propertyBooking['channel'] = 'Airbnb';
                                        $propertyBooking['no_of_adult'] = $reservation['NumberOfGuests'];
                                        $propertyBooking['customer_detail'] = json_encode(array('first_name'=>$customerInfo['Name'], 'last_name'=>($customerInfo['SurName']=='not provided'?'':$customerInfo['SurName']), 'email'=>$customerInfo['Email'] , 'mobile_number'=>(isset($customerInfo['MobilePhone'][0]))?$customerInfo['MobilePhone'][0]:'N/A'));
                                        $propertyBooking['checkin_date'] = date('Y-m-d', strtotime($reservation['DateFrom']));
                                        $propertyBooking['checkout_date'] = date('Y-m-d', strtotime($reservation['DateTo']));
                                    }
                                }
                                else if($reservation['Creator']=='makemytrip@rentalunited.com'){
                                    $stayInfo =  $reservation['StayInfos']['StayInfo'];
                                    $customerInfo =  $reservation['CustomerInfo'];
                                    $home  = TblHome::where('ru_property_id', $stayInfo['PropertyID'])->first();
    
                                    $date_difference_count = MasterHelper::getDateDifference($stayInfo['DateFrom'], $stayInfo['DateTo']);
    
                                    $propertyBooking = array();
                                    $propertyBooking['location_id'] = $home->location_id;
                                    $propertyBooking['property_id'] = $home->id;
                                    $propertyBooking['total_amount'] = $stayInfo['Costs']['ClientPrice'];
                                    $propertyBooking['payable_amount'] = $stayInfo['Costs']['ClientPrice'];
                                    $propertyBooking['booking_id'] = $reservation['ReservationID'];
                                    $propertyBooking['booking_status'] = 'paid';
                                    $propertyBooking['booking_created_by'] = 'ru';
                                    $propertyBooking['booking_from'] = 'ru';
                                    $propertyBooking['ru_booking_status'] = 'Confirmed';
                                    $propertyBooking['type'] = 'Location';
                                    $propertyBooking['channel'] = 'MakeMyTrip';
                                    $propertyBooking['no_of_adult'] = $stayInfo['NumberOfGuests'];
                                    $propertyBooking['customer_detail'] = json_encode(array('first_name'=>$customerInfo['Name'], 'last_name'=>$customerInfo['SurName'], 'email'=>$customerInfo['Email'] , 'mobile_number'=>'N/A'));
                                    $propertyBooking['checkin_date'] = date('Y-m-d', strtotime($stayInfo['DateFrom']));
                                    $propertyBooking['checkout_date'] = date('Y-m-d', strtotime($stayInfo['DateTo']));
                                }
                               
                                $count = PropertyBooking::where('booking_id', $reservation['ReservationID'])->count();
                                if($count == 0){
                                    PropertyBooking::create($propertyBooking);
                                    RuPropertyAvailability::where('ru_property_id', $home->ru_property_id)->whereBetween('availability_date', [date('Y-m-d', strtotime($stayInfo['DateFrom'])), date('Y-m-d', strtotime($stayInfo['DateTo']))])->update(['is_available'=>'no']);
                                }
                            }
                        }
                    }
                }
                else{
                    $reservation = $response['data']['Reservations']['Reservation'];
                    if(isset($reservation['ReservationID'])){
                            if($reservation['StatusID'] =='1' || $reservation['StatusID'] =='3'){
                                $propertyBooking = array();
                                if($reservation['Creator']=='gagan@tisyastays.com'){
                                    $stayInfo =  $reservation['StayInfos']['StayInfo'];
                                    $customerInfo =  $reservation['CustomerInfo'];
    
                                    $home  = TblHome::where('ru_property_id', $stayInfo['PropertyID'])->first();
                                    $date_difference_count = MasterHelper::getDateDifference($stayInfo['DateFrom'], $stayInfo['DateTo']);
    
                                    $propertyBooking = array();
                                    $propertyBooking['location_id'] = $home->location_id;
                                    $propertyBooking['property_id'] = $home->id;
                                    $propertyBooking['total_amount'] = $stayInfo['Costs']['ClientPrice'];
                                    $propertyBooking['payable_amount'] = $stayInfo['Costs']['ClientPrice'];
                                    $propertyBooking['booking_id'] = $reservation['ReservationID'];
                                    $propertyBooking['booking_status'] = 'paid';
                                    $propertyBooking['booking_created_by'] = 'ru';
                                    $propertyBooking['booking_from'] = 'ru';
                                    $propertyBooking['ru_booking_status'] = 'Confirmed';
                                    $propertyBooking['type'] = 'Location';
                                    $propertyBooking['channel'] = 'RU';
                                    $propertyBooking['no_of_adult'] = $stayInfo['NumberOfGuests'];
                                    $propertyBooking['customer_detail'] = json_encode(array('first_name'=>$customerInfo['Name'], 'last_name'=>$customerInfo['SurName'], 'email'=>$customerInfo['Email'] , 'mobile_number'=>$customerInfo['MessagingContactId']));
                                    $propertyBooking['checkin_date'] = date('Y-m-d', strtotime($stayInfo['DateFrom']));
                                    $propertyBooking['checkout_date'] = date('Y-m-d', strtotime($stayInfo['DateTo']));
                                }
                                else if($reservation['Creator']=='agoda@rentalsunited.com'){
                                    $stayInfo =  $reservation['StayInfos']['StayInfo'];
                                    $customerInfo =  $reservation['CustomerInfo'];
    
                                    $home  = TblHome::where('ru_property_id', $stayInfo['PropertyID'])->first();
                                    $date_difference_count = MasterHelper::getDateDifference($stayInfo['DateFrom'], $stayInfo['DateTo']);
    
                                    $propertyBooking = array();
                                    $propertyBooking['location_id'] = $home->location_id;
                                    $propertyBooking['property_id'] = $home->id;
                                    $propertyBooking['total_amount'] = $stayInfo['Costs']['ClientPrice'];
                                    $propertyBooking['payable_amount'] = $stayInfo['Costs']['ClientPrice'];
                                    $propertyBooking['booking_id'] = $reservation['ReservationID'];
                                    $propertyBooking['booking_status'] = 'paid';
                                    $propertyBooking['booking_created_by'] = 'ru';
                                    $propertyBooking['booking_from'] = 'ru';
                                    $propertyBooking['ru_booking_status'] = 'Confirmed';
                                    $propertyBooking['type'] = 'Location';
                                    $propertyBooking['channel'] = 'Agoda';
                                    $propertyBooking['no_of_adult'] = $stayInfo['NumberOfGuests'];
                                    $propertyBooking['customer_detail'] = json_encode(array('first_name'=>$customerInfo['Name'], 'last_name'=>$customerInfo['SurName'], 'email'=>$customerInfo['Email'] , 'mobile_number'=>$customerInfo['MessagingContactId']));
                                    $propertyBooking['checkin_date'] = date('Y-m-d', strtotime($stayInfo['DateFrom']));
                                    $propertyBooking['checkout_date'] = date('Y-m-d', strtotime($stayInfo['DateTo']));
                                }
                                else if($reservation['Creator']=='bookingcom@rentalsunited.com'){
                                    $stayInfo =  $reservation['StayInfos']['StayInfo'];
                                    $customerInfo =  $reservation['CustomerInfo'];
    
                                    $home  = TblHome::where('ru_property_id', $stayInfo['PropertyID'])->first();
                                    $date_difference_count = MasterHelper::getDateDifference($stayInfo['DateFrom'], $stayInfo['DateTo']);
    
                                    $propertyBooking = array();
                                    $propertyBooking['location_id'] = $home->location_id;
                                    $propertyBooking['property_id'] = $home->id;
                                    $propertyBooking['total_amount'] = $stayInfo['Costs']['ClientPrice'];
                                    $propertyBooking['payable_amount'] = $stayInfo['Costs']['ClientPrice'];
                                    $propertyBooking['booking_id'] = $reservation['ReservationID'];
                                    $propertyBooking['booking_status'] = 'paid';
                                    $propertyBooking['booking_created_by'] = 'ru';
                                    $propertyBooking['booking_from'] = 'ru';
                                    $propertyBooking['ru_booking_status'] = 'Confirmed';
                                    $propertyBooking['type'] = 'Location';
                                    $propertyBooking['channel'] = 'Booking.com';
                                    $propertyBooking['no_of_adult'] = $stayInfo['NumberOfGuests'];
                                    $propertyBooking['customer_detail'] = json_encode(array('first_name'=>$customerInfo['Name'], 'last_name'=>$customerInfo['SurName'], 'email'=>$customerInfo['Email'] , 'mobile_number'=>$customerInfo['Phone']));
                                    $propertyBooking['checkin_date'] = date('Y-m-d', strtotime($stayInfo['DateFrom']));
                                    $propertyBooking['checkout_date'] = date('Y-m-d', strtotime($stayInfo['DateTo']));
                                    
                                }
                                else if($reservation['Creator']=='airbnb@rentalsunited.com'){
                                    if(isset($reservation['StayInfos'])){
                                        $stayInfo =  $reservation['StayInfos']['StayInfo'];
                                        $customerInfo =  $reservation['CustomerInfo'];
    
                                        $home  = TblHome::where('ru_property_id', $stayInfo['PropertyID'])->first();
                                        $date_difference_count = MasterHelper::getDateDifference($stayInfo['DateFrom'], $stayInfo['DateTo']);
    
                                        $propertyBooking = array();
                                        $propertyBooking['location_id'] = $home->location_id;
                                        $propertyBooking['property_id'] = $home->id;
                                        $propertyBooking['total_amount'] = $stayInfo['Costs']['ClientPrice'];
                                        $propertyBooking['payable_amount'] = $stayInfo['Costs']['ClientPrice'];
                                        $propertyBooking['booking_id'] = $reservation['ReservationID'];
                                        $propertyBooking['booking_status'] = 'paid';
                                        $propertyBooking['booking_created_by'] = 'ru';
                                        $propertyBooking['booking_from'] = 'ru';
                                        $propertyBooking['ru_booking_status'] = 'Confirmed';
                                        $propertyBooking['type'] = 'Location';
                                        $propertyBooking['channel'] = 'Airbnb';
                                        $propertyBooking['no_of_adult'] = $stayInfo['NumberOfGuests'];
                                        $propertyBooking['customer_detail'] = json_encode(array('first_name'=>$customerInfo['Name'], 'last_name'=>$customerInfo['SurName'], 'email'=>$customerInfo['Email'] , 'mobile_number'=>$customerInfo['Phone']));
                                        $propertyBooking['checkin_date'] = date('Y-m-d', strtotime($stayInfo['DateFrom']));
                                        $propertyBooking['checkout_date'] = date('Y-m-d', strtotime($stayInfo['DateTo']));
                                    }
                                    else{
                                        $customerInfo =  $reservation['CustomerInfo'];
                                        $home  = TblHome::where('ru_property_id', $reservation['PropertyID'])->first();
                                        $date_difference_count = MasterHelper::getDateDifference($reservation['DateFrom'], $reservation['DateTo']);
                                        $propertyBooking['location_id'] = $home->location_id;
                                        $propertyBooking['property_id'] = $home->id;
                                        $propertyBooking['total_amount'] = $reservation['Price'];
                                        $propertyBooking['payable_amount'] = $reservation['Price'];
                                        $propertyBooking['booking_id'] = $reservation['ReservationID'];
                                        $propertyBooking['booking_status'] = 'paid';
                                        $propertyBooking['booking_created_by'] = 'ru';
                                        $propertyBooking['booking_from'] = 'ru';
                                        $propertyBooking['ru_booking_status'] = 'Confirmed';
                                        $propertyBooking['type'] = 'Location';
                                        $propertyBooking['channel'] = 'Airbnb';
                                        $propertyBooking['no_of_adult'] = $reservation['NumberOfGuests'];
                                        $propertyBooking['customer_detail'] = json_encode(array('first_name'=>$customerInfo['Name'], 'last_name'=>($customerInfo['SurName']=='not provided'?'':$customerInfo['SurName']), 'email'=>$customerInfo['Email'] , 'mobile_number'=>(isset($customerInfo['MobilePhone'][0]))?$customerInfo['MobilePhone'][0]:'N/A'));
                                        $propertyBooking['checkin_date'] = date('Y-m-d', strtotime($reservation['DateFrom']));
                                        $propertyBooking['checkout_date'] = date('Y-m-d', strtotime($reservation['DateTo']));
                                    }
                                }
                                else if($reservation['Creator']=='makemytrip@rentalunited.com'){
                                    $stayInfo =  $reservation['StayInfos']['StayInfo'];
                                    $customerInfo =  $reservation['CustomerInfo'];
                                    $home  = TblHome::where('ru_property_id', $stayInfo['PropertyID'])->first();
    
                                    $date_difference_count = MasterHelper::getDateDifference($stayInfo['DateFrom'], $stayInfo['DateTo']);
    
                                    $propertyBooking = array();
                                    $propertyBooking['location_id'] = $home->location_id;
                                    $propertyBooking['property_id'] = $home->id;
                                    $propertyBooking['total_amount'] = $stayInfo['Costs']['ClientPrice'];
                                    $propertyBooking['payable_amount'] = $stayInfo['Costs']['ClientPrice'];
                                    $propertyBooking['booking_id'] = $reservation['ReservationID'];
                                    $propertyBooking['booking_status'] = 'paid';
                                    $propertyBooking['booking_created_by'] = 'ru';
                                    $propertyBooking['booking_from'] = 'ru';
                                    $propertyBooking['ru_booking_status'] = 'Confirmed';
                                    $propertyBooking['type'] = 'Location';
                                    $propertyBooking['channel'] = 'MakeMyTrip';
                                    $propertyBooking['no_of_adult'] = $stayInfo['NumberOfGuests'];
                                    $propertyBooking['customer_detail'] = json_encode(array('first_name'=>$customerInfo['Name'], 'last_name'=>$customerInfo['SurName'], 'email'=>$customerInfo['Email'] , 'mobile_number'=>'N/A'));
                                    $propertyBooking['checkin_date'] = date('Y-m-d', strtotime($stayInfo['DateFrom']));
                                    $propertyBooking['checkout_date'] = date('Y-m-d', strtotime($stayInfo['DateTo']));
                                }


                                $price = $propertyBooking['payable_amount'];
                                $propertyBooking['paid_amount'] = $price;
                                $getAppliedGst  = getAppliedGst($price);
                                if($getAppliedGst){
                                    $precentageAmount = ($price*$getAppliedGst->gst_percentage)/100;
                                    $gst_amount = $precentageAmount;
                                    $gstPrecentage = (integer)$getAppliedGst->gst_percentage;
                                    $propertyBooking['tax'] = $gstPrecentage;
                                    $propertyBooking['taxable_amount'] = $gst_amount;
                                }
                              
                                $count = PropertyBooking::where('booking_id', $reservation['ReservationID'])->count();
                                if($count == 0){
                                    PropertyBooking::create($propertyBooking);
                                    RuPropertyAvailability::where('ru_property_id', $home->ru_property_id)->whereBetween('availability_date', [date('Y-m-d', strtotime($stayInfo['DateFrom'])), date('Y-m-d', strtotime($stayInfo['DateTo']))])->update(['is_available'=>'no']);
                                }
                            }
                        }
                }
                  
            }
        }
        catch (\Exception $e) {
            dd($e->getMessage());
        }
    
    }



    public function syncMinStay(){
        set_time_limit(0);
        $from = date('Y-m-d');
        $to = date('Y-m-d', strtotime($from . ' +360 day'));

        $list = TblHome::whereNotNull('ru_property_id')->get();
        $client = new Client();
        $headers = ['Content-Type' => 'application/xml'];
       
        foreach ($list as $detail) {
            $body = "<Pull_ListPropertyMinStay_RQ>
                <Authentication>
                    <UserName>" . config('ru.RU_USER_NAME') . "</UserName>
                    <Password>" . config('ru.RU_PASSWORD') . "</Password>
                </Authentication>
                <PropertyID>" . $detail->ru_property_id . "</PropertyID>
                <DateFrom>" . $from . "</DateFrom>
                <DateTo>" . $to . "</DateTo>
            </Pull_ListPropertyMinStay_RQ>";

            $request = new Request('POST', 'https://rm.rentalsunited.com/api/Handler.ashx', $headers, $body);
            $res = $client->sendAsync($request)->wait();
            $res->getBody();
            $xml = new \SimpleXMLElement($res->getBody());
            $status = (string)$xml->Status;

            if(isset($xml->Status) &&  (string)$xml->Status == 'Success'){
                $response_id = (string)$xml->ResponseID;
                $property_id = (string)$xml->PropertyMinStay['PropertyID'];
                foreach ($xml->PropertyMinStay->MinStay as $minStay) {
                    $dateFrom = (string)$minStay['DateFrom'];
                    $dateTo = (string)$minStay['DateTo'];
                    $minStayValue = (string)$minStay;
                    $startDate = Carbon::create($dateFrom); 
                    $endDate = Carbon::create($dateTo);
                    for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
                        $cDate = $date->toDateString();
                        $detailRu = array();
                        $detailRu['ru_property_id'] = $property_id;
                        $detailRu['minstay_date'] = $cDate;
                        $detailRu['is_minstay_count']  = $minStayValue;
                        RuMinStay::create($detailRu);
                    }    
                }
            }
        }
        dd('done');
    }
    
    
    public function pushBooking(){
        $booking  = PropertyBooking::with(['home', 'property'])->where('id', 6923)->first();
        $ruResponse = MasterHelper::makeXmlRequest(reservationXmlRequest($booking));
        if(isset($ruResponse['data']['ReservationID'])  && $ruResponse['data']['ReservationID'] !="0"){
            PropertyBooking::where('id', $booking->id)->update(['ru_booking_id'=>$ruResponse['data']['ReservationID'], 'booking_id'=>$ruResponse['data']['ReservationID'], 'is_pushed_on_ru'=>1]);
        }
        else{
           PropertyBooking::where('id', $booking->id)->update(['ru_response'=>json_encode($ruResponse, true)]); 
        }
        dd($ruResponse);
    }
}

