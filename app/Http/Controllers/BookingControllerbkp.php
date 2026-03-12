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


class BookingController extends Controller{

    public function index(Request $request) {

        $arrivalDate = Carbon::createFromFormat('jS M', $request->arrival_date)->format('Y-m-d');
        $departureDate = Carbon::createFromFormat('jS M', $request->departure_date)->format('Y-m-d');
        $destination = TblLocation::where('location_name', $request->destination)->first();

        $search_parameters = array('destination'=>$request->destination, 'arrival_date'=>$request->arrival_date, 'departure_date'=>$request->departure_date, 'age_18_plus'=>$request->age_18_plus, 'age_6_17'=>$request->age_6_17, 'under_5'=>$request->under_5, 'total_guests'=>(int)$request->age_18_plus + (int)$request->age_6_17 + (int)$request->under_5, 'arrivalDate'=>$arrivalDate, 'departureDate'=>$departureDate, 'location_id'=>$destination->id);
        session(['search_parameters'=> $search_parameters]);

        $home_banner = TblHomeBanner::where('status', 1)->whereNull('deleted_at')->orderBy('position', 'asc')->get();
        $diffrences = TblOurDifference::where('status', 1)->whereNull('deleted_at')->orderBy('position', 'asc')->get();
        $special_invitation = TblSpecialInvitation::where('status', 1)->whereNull('deleted_at')->orderBy('position', 'asc')->get();

        $locations = TblLocation::where('status', 1)->whereNull('deleted_at')->whereNull('deleted_at')->get();
        $second_home = TblSecondHome::where('status', 1)->whereNull('deleted_at')->get();
        $recent_blog = TblBlog::where('status', 1)
            ->whereNull('deleted_at')
            ->orderByDesc('created_at')
            ->get();
        // Iterate over each testimonial to fetch the home name
        $testimonials = TblTestimonial::leftJoin('tbl_homes', 'tbl_testimonials.home_name', '=', 'tbl_homes.id')
        ->select('tbl_testimonials.*', 'tbl_homes.home_name as home_name', 'tbl_homes.location as location')
        ->where('tbl_testimonials.status', 1)
        ->whereNull('tbl_testimonials.deleted_at')
        ->orderBy('tbl_testimonials.position', 'asc')
        ->get();

        $guests = $request->age_18_plus + $request->age_6_17 + $request->under_5;
        // ***************  if price is empty for any property then exclude these property from final data
        $properties = propertyList($search_parameters);
        $guestOptions = guestOptions();
        return view('frontend.properties', compact( 'properties', 'home_banner', 'locations', 'diffrences', 'special_invitation', 'second_home', 'recent_blog', 'testimonials', 'guestOptions'));

    }


    public function filter_booking(Request $request){

        $home_banner = TblHomeBanner::where('status', 1)->whereNull('deleted_at')->get();
        $locations = TblLocation::where('status', 1)->whereNull('deleted_at')->get();
        $diffrences = TblOurDifference::where('status', 1)->whereNull('deleted_at')->get();
        $special_invitation = TblSpecialInvitation::where('status', 1)
        ->whereNull('deleted_at')
        ->orderBy('position', 'asc')
        ->get();
        $second_home = TblSecondHome::where('status', 1)->whereNull('deleted_at')->get();
        $recent_blog = TblBlog::where('status', 1)
            ->whereNull('deleted_at')
            ->orderByDesc('created_at')
            ->get();
        // Iterate over each testimonial to fetch the home name
        $testimonials = TblTestimonial::leftJoin('tbl_homes', 'tbl_testimonials.home_name', '=', 'tbl_homes.id')
            ->select('tbl_testimonials.*', 'tbl_homes.home_name as home_name','tbl_homes.location as location' )
            ->where('tbl_testimonials.status', 1)
            ->whereNull('tbl_testimonials.deleted_at')
            ->get();
        $guestOptions  = array(
            0=>array(
                'name'=>'age_18_plus',
                'title'=>'Adults',
                'sub_title'=>'Ages 18+',
                'count'=>0
            ),
            1=>array(
                'name'=>'age_6_17',
                'title'=>'Children',
                'sub_title'=>'Ages 6 -17',
                'count'=>0
            ),
            2=>array(
                'name'=>'under_5',
                'title'=>'Infants',
                'sub_title'=>'Under 5',
                'count'=>0
            )
        );
        $guests = $request->age_18_plus + $request->age_6_17 + $request->under_5;
        $propertiesQuery = TblHome::with(['images', 'price']);
        // Check if pets_friendly key exists in the request
        if ($request->has('pets_friendly')) {
            $propertiesQuery->where('pet_friendly', 1);
        }
        $properties = $propertiesQuery->get();
        // If pets_friendly key doesn't exist in the request, set $properties to an empty collection
        if (!$request->has('pets_friendly')) {
            $properties = collect();
        }
        return view('frontend.properties', compact('properties','home_banner', 'locations', 'diffrences', 'special_invitation', 'second_home', 'recent_blog', 'testimonials', 'guestOptions'));
    }

