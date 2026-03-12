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
use App\Models\TblState;
use Carbon\Carbon;

class RuLiveNotificationWebhookController extends Controller{
    //---------------- This method use for registring the webhook url------//
    //---- URL for webhook registration -> https://pmsdemo.tempsite.in/ru/set/booking/webhook  ----//
    public function setLiveNotificationWebhook(){
        $reqXml = "<Push_PutLiveNotificationMechanismSubscriptions_RQ>
                        <Authentication>
                            <UserName>".config('ru.RU_USER_NAME')."</UserName>
                            <Password>".config('ru.RU_PASSWORD')."</Password>
                        </Authentication>
                        <ChangeTypes>
                            <Type>PropertyAvailability</Type>
                            <Type>PropertyPrice</Type>
                        </ChangeTypes>
                        <ObservedOwners>
                            <Owner>710265</Owner>
                        </ObservedOwners>
                        <UrlBase>https://nooknco.com/api/ru/webhook/get/live/notification</UrlBase>
                    </Push_PutLiveNotificationMechanismSubscriptions_RQ>";
        $xmlResponse = MasterHelper::makeXmlRequest($reqXml);
        dd($xmlResponse);
    }
    //---------------- This method is call after htting the url 'https://pmsdemo.tempsite.in/ru/webhook/get/bookings' ---//
    public function getLiveNotificationWebhook(Request $request){
        set_time_limit(0);
        Storage::disk('local')->put('ru_live_notification'.$request->query('Type').'_'.time().'.txt', $request);
        if($request->query('Type')=='PropertyAvailability'){
            $dateFromStringWithoutZ = rtrim($request->query('DateFrom'), 'Z');
            $dateFromC = Carbon::parse($dateFromStringWithoutZ);
            $dateToStringWithoutZ = rtrim($request->query('DateTo'), 'Z');
            $dateToC = Carbon::parse($dateToStringWithoutZ);
            $dateFrom =  date('Y-m-d', strtotime($dateFromC->toDateTimeString()));
            $dateTo =  date('Y-m-d', strtotime($dateToC->toDateTimeString()));
            $ruId =  $request->query('PropertyId');
            do {
                $xmlReqForPropertyPrice = "<Pull_ListPropertyAvailabilityCalendar_RQ>
                    <Authentication>
                        <UserName>".config('ru.RU_USER_NAME')."</UserName>
                        <Password>".config('ru.RU_PASSWORD')."</Password>
                    </Authentication>
                    <PropertyID>".$ruId."</PropertyID>
                    <DateFrom>".$dateFrom."</DateFrom>
                    <DateTo>".$dateFrom."</DateTo>
                </Pull_ListPropertyAvailabilityCalendar_RQ>";
                $ruPropertyPriceResponse = MasterHelper::makeXmlRequest($xmlReqForPropertyPrice);
                if($ruPropertyPriceResponse){
                    if(isset($ruPropertyPriceResponse['data']['PropertyCalendar']['CalDay']['IsBlocked'])){
                        $isAvailable =  'yes';
                        if($ruPropertyPriceResponse['data']['PropertyCalendar']['CalDay']['IsBlocked']=='true'){
                            $isAvailable = 'no';
                        }
                        $detail = array();
                        $detail['is_available'] = $isAvailable;
                        $detail['availability_date'] = $dateFrom;
                        $detail['ru_property_id'] = $ruId;
                        $count = RuPropertyAvailability::where(['ru_property_id'=>$ruId, 'availability_date'=>$dateFrom])->count();
                        if($count > 0){
                            RuPropertyAvailability::where(['ru_property_id'=>$ruId, 'availability_date'=>$dateFrom])->update($detail);
                        }
                        else{
                            RuPropertyAvailability::create($detail);
                        }
                    }
                }
                $dateFrom = date('Y-m-d', strtotime($dateFrom . '+1 day'));
            }while ($dateFrom <=$dateTo);
        }
        if($request->query('Type')=='PropertyPrice'){
            $dateFromStringWithoutZ = rtrim($request->query('DateFrom'), 'Z');
            $dateFromC = Carbon::parse($dateFromStringWithoutZ);
            $dateToStringWithoutZ = rtrim($request->query('DateTo'), 'Z');
            $dateToC = Carbon::parse($dateToStringWithoutZ);
            $dateFrom =  date('Y-m-d', strtotime($dateFromC->toDateTimeString()));
            $dateTo =  date('Y-m-d', strtotime($dateToC->toDateTimeString()));
            $ruId =  $request->query('PropertyId');
            do {
                $xmlReqForPropertyPrice = "<Pull_ListPropertyPrices_RQ>
                    <Authentication>
                        <UserName>".config('ru.RU_USER_NAME')."</UserName>
                        <Password>".config('ru.RU_PASSWORD')."</Password>
                    </Authentication>
                    <PropertyID>".$ruId."</PropertyID>
                    <DateFrom>".$dateFrom."</DateFrom>
                    <DateTo>".$dateFrom."</DateTo>
                </Pull_ListPropertyPrices_RQ>";
                $ruPropertyPriceResponse = MasterHelper::makeXmlRequest($xmlReqForPropertyPrice);
                $priceListDateWise = $ruPropertyPriceResponse['data']['Prices']['Season'];
                $price =  $priceListDateWise['Price'];
                $detail = array();
                $detail['price'] = $price;
                $detail['price_date'] = $dateFrom;
                $detail['ru_property_id'] = $ruId;
                $count = RuPropertyPrice::where(['ru_property_id'=>$ruId, 'price_date'=>$dateFrom])->count();
                if($count > 0){
                    RuPropertyPrice::where(['ru_property_id'=>$ruId, 'price_date'=>$dateFrom])->update($detail);
                }
                else{
                    RuPropertyPrice::create($detail);
                }
                $dateFrom = date('Y-m-d', strtotime($dateFrom . '+1 day'));
            }while ($dateFrom <=$dateTo);
        }
    }
}
