<?php

namespace App\Exports;

use App\Models\User;
use App\Models\PropertyBooking;
use App\Models\PropertyBookingPaymentRequest;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\withMapping;
use App\helper\MasterHelper;
use Illuminate\Support\Collection;

class BookingExport implements FromCollection,  WithHeadings{

    protected $request;
    public function __construct($request){
        $this->request = $request;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection(){
        $reqParameter = $this->request;

        $list = PropertyBooking::query()
            ->when(isset($reqParameter['property_id']) && $reqParameter['property_id'], function ($query) use ($reqParameter) {
                return $query->where('property_id', $reqParameter['property_id']);
            })
            ->when(isset($reqParameter['booking_id']) && $reqParameter['booking_id'], function ($query) use ($reqParameter) {
                return $query->where('booking_id', $reqParameter['booking_id']);
            })
            ->when(isset($reqParameter['channel']), function ($query) use ($reqParameter) {
                return $query->where('channel', $reqParameter['channel']);
            })
            ->when(isset($reqParameter['booking_status']), function ($query) use ($reqParameter) {
                return $query->where('property_booking_status', $reqParameter['booking_status']);
            })
            ->when(isset($reqParameter['payment_status']), function ($query) use ($reqParameter) {
                return $query->where('payment_status', $reqParameter['payment_status']);
            })
            ->when(isset($reqParameter['checkin_date']) &&  !empty($reqParameter['checkin_date']) && isset($reqParameter['checkout_date']) &&  !empty($reqParameter['checkout_date']), function ($query) use ($reqParameter) {
                return $query->where('checkin_date', '>=', $reqParameter['checkin_date'])->where('checkout_date', '<=', $reqParameter['checkout_date']);
            })
            
            ->leftJoin('tbl_homes', 'tbl_homes.id', '=', 'property_bookings.property_id')->with('paymentRequests')->orderBy('property_bookings.id', 'desc')->get(['tbl_homes.home_name', 'tbl_homes.home_type', 'tbl_homes.state', 'tbl_homes.no_of_bedrooms', 'tbl_homes.location', 'property_bookings.*']);

        $finalData = array();
        foreach($list as $key=>$value){  
            if($value->checkin_date && $value->checkout_date){
                $date_difference_count = MasterHelper::getDateDifference(
                        date('Y-m-d', strtotime($value->checkin_date)),
                        date('Y-m-d', strtotime($value->checkout_date))
                    );
                  
                if((integer)$date_difference_count >0){    
               
                    $guest_detail = json_decode($value->customer_detail, true);
                    $detail = array();
                    $detail['booking_id'] = $value->booking_id;
                    $detail['home_name'] = $value->home_name;
                    $detail['location'] = $value->location;
                    $detail['bedroom'] = $value->no_of_bedrooms;
                    $detail['room_nights'] = $value->no_of_bedrooms*(integer)$date_difference_count;
                    
                    $detail['amount_before_tax'] = 'INR '.$value->total_amount;
                    $detail['tax_amount'] = $value->tax_amount?'INR '.$value->tax_amount:'';
                    $detail['tot_additional_charge'] = $value->tot_additional_charge?'INR '.$value->tot_additional_charge:'';
                    $detail['discount_amount'] = $value->discount_amount?'INR '.$value->discount_amount:'';
                    
                    $detail['revenue'] = 'INR '.round($value->payable_amount);
                    $detail['adr'] = 'INR '. round( $value->payable_amount/(integer)$date_difference_count, 2);
                    $detail['rdate'] = $value->created_at;
                    $detail['checkin_date'] = $value->checkin_date;
                    $detail['checkout_date'] = $value->checkout_date;
                    $detail['booking_status'] = $value->property_booking_status;
                    $detail['guest_name'] = $value->customer_detail ?$guest_detail['first_name'].' '.$guest_detail['last_name']:'';
                    $detail['guest_mobile_no'] = $value->customer_detail ?$guest_detail['mobile_number']:'';
                    $detail['guest_email_id'] = $value->customer_detail ?$guest_detail['email']:'';
                    $detail['channel'] = $value->channel?$value->channel:'';
                    array_push($finalData, $detail);
                }    
            }    
        }
        return collect($finalData);
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function headings(): array{
        return ["Booking ID", "Listing Name", "Location", "Bedroom Count","Room Nights", "Amount Before Tax", "Tax Amount", "Total Additional Charge", "Discount AMount", "Revenue", "ADR",    "Reservation Date", "Checkin Date", "Checkout Date", "Res Status -Confirmed/Tentative", "Guest Name", "Guest Mobile No", "Guest Email ID", "Channel"];
    }
}