    public function property_details($slug) {
        // Fetch property details from TblHome modal where tbl_home.id = $id
        $property = TblHome::with(['imagesVideos', 'homeFeatures', 'homeReviews'])->where('url_key', $slug)->first();
        // If property is not found, you may want to handle this case based on your application logic
        if (!$property) {
            abort(404); // or return a view with a message indicating that the property was not found
        }
        // Load the view and pass the property details
        $propertyUnavailableDates = DB::table('ru_property_availabilities')->where('ru_property_id', $property->ru_property_id)->where('is_available', 'no')->get()->pluck('availability_date')->toArray();
        $propertyAailableDates = DB::table('ru_property_availabilities')->where('ru_property_id', $property->ru_property_id)->where('is_available', 'yes')->where('availability_date', '>=', date('Y-m-d'))->get()->pluck('availability_date')->toArray();
        $checkInDate = date('Y-m-d');
        $checkOutDate = date('Y-m-d');
        $age_18_plus_count = 1;
        $age_6_17_count = 0;
        $under_5_count = 0;
        $total_guest_count = 1;
        $no_of_nights = 1;

        $no_of_nights = 1;
        $no_of_nights = 1;
        $total_price = 0;
        
        $xmlReqForPropertyPrice = "<Pull_ListPropertyPrices_RQ>
            <Authentication>
                <UserName>".config('ru.RU_USER_NAME')."</UserName>
                <Password>".config('ru.RU_PASSWORD')."</Password>
            </Authentication>
            <PropertyID>".$property->ru_property_id."</PropertyID>
            <DateFrom>".$checkInDate."</DateFrom>
            <DateTo>".$checkOutDate."</DateTo>
        </Pull_ListPropertyPrices_RQ>";
        $ruPropertyPriceResponse = MasterHelper::makeXmlRequest($xmlReqForPropertyPrice);
               
        if($ruPropertyPriceResponse){
            if(isset($ruPropertyPriceResponse['data']['Prices'])){
                if(isset($ruPropertyPriceResponse['data']['Prices']['Season'])){
                    if(isset($ruPropertyPriceResponse['data']['Prices']['Season']['Price'])){
                         $total_price = $ruPropertyPriceResponse['data']['Prices']['Season']['Price'];
                    }
                }
            }
        }
        $property->cprice = (object)array('price'=>$total_price);

        if(session()->has('search_parameters')){
            $checkInDate = Carbon::createFromFormat('jS M', session('search_parameters')['arrival_date'])->format('d M Y');
            $checkOutDate = Carbon::createFromFormat('jS M', session('search_parameters')['departure_date'])->format('d M Y');
            $age_18_plus_count = session('search_parameters')['age_18_plus'];
            $age_6_17_count = session('search_parameters')['age_6_17'];
            $under_5_count = session('search_parameters')['under_5'];
            $total_guest_count = session('search_parameters')['total_guests'];
            $day = MasterHelper::getDateDifference($checkInDate, $checkOutDate);
            $no_of_nights = (int)$day;
            $total_price = $total_price*$no_of_nights;
        }
        else{
            foreach($propertyAailableDates as $propertyAailableDateKey=>$propertyAailableDate){
                $day = MasterHelper::getDateDifference($propertyAailableDate, $propertyAailableDates[$propertyAailableDateKey + 1]);
                if($day == 1){
                    $checkInDate =  date("d M Y", strtotime($propertyAailableDate));
                    $checkOutDate = date("d M Y", strtotime($propertyAailableDates[$propertyAailableDateKey + 1]));
                    break;
                }
            }
        }

        $guestOptions  = array(
            0=>array(
                'name'=>'age_18_plus',
                'title'=>'Adults',
                'sub_title'=>'Ages 18+',
                'count'=>$age_18_plus_count,
                'min'=>1,
                'max'=>$property->maximum_number_of_guests
            ),
            1=>array(
                'name'=>'age_6_17',
                'title'=>'Children',
                'sub_title'=>'Ages 6 -17',
                'count'=>$age_6_17_count,
                'min'=>0,
                'max'=>$property->maximum_number_of_guests
            ),
            2=>array(
                'name'=>'under_5',
                'title'=>'Infants',
                'sub_title'=>'Under 5',
                'count'=>$under_5_count,
                'min'=>0,
                'max'=>$property->maximum_number_of_guests
            )
        );
        return view('frontend.property_details', compact('property', 'guestOptions', 'propertyUnavailableDates', 'checkInDate', 'checkOutDate', 'total_guest_count', 'no_of_nights', 'total_price'));
    }


