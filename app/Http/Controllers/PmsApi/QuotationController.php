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

use App\helper\MasterHelper;

use Illuminate\Support\Collection;

use App\Models\BookingQuotation;

use App\Models\TblLocation;

use App\Models\BookingQuotationProperty;

use App\Models\TblGst;

use App\Mail\BookingQuotationEmail;



use Barryvdh\DomPDF\Facade\Pdf;

use DB;

use Mail;

class QuotationController extends Controller{





    public function allLocation(Request $request, $id=NULL){



        try {

            $locationIid =NULL;



            if($id && $id !='undefined'){

                $locationIid = BookingQuotation::where('id', $id)->first()->location_id;

            }

            $query = TblLocation::query();

            $query->leftJoin('tbl_states','tbl_states.id','=','tbl_location.state_id');

            $query->select('tbl_location.*','name as state_name', 'state_code');



            if ($locationIid) {

                $query->where('tbl_location.id', $locationIid);

            }

            $data = $query->paginate('100');

            // return $data->items();

            // return $data->url($page);

            return response()->json([

                'status' => true,

                'data' => $data,

                'message' => 'Successfully Retrive.'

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





    public function getQuotationList(Request $request){

        try{

             $query = BookingQuotation::query()
            ->with('bookingProperties')->orderBy('id', 'desc');
            $perPage = $request->has('take') ? $request->get('take') : 20;
            $list = $query->paginate($perPage); 

            return response()->json([

                'status' => true,

                'data' => $list,

                'message' => 'Listed Successfully.'

            ], 200);

        }

        catch(Exception $e){

            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ], 500);

        }

    }



    public function bookingQuationDetail($id=NULL){

        try{

            $detail = BookingQuotation::with('bookingProperties')->where('id', $id)->first();

            return response()->json([

                'status' => true,

                'data' => $detail,

                'gst_slab'=>TblGst::get(),

                'message' => 'Detail Fetched Successfully.'

            ], 200);

        }

        catch(Exception $e){

            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ], 500);

        }





    }



