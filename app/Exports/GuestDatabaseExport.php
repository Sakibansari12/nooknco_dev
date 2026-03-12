<?php

namespace App\Exports;

use App\Models\User;
use App\Models\BookingGuestId;
use App\Models\PropertyBookingPaymentRequest;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\withMapping;
use Illuminate\Support\Collection;
use DB;
class GuestDatabaseExport implements FromCollection,  WithHeadings{

    protected $request;
    public function __construct($request){
        $this->request = $request;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection() {
        $request = $this->request;
    
        // Disable ONLY_FULL_GROUP_BY mode for this query
        DB::statement("SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));");
     $query = BookingGuestId::query();
       $query->when(!empty($request['name']), function ($q) use ($request) {
        return $q->where('booking_guest_ids.name', 'like', '%' . $request['name'] . '%');
    });

    $query->when(!empty($request['email']), function ($q) use ($request) {
        return $q->where('booking_guest_ids.email', $request['email']);
    });

    $query->when(!empty($request['mobile']), function ($q) use ($request) {
        return $q->where('booking_guest_ids.mobile_no', $request['mobile']);
    });

    return $query->groupBy('email')->get(['name', 'email', 'mobile_no']);
       
       
    }
    

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function headings(): array{
        return ["Name", "Email", "Mobile No."];
    }
}