    public function customerPropertyBook(Request $request){

        $properties = TblHome::with(['imagesVideos', 'cprice', 'homeFeatures', 'homeReviews'])->where('id', $request->id)->first();
        // If property is not found, you may want to handle this case based on your application logic
        $bookingInfo = $request->all();

        $propertyBookingDetail = BookingQuotationProperty::query()
        ->when($request->bookingPropertyId, function ($query) use ($request) {
            return $query->where('id', $request->bookingPropertyId);
        })->with(['bookingQuotationDetail', 'propertyDetail'])->first();

        return view('frontend.book-property', compact('properties', 'bookingInfo', 'propertyBookingDetail'));
    }


    public function customerPropertyBookFormPost(Request $request){
        $rules = array();
        $rules['first_name'] = 'required';
        $rules['last_name'] = 'required';
        $rules['phone_number'] = 'required';
        $rules['email'] = 'required';
        $rules['state'] = 'required';
        $rules['city'] = 'required';
        if(isset($request->company_info)){
            $rules['company_name'] = 'required';
            $rules['gst_no'] = 'required';
            $rules['company_state'] = 'required';
            $rules['company_city'] = 'required';
        }
        $validated = $request->validate($rules);
    }


    public function customerEnquiry(Request $request){
        $rules = array();
        $rules['enquiry_person_name'] = 'required||regex:/^[\pL\s]+$/u|min:3';
        $rules['enquiry_person_mobile'] = 'required|numeric|digits:10';
        $rules['enquiry_person_email'] = 'required|email';
        $rules['enquiry_person_message'] = 'required';
        $validator = $request->validate($rules);

        $enquiryDetail = array();
        $enquiryDetail['location_id'] = $request->location_id;
        $enquiryDetail['property_id'] = $request->property_id;
        $enquiryDetail['no_of_guest'] = $request->total_guest;
        $enquiryDetail['no_of_night'] = $request->no_of_nights;
        $enquiryDetail['name'] = $request->enquiry_person_name;
        $enquiryDetail['phone_no'] = $request->enquiry_person_mobile;
        $enquiryDetail['email'] = $request->enquiry_person_email;
        $enquiryDetail['enquiry_message'] = $request->enquiry_person_message;
        $enquiryDetail['total_amount'] = (integer)(str_replace(",", "", $request->total_price));
        $enquiryDetail['checkin_date'] = $request->checkin_date;
        $enquiryDetail['checkout_date'] = $request->checkout_date;

        BookingEnquiry::create($enquiryDetail);

        return response()->json(['status'=>true, 'errors'=>'', 'message'=>'Thank you for your query. We will get back to you soon.']);
    }
}
