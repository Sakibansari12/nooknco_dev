<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\TblHome;
use App\Models\RuPropertyAvailability;
use App\Models\RuPropertyPrice;
use Maatwebsite\Excel\Facades\Excel;
use App\helper\MasterHelper;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\PropertyBooking;
use Illuminate\Support\Facades\Storage;
use App\Models\PropertyBookingPaymentRequest;
use Illuminate\Support\Collection;
use App\Models\BookingGuestId;
use App\Models\BookingEnquiry;
use App\Exports\BookingExport;
use App\Services\SendPaymentLinkService;
use App\Models\TblState;


class RuBookingManuals extends Controller{

    public function getBookingFromRu(){
       
        $data = '<LNM_PutConfirmedReservation_RQ><Authentication><UserName>vincent@nooknco.com</UserName><Password>E95225C9AB28966BFF887843859E42737B3B8143</Password></Authentication><Reservation><ReservationID>142655109</ReservationID><LastMod>2024-12-04 10:22:14</LastMod><StayInfos><StayInfo><PropertyID>3796264</PropertyID><DateFrom>2025-03-03</DateFrom><DateTo>2025-03-05</DateTo><NumberOfGuests>2</NumberOfGuests><Costs><RUPrice>5049</RUPrice><ClientPrice>6260.76</ClientPrice><AlreadyPaid>0</AlreadyPaid><PriceScale>0%</PriceScale></Costs><ResapaID>168758641</ResapaID><Comments>Rate name: Standard&#xD;
External room name: One-Bedroom House&#xD;
External resapa ID: 5264563768&#xD;
Guest name: Amit Suneja</Comments><Mapping><ReservationID>4583924464</ReservationID><StayID>5264563768</StayID><HotelID>11714833</HotelID><RoomID>1171483302</RoomID><RateID>43218965</RateID></Mapping><Units>1</Units><ReservationBreakdown><RUBreakdown><DayPrices Date="2025-03-03"><Rent>2524.5</Rent><Price>2524.5</Price></DayPrices><DayPrices Date="2025-03-04"><Rent>2524.5</Rent><Price>2524.5</Price></DayPrices><Total>5049</Total><Rent>5049</Rent></RUBreakdown><ChannelBreakdown><DayPrices Date="2025-03-03"><RentInfo><Rent IncludedInChannelTotal="true" Amount="2648" Currency="INR" Name="Rental Price" /></RentInfo><Price>2648</Price></DayPrices><DayPrices Date="2025-03-04"><RentInfo><Rent IncludedInChannelTotal="true" Amount="2401" Currency="INR" Name="Rental Price" /></RentInfo><Price>2401</Price></DayPrices><ChannelTotalFeesTaxes><ChannelTotalFeeTax IncludedInChannelTotal="true" Amount="605.88" Currency="INR" Name="VAT" ItemType="Tax" /><ChannelTotalFeeTax IncludedInChannelTotal="true" Amount="605.88" Currency="INR" Name="Goods &amp; services tax" ItemType="Tax" /></ChannelTotalFeesTaxes><ChannelTotal>6260.76</ChannelTotal><ChannelRent>5049</ChannelRent></ChannelBreakdown><ChannelCommission>757.35</ChannelCommission></ReservationBreakdown></StayInfo></StayInfos><CancellationPolicyInfo><PolicyText>The guest can cancel free of charge until 30 days before arrival. The guest will be charged the total price if they cancel in the 30 days before arrival.</PolicyText><CancellationPolicies><CancellationPolicy ValidFrom="31" ValidTo="1000">0</CancellationPolicy><CancellationPolicy ValidFrom="30" ValidTo="0">100</CancellationPolicy></CancellationPolicies></CancellationPolicyInfo><CustomerInfo><Name>Amit</Name><SurName>Suneja</SurName><Email>asunej.163575@guest.booking.com</Email><Phone>+919810033069</Phone><SkypeID /><Address /><ZipCode /><CountryID>336</CountryID><LanguageID>1</LanguageID></CustomerInfo><GuestDetailsInfo><NumberOfAdults>2</NumberOfAdults><NumberOfChildren>0</NumberOfChildren></GuestDetailsInfo><Creator>bookingcom@rentalsunited.com</Creator><Comments>Price breakdown for Room: One-Bedroom House (1171483302)&#xD;
Room price: 5049.00 INR&#xD;
Total cost for guest: 6260.76 INR&#xD;
Booking.com commission: 757.35 INR&#xD;
&#xD;
Cost per night:&#xD;
2025-03-03: 2648.00 INR (43218965)&#xD;
2025-03-04: 2401.00 INR (43218965)&#xD;
&#xD;
Additional guest costs:&#xD;
Included 12% VAT, 605.88 INR &#xD;
Included  INR 605.88 Goods &amp; services tax per stay &#xD;
Additional cost information for Hotel:&#xD;
Excluded  12% VAT, 605.88 INR &#xD;
Excluded  INR 605.88 Goods &amp; services tax per stay &#xD;
&#xD;
&#xD;
Breakfast is included in the room rate. Children and Extra Bed Policy: Children of all ages are allowed. added any extra beds. The maximum number of guests is 3.  Deposit Policy: No prepayment is needed.  Cancellation Policy: The guest can cancel free of charge until 30 days before arrival. The guest will be charged the total price of the reservation if they cancel in the 30 days before arrival. &#xD;
&#xD;
Guests:&#xD;
Amit Suneja&#xD;
Cancellation Policy: The guest can cancel free of charge until 30 days before arrival. The guest will be charged the total price if they cancel in the 30 days before arrival.</Comments><ReservationStatusID>1</ReservationStatusID><ReferenceID>4583924464</ReferenceID><IsArchived>false</IsArchived><CreatedDate>2024-12-04 10:22:00</CreatedDate></Reservation></LNM_PutConfirmedReservation_RQ>';
       
        $result = simplexml_load_string($data);
        $result_json = json_encode($result);
        $result_array = json_decode($result_json,TRUE);
        
    
        if(isset($result_array['Reservation'])){
            if(isset($result_array['Reservation']['ReservationStatusID'])){
                if($result_array['Reservation']['ReservationStatusID'] =='1' || $result_array['Reservation']['ReservationStatusID'] =='3'){
                    $propertyBooking = array();
                    $reservation = $result_array['Reservation'];
                    if($result_array['Reservation']['Creator']=='vincent@nooknco.com'){
                        $stayInfo =  $result_array['Reservation']['StayInfos']['StayInfo'];
                        $customerInfo =  $result_array['Reservation']['CustomerInfo'];
                        $home  = TblHome::where('ru_property_id', $stayInfo['PropertyID'])->first();
                        $date_difference_count = MasterHelper::getDateDifference($stayInfo['DateFrom'], $stayInfo['DateTo']);
                        $propertyBooking = array();
                        $propertyBooking['location_id'] = $home->location_id;
                        $propertyBooking['property_id'] = $home->id;
                        $propertyBooking['total_amount'] = $stayInfo['Costs']['ClientPrice'];
                        $propertyBooking['payable_amount'] = $stayInfo['Costs']['ClientPrice'];
                        $propertyBooking['booking_id'] = $result_array['Reservation']['ReservationID'];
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
                    else if($result_array['Reservation']['Creator']=='bookingcom@rentalsunited.com'){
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
                        $propertyBooking['booking_status'] = 'pending';
                        $propertyBooking['booking_created_by'] = 'ru';
                        $propertyBooking['booking_from'] = 'ru';
                        $propertyBooking['ru_booking_status'] = 'Requested';
                        $propertyBooking['type'] = 'Location';
                        $propertyBooking['channel'] = 'Booking.com';
                        $propertyBooking['no_of_adult'] = $stayInfo['NumberOfGuests'];
                        $propertyBooking['property_booking_status'] = 'Requested';
                        $propertyBooking['payment_status'] = 'Pending';
                        $propertyBooking['customer_detail'] = json_encode(array('first_name'=>$customerInfo['Name'], 'last_name'=>$customerInfo['SurName'], 'email'=>$customerInfo['Email'] , 'mobile_number'=>$customerInfo['Phone']));
                        $propertyBooking['checkin_date'] = date('Y-m-d', strtotime($stayInfo['DateFrom']));
                        $propertyBooking['checkout_date'] = date('Y-m-d', strtotime($stayInfo['DateTo']));
                    }
                    else if($result_array['Reservation']['Creator']=='airbnb@rentalsunited.com'){
                        if(isset($result_array['Reservation']['StayInfos'])){
                            $stayInfo =  $result_array['Reservation']['StayInfos']['StayInfo'];
                            $customerInfo =  $result_array['Reservation']['CustomerInfo'];
                            $home  = TblHome::where('ru_property_id', $stayInfo['PropertyID'])->first();
                            $date_difference_count = MasterHelper::getDateDifference($stayInfo['DateFrom'], $stayInfo['DateTo']);
                            $propertyBooking = array();
                            $propertyBooking['location_id'] = $home->location_id;
                            $propertyBooking['property_id'] = $home->id;
                            $propertyBooking['total_amount'] = $stayInfo['Costs']['ClientPrice'];
                            $propertyBooking['payable_amount'] = $stayInfo['Costs']['ClientPrice'];
                            $propertyBooking['booking_id'] = $result_array['Reservation']['ReservationID'];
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
                            $customerInfo =  $result_array['Reservation']['CustomerInfo'];
                            $home  = TblHome::where('ru_property_id', $result_array['Reservation']['PropertyID'])->first();
                            $date_difference_count = MasterHelper::getDateDifference($result_array['Reservation']['DateFrom'], $result_array['Reservation']['DateTo']);
                            $propertyBooking['location_id'] = $home->location_id;
                            $propertyBooking['property_id'] = $home->id;
                            $propertyBooking['total_amount'] = $result_array['Reservation']['Price'];
                            $propertyBooking['payable_amount'] = $result_array['Reservation']['Price'];
                            $propertyBooking['booking_id'] = $result_array['Reservation']['ReservationID'];
                            $propertyBooking['booking_status'] = 'paid';
                            $propertyBooking['booking_created_by'] = 'ru';
                            $propertyBooking['booking_from'] = 'ru';
                            $propertyBooking['ru_booking_status'] = 'Confirmed';
                            $propertyBooking['type'] = 'Location';
                            $propertyBooking['channel'] = 'Airbnb';
                            $propertyBooking['no_of_adult'] = $result_array['Reservation']['NumberOfGuests'];
                            $propertyBooking['customer_detail'] = json_encode(array('first_name'=>$customerInfo['Name'], 'last_name'=>($customerInfo['SurName']=='not provided'?'':$customerInfo['SurName']), 'email'=>$customerInfo['Email'] , 'mobile_number'=>(isset($customerInfo['MobilePhone'][0]))?$customerInfo['MobilePhone'][0]:'N/A'));
                            $propertyBooking['checkin_date'] = date('Y-m-d', strtotime($result_array['Reservation']['DateFrom']));
                            $propertyBooking['checkout_date'] = date('Y-m-d', strtotime($result_array['Reservation']['DateTo']));
                        }
                    }
                    else if($result_array['Reservation']['Creator']=='makemytrip@rentalunited.com'){
                        $stayInfo =  $result_array['Reservation']['StayInfos']['StayInfo'];
                        $customerInfo =  $result_array['Reservation']['CustomerInfo'];
                        $home  = TblHome::where('ru_property_id', $stayInfo['PropertyID'])->first();
                        $date_difference_count = MasterHelper::getDateDifference($stayInfo['DateFrom'], $stayInfo['DateTo']);
                        $propertyBooking = array();
                        $propertyBooking['location_id'] = $home->location_id;
                        $propertyBooking['property_id'] = $home->id;
                        $propertyBooking['total_amount'] = $stayInfo['Costs']['ClientPrice'];
                        $propertyBooking['payable_amount'] = $stayInfo['Costs']['ClientPrice'];
                        $propertyBooking['booking_id'] = $result_array['Reservation']['ReservationID'];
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
                    if($reservation['Creator'] !='bookingcom@rentalsunited.com'){
                        $propertyBooking['property_booking_status'] = 'Confirmed';
                        $propertyBooking['payment_status'] = 'Paid';
                    }
                    // if(isset($result_array['Reservation']['CreatedDate'])){
                    //     $propertyBooking['created_at'] = $result_array['Reservation']['CreatedDate'];
                    //     $propertyBooking['updated_at'] = $result_array['Reservation']['CreatedDate'];
                    // }
                  
                    //if($count == 0){
                        $newBooking = PropertyBooking::where(['booking_id'=>$result_array['Reservation']['ReservationID']])->first();
                       
                        if($reservation['Creator']=='bookingcom@rentalsunited.com'){
                            $jsonDecode = json_decode($newBooking->customer_detail, true);
                            $detail = new PropertyBookingPaymentRequest();
                            $detail->booking_request_id = rand(10000000, 99999999);
                            $detail->property_booking_id = $newBooking->id;
                            $detail->name = $jsonDecode['first_name'];
                            $detail->email = $jsonDecode['email'];
                            $detail->amount = $stayInfo['Costs']['ClientPrice'];
                            $detail->mobile_no = NULL;
                            $detail->payment_mode = 'Razorpay';
                            $detail->note = 'Request for payment';
                            $detail->booking_request_status = 'Pending';
                            $detail->save();

                            $paymentRequestDetail = PropertyBookingPaymentRequest::where('id', $detail->id)->first();
                           
                          
                            $payload = array('booking_id'=>$paymentRequestDetail->property_booking_id, 'booking_payment_request_id'=>$paymentRequestDetail->id, 'amount'=>$paymentRequestDetail->amount, 'name'=>$paymentRequestDetail->name, 'email'=>$paymentRequestDetail->email, 'contact_no'=>$paymentRequestDetail->mobile_no);
                            $mailRes = SendPaymentLinkService::createPaymentLink($payload);
                           
                        }
                    //}
                    else{
                        PropertyBooking::where('booking_id', $result_array['Reservation']['ReservationID'])->update($propertyBooking);
                    }
                    RuPropertyAvailability::where('ru_property_id', $home->ru_property_id)->whereBetween('availability_date', [date('Y-m-d', strtotime($stayInfo['DateFrom'])), date('Y-m-d', strtotime($stayInfo['DateTo']))])->update(['is_available'=>'no']);
                    saveGuestId($propertyBooking['first_name'].' '.$propertyBooking['last_name'], $propertyBooking['email'], $propertyBooking['mobile_number']);

                    
                }
            }
            else{
                dd('Lead');
            }
        }
        else{
            $bookingDetail = PropertyBooking::where('booking_id', $result_array['ReservationID'])->first();
            $home  = TblHome::where('id', $bookingDetail->property_id)->first();
            RuPropertyAvailability::where('ru_property_id', $home->ru_property_id)->whereBetween('availability_date', [date('Y-m-d', strtotime($bookingDetail->checkin_date)), date('Y-m-d', strtotime($bookingDetail->checkout_date))])->update(['is_available'=>'yes']);
            PropertyBooking::where('booking_id', $result_array['ReservationID'])->update(['ru_booking_status'=>'Canceled', 'property_booking_status'=>'Canceled']);
        }
    }
}