    public function saveBookingQuation(Request $request){
        $validator = Validator::make($request->all(), [
            'checkInDate' => 'required',
            'checkOutDate' => 'required',
            'email_address' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'mobile_number' => 'required',
            'property_list' => 'required',
            'locationId' => 'required',
        ]);
        if($validator->fails()){
            return response()->json([
                'status' => false,
                'message' => $validator->messages()->first()
            ], 500);
        }
        try{
            $lastEntery = BookingQuotation::orderBy('id', 'desc')->first();
            if($lastEntery){
                $count = $lastEntery->id;
            }
            else{
                $count = 1;
            }
            //$propertyBooking = BookingQuotation::firstOrNew(['id'=>$request->id]);
            $quotationDetail = BookingQuotation::firstOrNew(['id'=>$request->id]);
            $quotationDetail->location_id = $request->locationId;
            $quotationDetail->first_name = $request->first_name;
            $quotationDetail->last_name = $request->last_name;
            $quotationDetail->mobile_number = $request->mobile_number;
            $quotationDetail->email = $request->email_address;
            $quotationDetail->checkin_date = $request->checkInDate;
            $quotationDetail->checkout_date = $request->checkOutDate;
            $quotationDetail->no_of_nights = $request->noOfNights;
            $quotationDetail->no_adults = ($request->no_adult==0)?1:$request->no_adult;
            $quotationDetail->no_children = $request->no_children;
            
            if($request->has('no_pet')){
                $quotationDetail->no_pet = $request->no_pet;
            }
            
            
            $quotationDetail->guest_included_count = ($request->no_adult==0)?1:$request->no_adult;
            $quotationDetail->validity = $request->validity;
            $quotationDetail->booking_status = 'Not Booked';
            $quotationDetail->save();
            if($request->property_list){
                BookingQuotationProperty::where(['booking_quotation_id'=>$quotationDetail->id])->delete();
                foreach($request->property_list as $quotation_property){
                    $quotationPropertyDetail = BookingQuotationProperty::firstOrNew(['property_id'=>$quotation_property['id'], 'booking_quotation_id'=>$quotationDetail->id]);
                    $quotationPropertyDetail->booking_quotation_id = $quotationDetail->id;
                    $quotationPropertyDetail->property_id = $quotation_property['id'];
                    $quotationPropertyDetail->price = $quotation_property['price'];
                    $quotationPropertyDetail->total_amount = $quotation_property['totalAmount'];
                    $quotationPropertyDetail->tax_amount = $quotation_property['taxAmount'];
                    $quotationPropertyDetail->extra_guest_charge = $quotation_property['extraGuestCharge'];
                    $quotationPropertyDetail->taxable_amount = $quotation_property['totalTaxableAmount'];
                    $quotationPropertyDetail->addon_total_amount = $quotation_property['addOnsTotalAmount'];
                    $quotationPropertyDetail->addon_discount_amount = $quotation_property['addOnsDiscountTotalAmount'];
                    $quotationPropertyDetail->additional_charges_detail = ($quotation_property['additionalCharges'] && count($quotation_property['additionalCharges']) !=0)?$quotation_property['additionalCharges']:NULL;
                    $quotationPropertyDetail->gst = $quotation_property['tax'];
                    $quotationPropertyDetail->gst_amount = $quotation_property['taxAmount'];
                    $quotationPropertyDetail->payable_amount = $quotation_property['totalPayableAmount'];
                    $quotationPropertyDetail->per_night_price = $quotation_property['perNightPrice'];
                    $quotationPropertyDetail->basePrice = $quotation_property['basePrice'];
                    
                    if(isset($quotation_property['perPetCharge'])){
                        $quotationPropertyDetail->total_pet_charge = $quotation_property['perPetCharge'];
                    }
                    if(isset($quotation_property['discountAmount'])){
                        $quotationPropertyDetail->discountAmount = $quotation_property['discountAmount'];
                    }
                    if(isset($quotation_property['adOnsDiscountAmount'])){
                        $quotationPropertyDetail->adOnsDiscountAmount = $quotation_property['adOnsDiscountAmount'];

                    }
                    $quotationPropertyDetail->booking_status = 'Not Booked';
                    $quotationPropertyDetail->save();

                }

            }
            $mailDetail = Mail::to($request->email_address)->send(new BookingQuotationEmail($quotationDetail));
            return response()->json([
                'status' => true,
                'data' => '',
                'message' => 'Booking Quotation Generated Successfully.'

            ], 200);

        }

        catch(Exception $e){

            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ], 500);

        }

    }



    public function updateBookingQuotationStatus(Request $request){

        $validator = Validator::make($request->all(), [

            'booking_request_status' => 'required',

            'id' => 'required'

        ]);

        if($validator->fails()){

            return response()->json([

                'status' => false,

                'message' => $validator->messages()->first()

            ], 500);

        }

        try{

            $detail =  PropertyBookingPaymentRequest::findOrFail($request->id);

            $detail->booking_request_status = $request->booking_request_status;

            $detail->save();

            return response()->json([

                'status' => true,

                'data' => '',

                'message' => 'Status Changed Successfully.'

            ], 200);

        }

        catch(Exception $e){

            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ], 500);

        }

    }





    public function deleteMultipleQuotation(Request $request){

        try{

            $delete = BookingQuotation::where(['id' => $id])->delete();

            $delete = BookingQuotationProperty::where(['booking_quotation_id' => $id])->delete();

            return response()->json([

                'status' => true,

                'message'=> "Successfully Deleted"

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



    public function destroy($id){

        try{

            $delete = BookingQuotation::where(['id' => $id])->delete();

            $delete = BookingQuotationProperty::where(['booking_quotation_id' => $id])->delete();

            return response()->json([

                'status' => true,

                'message'=> "Successfully Deleted"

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





    public function savePropertyBookingIds(Request $request){

        try{

            foreach($request->guest_list as $key=>$guest){

                $guestDetail  = BookingGuestId::where(['id'=>$guest['id']])->first();



                $detail = array();

                $detail['property_booking_id'] = $request->property_booking_id;

                $detail['name'] = $guest['name'];

                $detail['email'] = $guest['email'];

                $detail['mobile_no'] = $guest['mobile_no'];

                $detail['checkin_date'] = $request->checkin_date;

                $detail['checkout_date'] = $request->checkout_date;



                if($guest['isFileUpload']){

                    $temp_file = $guest['id_proof_img'];

                    $path = 'public/';

                    $oldpath =  $path."temp_images/".$temp_file;

                    $storingPath = $path."guest_idproof/".$temp_file;

                    Storage::move($oldpath, $storingPath);

                    $detail['id_proof_img'] = $guest['id_proof_img'];

                }

                if(empty($guestDetail)){

                    BookingGuestId::create($detail);

                }

                else{

                    BookingGuestId::where('id', $guestDetail->id)->update($detail);

                }

            }

            return response()->json([

                'status' => true,

                'message'=> "Data saved successfully"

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



    public function bookingExport(Request $request) {

        return Excel::download(new BookingExport($request->all()), 'bookings.xlsx');

    }





    public function getBookingEnquiry(){



        try{

            $list = BookingEnquiry::with(['location', 'property'])->get();

            return response()->json([

                'status'=>true,

                'data'=>$list,

                'message' => 'Booking Enquiry Listed Successfully.'

            ], 200);

        }

        catch(Exception $e){

            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ], 500);

        }

    }



    public function downloadInvoice($id) {

        set_time_limit(0);

        //return view('frontend.invoice');

        $pdf = Pdf::loadView('frontend.invoice');

        return $pdf->stream();

    }

}

