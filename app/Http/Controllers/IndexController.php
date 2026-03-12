<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblTestimonial;
use Livewire\Component;
use App\Models\TblLocation;
use App\Models\TblAmenities;
use App\Models\TblOurDifference;
use App\Models\TblSpecialInvitation;
use App\Models\TblHomeBanner;
use App\Models\HomeFooterBanner;
use App\Models\TblSecondHome;
use App\Models\TblBlog;
use App\Models\TblJoinOurNetworkIntro;
use App\Models\TblJoinOurNetworkFaqs;
use App\Models\TblAboutUs;
use App\Models\TblTeam;
use App\Models\TBGuest;
use App\Models\TblFaq;
use App\Models\TblTag;
use App\Models\TblHomeTags;
use App\Models\TblHome;
use App\Models\DiscountCouponCodeMapping;
use App\Models\RuPropertyAvailability;
use App\helper\MasterHelper;
use Illuminate\Support\Str;
use App\Models\TblHomeReview;
use App\Models\RuPropertyPrice;
use App\Http\Controllers\MinStayController;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\SubscribeWebsite;
use App\Models\User;
use App\Models\TblArea;
use DateTime;
use DB;

class IndexController extends Controller{


    public function index(Request $request){
        session()->forget([
            'city_slug_name',
            'all_total_guests',
            'checkin_date',
            'checkout_date',
            'city_id',
            'tot_guest',
            'adultsCount',
            'childrenCount',
            'petsCount',
            'bookingDetail',
            'slug_uri',
        ]);
        $guestOptions = guestOptions();
        $data_amenities = TblAmenities::where('status', 1)->whereNull('deleted_at')->get();
        $home_banner = TblHomeBanner::where('status', 1)
        ->whereNull('deleted_at')
        ->get();
        $guestCount = 1;
        
        
       // $onTopPropertyArray = TblHome::with(['price', 'images', 'ImportantInformation.iconImage', 'tags'])->where('status', 1)->where('show_on_home', 1)->get();
       
       $onTopPropertyArray = TblHome::with([
            'price',
            'images',
            'ImportantInformation.iconImage',
            'tags'
        ])->where('status', 1)
          ->where('show_on_home', 1)
          ->whereHas('propertyAvailabilities', function ($query) {
              $query->where('is_available', '!=', 'no')->where('availability_date', '>', date('Y-m-d') );
          })
          ->get();
       
       
        $excludedIds = $onTopPropertyArray->pluck('id')->toArray();
        
        
        // $locations = TblLocation::with(['showProprtiesOnHomePage' => function ($query) use ($excludedIds) {
        //     $query->where('show_on_home', 1)->where('status', 1);
        // }])->where('status', 1)->where('show_on_location_page', 1)->get();
        
        
        $locations = TblLocation::with([
            'showProprtiesOnHomePage' => function ($query) use ($excludedIds) {
                $query->where('show_on_home', 1)
                      ->where('status', 1)
                      ->whereHas('propertyAvailabilities', function ($query) {
                          $query->where('is_available', '!=', 'no')
                                ->where('availability_date', '>', date('Y-m-d'));
                      });
            }
        ])->where('status', 1)
          ->where('show_on_location_page', 1)
          ->get();
        
        
        
        $tag_data = TblTag::get();
        
        $location_data = TblLocation::with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')->get();
       
        return view('websitefrontend.index', [ 
        'onTopPropertyArray' => $onTopPropertyArray,
        'locations' => $locations,
        'tag_data' => $tag_data,
        'home_banner' => $home_banner, 'data_amenities' => $data_amenities]);
    }


    public function seeAllPropertyData(Request $request){
     
        $guestCount = 1;
       // $onTopPropertyIdArray = TblHome::where('show_on_home', 1)->where('status', 1)->get()->pluck('id')->toArray();
 
 
      $onTopPropertyIdArray = TblHome::where('status', 1)
        ->whereHas('propertyAvailabilities', function ($query) {
            $query->where('is_available', '!=', 'no')
                  ->where('availability_date', '>', date('Y-m-d'));
        })
        ->pluck('id') 
        ->toArray();
 
 
 
 
        $AllPropertyArray = propertyListByLocation($onTopPropertyIdArray, $guestCount);
        shuffle($AllPropertyArray);
        $perPage = 12;
        $currentPage = $request->get('page', 1);
        $currentPageItems = array_slice($AllPropertyArray, ($currentPage - 1) * $perPage, $perPage);
        
        $properties = new LengthAwarePaginator(
            $currentPageItems,
            count($AllPropertyArray),
            $perPage,
            $currentPage,
            ['path' => url()->current()]
        );

        $tag_data = TblTag::get();

        return view('websitefrontend.property.see-all-property', 
            compact('properties','tag_data'));
    }

    
     public function TagPropertyList(Request $request, $tag_name){

        $getTag = TblTag::where('tags_name', $tag_name)->first();
        
        $tagIds = TblHomeTags::where('tags_id', $getTag->id)->get()->pluck('home_id')->toArray();

        $guestCount = 1;
       // $onTopPropertyIdArray = TblHome::where('status', 1)->get()->pluck('id')->toArray();
        
        
        $onTopPropertyIdArray = TblHome::where('status', 1)
        ->whereHas('propertyAvailabilities', function ($query) {
            $query->where('is_available', '!=', 'no')
                  ->where('availability_date', '>', date('Y-m-d'));
        })
        ->pluck('id') 
        ->toArray();
        
        
        $AllPropertyArray = collect(propertyListByLocation($onTopPropertyIdArray, $guestCount));

        $AllPropertyArray = $AllPropertyArray->whereIn('id', $tagIds);

        $finalArray = array();
        foreach($AllPropertyArray as $value){
            array_push($finalArray, $value);
        }
        shuffle($finalArray);
        
        $perPage = 12;
        $currentPage = $request->get('page', 1);
        $currentPageItems = array_slice($finalArray, ($currentPage - 1) * $perPage, $perPage);
        
        $tag_data = TblTag::get();
        
        $properties = new LengthAwarePaginator(
            $currentPageItems,
            count($finalArray),
            $perPage,
            $currentPage,
            ['path' => url()->current()]
        );

        return view('websitefrontend.property.tag-property-list', 
            compact('properties','getTag', 'tag_data'));
    }
    
    public function AllPropertyData(Request $request){
        $guestCount = 1;
        
        //$onTopPropertyIdArray = TblHome::where('status', 1)->get()->pluck('id')->toArray();
        
        $onTopPropertyIdArray = TblHome::where('status', 1)
        ->whereHas('propertyAvailabilities', function ($query) {
            $query->where('is_available', '!=', 'no')
                  ->where('availability_date', '>', date('Y-m-d'));
        })
        ->pluck('id') // Fetch IDs directly
        ->toArray();
        
        $AllPropertyArray = propertyListByLocation($onTopPropertyIdArray, $guestCount);
        
        shuffle($AllPropertyArray);
        
        $perPage = 12;
        $currentPage = $request->get('page', 1);
        $currentPageItems = array_slice($AllPropertyArray, ($currentPage - 1) * $perPage, $perPage);
        $properties = new LengthAwarePaginator(
            $currentPageItems,
            count($AllPropertyArray),
            $perPage,
            $currentPage,
            ['path' => url()->current()]
        );
      
        $tag_data = TblTag::get();
        
        return view('websitefrontend.property.all-property', 
        compact('properties','tag_data'));
    }
    
    
    
    //  public function locationAllProperty(Request $request, $slug_location){
    //     $guestCount = 1;


    //     $location = TblLocation::where('slug_name', $slug_location)->first();
    //   // $onTopPropertyIdArray = TblHome::where('location_id', $location->id)->where('status', 1)->get()->pluck('id')->toArray();
        
    //     $onTopPropertyIdArray = TblHome::where('location_id', $location->id)->where('status', 1)
    //   ->whereHas('propertyAvailabilities', function ($query) {
    //       $query->where('is_available', '!=', 'no')
    //             ->where('availability_date', '>', date('Y-m-d'));
    //   })
    //   ->pluck('id') // Fetch IDs directly
    //   ->toArray();
        
        
    //     $AllPropertyArray = propertyListByLocation($onTopPropertyIdArray, $guestCount);
    //   /// propertyListByLocationSlug
    //     $perPage = 12;
    //     $currentPage = $request->get('page', 1);
    //     $currentPageItems = array_slice($AllPropertyArray, ($currentPage - 1) * $perPage, $perPage);
        
    //     $properties = new LengthAwarePaginator(
    //         $currentPageItems,
    //         count($AllPropertyArray),
    //         $perPage,
    //         $currentPage,
    //         ['path' => url()->current()]
    //     );

    //   //  dd($location_data['properties']);
    //     return view('websitefrontend.property.location-all-property', 
    //     compact('properties', 'location'));
    // }
    
    
    public function locationAllProperty(Request $request)
{
    $guestCount = 1;
    $location = TblLocation::where('slug_name', $request->slug_location)->first();
    $areas = TblArea::where('status', 1)->where('location_id', $location->id)->get();
    $selectedAreas = explode(',', $request->input('areas'));
    
    $areasId = TblArea::whereIn('area_name', $selectedAreas)->get()->pluck('id')->toArray();
    
    $query = TblHome::where('location_id', $location->id)->where('status', 1);
    
    if ($request->has('areas')) {
        $query->whereIn('area_id', $areasId);
    }
    
    $onTopPropertyIdArray = $query->whereHas('propertyAvailabilities', function ($query) {
        $query->where('is_available', '!=', 'no')
              ->where('availability_date', '>', date('Y-m-d'));
    })->pluck('id')->toArray();
    
    $AllPropertyArray = propertyListByLocation($onTopPropertyIdArray, $guestCount);
    $total = count($AllPropertyArray);

    $perPage = 12;
    $currentPage = $request->get('page', 1);
    $currentPageItems = array_slice($AllPropertyArray, ($currentPage - 1) * $perPage, $perPage);
    
    $properties = new LengthAwarePaginator(
        $currentPageItems,
        count($AllPropertyArray),
        $perPage,
        $currentPage,
        ['path' => url()->current()]
    );
    
    $propertyCount = count($properties);
    
    $tag_data = TblTag::get();
    
    if ($request->ajax()) {
        return response()->json([
            'properties' => view('websitefrontend.property.ajax-filter-property-loc', compact('properties','propertyCount','total'))->render(),
            'total' => $total,
            'propertyCount' => $propertyCount,
            'currentPage' => $properties->currentPage(),
            'nextPage' => $properties->currentPage() < $properties->lastPage() ? $properties->currentPage() + 1 : null,
            'lastPage' => $properties->lastPage(),
        ]);
    }
    
    return view('websitefrontend.property.location-all-property', compact('properties', 'location', 'areas','propertyCount','total', 'tag_data'));
}
    
    public function indexNew(Request $request){
        $guestCount = 1;
        $onTopPropertyIdArray = TblHome::where('status', 1)->where('show_on_home', 1)->get()->pluck('id')->toArray();
        $onTopPropertyArray = propertyListByLocation($onTopPropertyIdArray, $guestCount);
        $locations = TblLocation::with('properties')->where('status', 1)->get();
        foreach($locations as $locationKey=>$location){
            $locationPropertyIds = $location->properties->whereNotIn('id', $onTopPropertyIdArray)->take('5')->pluck('id')->toArray();
            $propertyList = propertyListByLocation($onTopPropertyIdArray, $locationPropertyIds);
            $locations[$locationKey]['propertyList'] = $propertyList;
        }
        dd($onTopPropertyArray, $locations);
    }




    public function searchCities(Request $request){
        $request->validate([
            'query' => 'nullable|string|max:255',
        ]);
        $query = $request->input('query');
        $mainQuery = TblLocation::with('property.homeImageVideo')
            ->where('tbl_location.status', 1)
            ->whereNull('tbl_location.deleted_at');
        if ($query) {
            $mainQuery->where('location_name', 'LIKE', '%' . $query . '%');
        }
        $locations = $mainQuery->get();
        return response()->json($locations);
    }


    public function showProperty(Request $request, $id){
        $mainQuery = TblLocation::where('id', $id)->with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')
        ->get();
    
       $data_amenities = TblAmenities::where('status', 1)->whereNull('deleted_at')->get();
        return view('websitefrontend.index', ['pagename' => 'index.php', 'mainQuery' => $mainQuery , 'data_amenities' => $data_amenities]);
    }

    public function seeAllProperty(Request $request, $location_id){
        
        $location_data = TblLocation::with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')->get();
        
        $mainQuery = TblLocation::where('id', $location_id)->with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')
        ->first();
        $home_footer_banners = HomeFooterBanner::get(); 
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
            $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
            return $home_footer_banner;
        });
        return view('websitefrontend.property.see-all', ['pagename' => 'index.php', 'home_footer_banners' => $home_footer_banners, 'location_data'=> $location_data, 'mainQuery' => $mainQuery ]);
    }


    public function fetchProperties(Request $request){
        $mainQuery = TblLocation::with('property.homeImageVideo')->get();
        $html = view('websitefrontend.property.item', ['mainQuery' => $mainQuery])->render();
        return response()->json(['html' => $html]);
    }

    public function propertyDetail(Request $request,$slug){
        $property = TblHome::with(['imagesVideos', 'ImportantInformation.iconImage', 'tags', 'homeFeatures', 'homeReviews', 'additionalCharge', 'homeAmenities'])->where('url_key', $slug)->first();
        if (!$property) {
            abort(404);
        }
        $minStayController = new MinStayController();
        $minStayArray = $minStayController->syncMinStayFromTo(date('Y-m-d'), $property->id);

        $checkInDate = date('Y-m-d');
        $propertyCheckInDate = DB::table('ru_property_availabilities')->where('ru_property_id', $property->ru_property_id)->where('is_available', 'yes')->where('availability_date', '>=', date('Y-m-d'))->orderBy('availability_date', 'asc')->first();
        $propertyUnavailableDates = DB::table('ru_property_availabilities')->where('ru_property_id', $property->ru_property_id)->where('is_available', 'no')->get()->pluck('availability_date')->toArray();
        if(isset($propertyCheckInDate->availability_date)){
            $checkInDate =  $propertyCheckInDate->availability_date;
        }
        $checkOutDate  =  date('Y-m-d', strtotime($checkInDate. '+1 days'));
        

        $importantInformation = [
            'House Rules' => $property->ImportantInformation->where('type_option', 'House Rules'),
            'Safety & Property' => $property->ImportantInformation->where('type_option', 'Safety & Property'),
            'Cancellation Policy' => $property->ImportantInformation->where('type_option', 'Cancellation Policy'),
        ];
        $iconMap = [
            'House Rules' => 'icon-house-rules',
            'Safety & Property' => 'icon-home',
            'Cancellation Policy' => 'icon-cancellation-policy',
        ];
      
        $bookingDetail = NULL;

        $adult = 1;
        $child = 0;
        $pet = 0;



        



       /*  if(session()->has('bookingDetail')){
            $bookingDetail = session('bookingDetail');
            $adult = $bookingDetail['adults'];
            $child = $bookingDetail['children'];
            $pet = $bookingDetail['pets'];
            $checkInDate = $bookingDetail['checkin_date'];
            $checkOutDate = $bookingDetail['checkout_date'];
        }

        if(session()->has('adultsCount')){
            $adult = session('adultsCount');
        }
        if(session()->has('childrenCount')){
            $child = session('childrenCount');
        }
        if(session()->has('petsCount')){
            $pet = session('petsCount');
        }
        if(session()->has('checkin_date')){
            $checkInDate = session('checkin_date');
        }
        if(session()->has('checkout_date')){
            $checkOutDate = session('checkout_date');
        } */

        $city_slug_name = $slug = $request->input('city_slug_name');
        $city_id = $request->input('city_id');
        $tot_guest = $request->input('tot_guest');
        $all_total_guests = $request->input('all_total_guests');
        $checkin_date = $request->input('checkin_date');
        $checkout_date = $request->input('checkout_date');
        $adultsCount = $request->input('adultsCount', 1);
        $childrenCount = $request->input('childrenCount', 0);
        $petsCount = $request->input('petsCount', 0);
        $guestCount = $adultsCount + $childrenCount;

        // $checkInDate = $checkin_date;
        // $checkOutDate = $checkout_date;
        // $adult = $adultsCount;  
        // $child = $childrenCount;  
        // $pet = $petsCount;

        if(session()->has('bookingDetail') && $request->has('type_booking')){
            $bookingDetail = session('bookingDetail');
            $adult = $bookingDetail['adults'];
            $child = $bookingDetail['children'];
            $pet = $bookingDetail['pets'];
            $checkInDate = $bookingDetail['checkin_date'];
            $checkOutDate = $bookingDetail['checkout_date'];
        }
        else{
            
            if($request->has('adultsCount') && !empty($request->input('adultsCount'))){
                $adult = $request->input('adultsCount');
            }
            if($request->has('childrenCount') && !empty($request->input('childrenCount'))){
                $child = $request->input('childrenCount');
            }
            if($request->has('petsCount') && !empty($request->input('petsCount'))){
                $pet = $request->input('petsCount');
            }
            if($request->has('checkin_date') && !empty($request->input('checkin_date'))){
                $checkInDate = $request->input('checkin_date');
            }
            if($request->has('checkout_date') && !empty($request->input('checkout_date'))){
                $checkOutDate = $request->input('checkout_date');
            }
        }
        session()->forget([
            'bookingDetail',
        ]);

        $guest_data = TBGuest::get();
        $totGuest = 1;
      
         if($bookingDetail){
            $checkInD = date('jS M', strtotime($bookingDetail['checkin_date']));
            $checkOutD = date('jS M', strtotime($bookingDetail['checkout_date']));
            foreach($guest_data as $gkey=>$guest){
                if($gkey==0){
                    $guest_data[$gkey]['count'] = $adult;
                    $totGuest = $totGuest + $adult;
                }
                elseif($gkey==1){
                    $guest_data[$gkey]['count'] = $child;
                    $totGuest = $totGuest + $child;
                }
                elseif($gkey==2){
                    $guest_data[$gkey]['count'] = $pet;
                }
            }
        } 
        $noOfGuest = $totGuest;
        $no_of_nights = (integer)MasterHelper::getDateDifference($checkInDate, $checkOutDate);
        return view('websitefrontend.property.property-detail', 
                compact('property', 'importantInformation', 'minStayArray', 'noOfGuest', 
                'adult','child','pet', 
                'checkInDate', 'checkOutDate', 
                'propertyUnavailableDates', 'iconMap', 
                'guest_data', 'bookingDetail', 
                'totGuest', 'no_of_nights',
                /* header calender */
                'city_slug_name','city_id',
                'tot_guest','checkin_date',
                'checkout_date','adultsCount',
                'childrenCount','petsCount',
                'guestCount','all_total_guests'
        ));
    }

    public function PropertyPriceFilter(Request $request){
        try {
            $property = TblHome::with(['imagesVideos', 'ImportantInformation.iconImage', 'tags', 'homeFeatures', 'homeReviews', 'additionalCharge', 'homeAmenities'])->where('ru_property_id', $request->propertyId)->first();
        
            $noOfGuest =  $request->tot_guest;
            $no_of_nights = $request->tot_no_of_days;
            $checkInDate = $request->checkin_date;
            $checkOutDate = $request->checkout_date;

            $price = RuPropertyPrice::where('ru_property_id', $property->ru_property_id)->whereBetween('price_date', [date('Y-m-d', strtotime($checkInDate)), date('Y-m-d', strtotime(date('Y-m-d', strtotime($checkOutDate)). '-1 days'))])->sum('price');
            

            if($price ==0){
                $xmlReqForPropertyPrice = "<Pull_ListPropertyPrices_RQ>
                    <Authentication>
                        <UserName>".config('ru.RU_USER_NAME')."</UserName>
                        <Password>".config('ru.RU_PASSWORD')."</Password>
                    </Authentication>
                    <PropertyID>".$property->ru_property_id."</PropertyID>
                    <DateFrom>".date('Y-m-d', strtotime($checkInDate))."</DateFrom>
                    <DateTo>".date('Y-m-d', strtotime(date('Y-m-d', strtotime($checkOutDate)). '-1 days'))."</DateTo>
                </Pull_ListPropertyPrices_RQ>";
                $ruPropertyPriceResponse = MasterHelper::makeXmlRequest($xmlReqForPropertyPrice);
                $priceListDateWise = $ruPropertyPriceResponse['data']['Prices']['Season'];
                if(date('Y-m-d', strtotime(date('Y-m-d', strtotime($checkOutDate)). '-1 days')) == date('Y-m-d', strtotime($checkInDate))){
                    $price  = $base_price =  $priceListDateWise['Price'];
                }
                else{
                    foreach($priceListDateWise as $key=>$value){
                        $price = $base_price= $price + $value['Price'];
                    }
                }
            }
            $base_price = $price;
            $price_per_night =  $price/$no_of_nights;
            $base_price =  $base_price/$no_of_nights;
          
            if(setting()->website_markup){   
                $price_per_night = $price_per_night +  ($price_per_night*setting()->website_markup)/100;
            }
            $no_of_nights = (integer)MasterHelper::getDateDifference($checkInDate, $checkOutDate);

            
            
            $price = $base_price =   $base_price_with_other_charges = $price_per_night*$no_of_nights;

            $extra_guest_charge = 0;
        
            if($noOfGuest >$property->guests_included && $noOfGuest <= $property->maximum_number_of_guests){
                if($property->maximum_number_of_guests == $noOfGuest){
                    $extra_no_of_guest = $property->maximum_number_of_guests - $property->guests_included;
                }
                else{
                    $extra_no_of_guest = $property->maximum_number_of_guests - $noOfGuest;
                }
                $extra_guest_charge = $extra_no_of_guest*$property->extra_guest_charges*$no_of_nights;
                $price = $price + $extra_guest_charge;
                $base_price_with_other_charges = $base_price_with_other_charges + $extra_guest_charge;
            }
            
            $tax = 5;
            $total_additional_charges =0;
            $additionalCharges = array();
          
            if($property->additionalCharge){
                foreach($property->additionalCharge as $akey=>$avalue){
                    if($avalue->type_option=='Per_Night'){
                        
                        $price =  $price + $avalue->price*$no_of_nights;
                        $total_additional_charges =  $total_additional_charges + $avalue->price*$no_of_nights;
                        $property->additionalCharge[$akey]->final_additional_charge = $avalue->price*$no_of_nights;
                    }
                    else{
                        $price =  $price + $avalue->price;
                        $total_additional_charges =  $total_additional_charges + $avalue->price;
                        $property->additionalCharge[$akey]->final_additional_charge = $avalue->price*$no_of_nights;
                    }
                }
                $additionalCharges = $property->additionalCharge;
            }
            
            $getAppliedGst  = getAppliedGst($price_per_night);
            if($getAppliedGst){
                $precentageAmount = ($price*$getAppliedGst->gst_percentage)/100;
                $tax_amount = $precentageAmount;
                $tax = $getAppliedGst->gst_percentage;
                $price = $tax_amount + $price;
            }
            
            $total_price_multiple = $price_per_night * $request->tot_no_of_days;
            
            $total_pet_charge = 0;
            if($property->per_pet_charge && $request->pets >0){
                $total_pet_charge  = $request->pets * $property->per_pet_charge;
                $price =  $price + $total_pet_charge;
            }
            
            return response()->json([
                'status' => true,
                'data' => array('base_price'=>round($base_price), 'extra_guest_charge'=>round($property->extra_guest_charges), 'total_extra_guest_charge'=>round($extra_guest_charge), 'total_price'=>round($price), 'tax_amount'=>number_format(round($tax_amount)), 'tax'=>$tax, 'num_formatted_tot_price'=>number_format(round($price)), 
                
                'per_pet_charge'=>round($property->per_pet_charge),
                'total_pet_charge'=>round($total_pet_charge),
                'total_pet_count'=>$request->pets,
                
                'total_price_multiple'=>number_format(round($total_price_multiple)),
                'price_per_night'=>$price_per_night, 'price_per_night_num_formatted'=>number_format(round($price_per_night)), 'per_night_price'=>round($price_per_night), 'formatted_base_price'=>number_format(round($base_price)), 'formatted_total_taxable_amount'=>number_format(round($tax_amount)), 'additionalCharges'=>$additionalCharges, 'amountBeforeTax'=>round($base_price_with_other_charges), 
                'total_additional_charges'=>round($total_additional_charges), 'tax_amount'=>$tax_amount, 'tot'=>number_format(round($base_price_with_other_charges) + round($tax_amount) + $total_additional_charges)),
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

    public function BookingConfirmation(Request $request){

       // $slug = $request->input('slug');
       
        $bookingDetail = session('bookingDetail');
        //dd($bookingDetail['slug']);
        $slug = $bookingDetail['slug'];
        $guestCount = (integer)$bookingDetail['adults'] + (integer)$bookingDetail['children'];
        $onTopPropertyIdArray = (array) $slug;
        $propertydata = propertyListByLocationSlug($onTopPropertyIdArray, $guestCount);
        $property  = $propertydata[0];
        
        

        $importantInformation = [
            'HouseRules' => $property->ImportantInformation->where('type_option', 'House Rules'),
            'SafetyProperty' => $property->ImportantInformation->where('type_option', 'Safety & Property'),
            'CancellationPolicy' => $property->ImportantInformation->where('type_option', 'Cancellation Policy'),
        ];
        
        $HouseRules = $property->ImportantInformation->where('type_option', 'House Rules');
        $CancellationPolicy = $property->ImportantInformation->where('type_option', 'Cancellation Policy');
        
        $userData = User::where('id', Auth::guard('users')->id())->first();

    
        return view('websitefrontend.property.Booking-confirmation', compact('property', 'bookingDetail', 
        'importantInformation', 
        'slug', 'HouseRules',
         'CancellationPolicy'
         ,'userData',
         /* header calender */
        //  'city_slug_name','city_id',
        //  'tot_guest','checkin_date',
        //  'checkout_date','adultsCount',
        //  'childrenCount','petsCount',
        //  'guestCount','all_total_guests'
        
        
        ));
        
    }




    public function locationProperty(Request $request){
        $sessionData = [];
        if ($request->has('city_slug_name') && !empty($request->input('city_slug_name'))) {
            $sessionData['city_slug_name'] = $request->input('city_slug_name');
        }
        if ($request->has('all_total_guests') && !empty($request->input('all_total_guests'))) {
            $sessionData['all_total_guests'] = $request->input('all_total_guests');
        }
        if ($request->has('checkin_date') || !empty($request->input('checkin_date'))) {
            $sessionData['checkin_date'] = $request->input('checkin_date');
        }
        if ($request->has('checkout_date') || !empty($request->input('checkout_date'))) {
            $sessionData['checkout_date'] = $request->input('checkout_date');
        }
        if ($request->has('city_id') && !empty($request->input('city_id'))) {
            $sessionData['city_id'] = $request->input('city_id');
        }
        if ($request->has('tot_guest') && !empty($request->input('tot_guest'))) {
            $sessionData['tot_guest'] = $request->input('tot_guest');
        }
        if ($request->has('adultsCount') && !empty($request->input('adultsCount'))) {
            $sessionData['adultsCount'] = $request->input('adultsCount');
        }
        // if ($request->has('childrenCount') && !empty($request->input('childrenCount'))) {
        //     $sessionData['childrenCount'] = $request->input('childrenCount');
        // }
        // if ($request->has('petsCount') && !empty($request->input('petsCount'))) {
        //     $sessionData['petsCount'] = $request->input('petsCount');
        // }
        if ($request->has('childrenCount') && !empty($request->input('childrenCount')) || $request->input('childrenCount') ==0) {
            $sessionData['childrenCount'] = $request->input('childrenCount');
        }
        if ($request->has('petsCount') && !empty($request->input('petsCount')) || $request->input('petsCount') ==0) {
            $sessionData['petsCount'] = $request->input('petsCount');
        }
        if (!empty($sessionData)) {
            session($sessionData);  
        }
        return response()->json([
            'status' => true,
            'message' => 'Data saved successfully.'
        ], 200);
    }


//     public function PropertyList(Request $request, $slug=null){
//     $city_slug_name = $slug = $request->input('city_slug_name');
//     $city_id = $request->input('city_id');
//     $tot_guest = $request->input('tot_guest');
//     $all_total_guests = $request->input('all_total_guests');
//     $checkin_date = $request->input('checkin_date');
//     $checkout_date = $request->input('checkout_date');
//     $adultsCount = $request->input('adultsCount', 1);
//     $childrenCount = $request->input('childrenCount', 0);
//     $petsCount = $request->input('petsCount', 0);
//     $guestCount = $adultsCount + $childrenCount;
// //dd($slug);
//         $locations = TblLocation::where('location_name', $slug)->first();     


//         if($slug){
       
//           // $onTopPropertyIdArray = TblHome::where('location_id', $locations->id)->where('status', 1)->get()->pluck('id')->toArray();
            
//             $onTopPropertyIdArray = TblHome::where('location_id', $locations->id)->where('status', 1)
//               ->whereHas('propertyAvailabilities', function ($query) {
//                   $query->where('is_available', '!=', 'no')
//                         ->where('availability_date', '>', date('Y-m-d'));
//               })
//               ->pluck('id') 
//               ->toArray();
            
            
//         }
//         else{
//             //$onTopPropertyIdArray = TblHome::where('status', 1)->get()->pluck('id')->toArray();
            
//              $onTopPropertyIdArray = TblHome::where('status', 1)
//               ->whereHas('propertyAvailabilities', function ($query) {
//                   $query->where('is_available', '!=', 'no')
//                         ->where('availability_date', '>', date('Y-m-d'));
//               })
//               ->pluck('id') 
//               ->toArray();
            
//         }
//         if(($checkin_date === null)){

           
//             $AllPropertyArray = propertyListByBasedLocation($onTopPropertyIdArray, $guestCount);
//         }
//         else{
//             $checkin_date_formatted = DateTime::createFromFormat('jS M Y', $checkin_date)->format('Y-m-d');
//             $checkout_date_formatted = DateTime::createFromFormat('jS M Y', $checkout_date)->format('Y-m-d');

//             $search_parameters = array('arrivalDate'=>date('Y-m-d', strtotime($checkin_date_formatted)), 'departureDate'=>date('Y-m-d', strtotime($checkout_date_formatted)), 'guest_count'=>$guestCount, 'location_id'=>$city_id);
//             $AllPropertyArray = propertyList($search_parameters);
//         }
//         $perPage = 12;
//         $currentPage = $request->get('page', 1);
//         $currentPageItems = array_slice($AllPropertyArray, ($currentPage - 1) * $perPage, $perPage);
//         $properties = new LengthAwarePaginator(
//             $currentPageItems,
//             count($AllPropertyArray),
//             $perPage,
//             $currentPage,
//             ['path' => url()->current(), 'query' => $request->query()]
//         );


    


//     return view('websitefrontend.property.location-property',compact('properties','locations','city_slug_name','city_id','tot_guest','checkin_date','checkout_date','adultsCount','childrenCount','petsCount',
//     'guestCount','all_total_guests'));

//     }


public function PropertyList(Request $request, $slug=null)
    {
        // Get input parameters
        $city_slug_name = $slug = $request->input('city_slug_name');
        $city_id = $request->input('city_id');
        $tot_guest = $request->input('tot_guest');
        $all_total_guests = $request->input('all_total_guests');
        $checkin_date = $request->input('checkin_date');
        $checkout_date = $request->input('checkout_date');
        $adultsCount = $request->input('adultsCount', 1);
        $childrenCount = $request->input('childrenCount', 0);
        $petsCount = $request->input('petsCount', 0);
        $guestCount = $adultsCount + $childrenCount;
    
        // Get location and areas
        $locations = TblLocation::where('location_name', $slug)->first();
        $areas = TblArea::where('status', 1)->where('location_id', $locations->id)->get();
    
        // Process selected areas
        $selectedAreas = explode(',', $request->input('areas'));
        $areasId = TblArea::whereIn('area_name', $selectedAreas)->get()->pluck('id')->toArray();
    
        // Start building the query
        $query = TblHome::where('status', 1);
    
        // If location is provided, filter by location
        if ($slug) {
            $query->where('location_id', $locations->id);
        }
    
        // Filter properties by availability
        $query->whereHas('propertyAvailabilities', function ($query) {
            $query->where('is_available', '!=', 'no')
                  ->where('availability_date', '>', date('Y-m-d'));
        });
    
        // Apply area filters if provided
        if ($request->has('areas') && !empty($areasId)) {
            $query->whereIn('area_id', $areasId);
        }
    
        // Handle date-based filtering
        if ($checkin_date && $checkout_date) {
            $checkin_date_formatted = DateTime::createFromFormat('jS M Y', $checkin_date)->format('Y-m-d');
            $checkout_date_formatted = DateTime::createFromFormat('jS M Y', $checkout_date)->format('Y-m-d');
            $search_parameters = [
                'arrivalDate' => $checkin_date_formatted,
                'departureDate' => $checkout_date_formatted,
                'guest_count' => $guestCount,
                'location_id' => $city_id,
                'areasId' => $areasId,
            ];
            // Assume propertyList($search_parameters) fetches filtered properties
            $AllPropertyArray = propertyList($search_parameters);
        } else {
            // Fallback if no date filter is provided
            $AllPropertyArray = propertyListByBasedLocation($query->pluck('id')->toArray(), $guestCount);
        }
    
        // Pagination
        $total = count($AllPropertyArray);
        $perPage = 12;
        $currentPage = $request->get('page', 1);
        $currentPageItems = array_slice($AllPropertyArray, ($currentPage - 1) * $perPage, $perPage);
        
        // Create paginator
        $properties = new LengthAwarePaginator(
            $currentPageItems,
            $total,
            $perPage,
            $currentPage,
            ['path' => url()->current(), 'query' => $request->query()]
        );
    
        // AJAX response
        if ($request->ajax()) {
            return response()->json([
                'properties' => view('websitefrontend.property.ajax-filter-property', compact('properties', 'areas', 'locations', 'city_slug_name', 'city_id', 'tot_guest', 'checkin_date', 'checkout_date', 'adultsCount', 'childrenCount', 'petsCount', 'guestCount', 'all_total_guests'))->render(),
                'total' => $total,
                'currentPage' => $properties->currentPage(),
                'nextPage' => $properties->currentPage() < $properties->lastPage() ? $properties->currentPage() + 1 : null,
                'lastPage' => $properties->lastPage(),
            ]);
        }
    
        // Return the main view
        return view('websitefrontend.property.location-property', compact('properties', 'areas', 'locations', 'city_slug_name', 'city_id', 'tot_guest', 'checkin_date', 'checkout_date', 'adultsCount', 'childrenCount', 'petsCount', 'guestCount', 'all_total_guests'));
    }


    public function properties($slug){

        $checkInDate =  date('Y-m-d', strtotime(date('Y-m-d'). '+1 days'));
        $checkOutDate = date('Y-m-d', strtotime($checkInDate. '+1 days'));
        $location = TblLocation::where('slug_name', $slug)->first();
        $properties = TblHome::query()
        ->where('tbl_homes.location_id', $location->id)
        ->where('tbl_homes.status', 1)
        ->whereNull('tbl_homes.deleted_at')
        ->leftJoin('tbl_location', 'tbl_homes.location_id', '=', 'tbl_location.id')
        ->with(['price', 'images'])
        ->whereHas('propertyAvailabilities', function ($query) {
            $query->where('is_available', '!=', 'no');
        })
        ->get(['tbl_homes.*', 'tbl_location.id as location_id', 'tbl_location.location_name']);
        $guestOptions  = guestOptions();
        foreach($properties as $key=>$property){
            $xmlReqForPropertyPrice = "<Pull_ListPropertyPrices_RQ>
                    <Authentication>
                        <UserName>".config('ru.RU_USER_NAME')."</UserName>
                        <Password>".config('ru.RU_PASSWORD')."</Password>
                    </Authentication>
                    <PropertyID>".$property->ru_property_id."</PropertyID>
                    <DateFrom>".date('Y-m-d', strtotime($checkInDate))."</DateFrom>
                    <DateTo>".date('Y-m-d', strtotime(date('Y-m-d', strtotime($checkOutDate)). '-1 days'))."</DateTo>
                </Pull_ListPropertyPrices_RQ>";

            $ruPropertyPriceResponse = MasterHelper::makeXmlRequest($xmlReqForPropertyPrice);
            $priceListDateWise = $ruPropertyPriceResponse['data']['Prices']['Season'];
            $properties[$key]->price =  $priceListDateWise['Price'];
            $per_night_price = $priceListDateWise['Price'];

            if(setting()->website_markup){

                $per_night_price = $per_night_price +  ($per_night_price*setting()->website_markup)/100;
            }
            $properties[$key]->per_room_price = $per_night_price/$property->no_of_bedrooms;
            $properties[$key]->per_night_price =  $per_night_price;
        }
        session(['loc'=>$location->location_name]);
        session(['properties'=>$properties, 'location'=>$location]);
        $pet_friendly = '';
        return view('frontend.home_properties', compact('properties', 'guestOptions', 'location', 'pet_friendly'));
    }


    public function filter_booking_home(Request $request){
        $checkInDate =  date('Y-m-d', strtotime(date('Y-m-d'). '+1 days'));
        $checkOutDate = date('Y-m-d', strtotime($checkInDate. '+1 days'));
        $guestOptions  = guestOptions();
        $properties = collect(session('properties'));
        if($request->start_price && $request->end_price){
            $filteredArray = array();
            foreach($properties as $val){
                $noOfNight =  session('date_difference_count');
                $pricePerNight = $val->price;
                if($pricePerNight >= (integer)$request->start_price && $pricePerNight <= (integer)$request->end_price){
                array_push($filteredArray, $val);
                }
            }
            $properties = collect($filteredArray);
        }

        $pet_friendly = false;
        if ($request->has('pets_friendly')) {
            $properties = $properties->where('pet_friendly', 1);
            $pet_friendly = true;
        }
        $date_difference_count = session('date_difference_count');
        $diffrences = session('diffrences');

        $location = session('location');
        return view('frontend.home_properties', compact('properties', 'guestOptions', 'location', 'pet_friendly'));
    }




    public function joinnetwork(){
        $intro = TblJoinOurNetworkIntro::where('status', 1)
                    ->whereNull('deleted_at')
                    ->orderBy('position', 'asc')
                    ->get();
        $faqs = TblJoinOurNetworkFaqs::where('status', 1)
                    ->whereNull('deleted_at')
                    ->orderBy('position', 'asc')
                    ->get();
        return view('frontend.join-our-network', compact('intro', 'faqs'));
    }



    public function aboutus(){
        $about_us = TblAboutUs::where('status', 1)
                    ->whereNull('deleted_at')
                    ->first();
      
         $pagename = 'about_us.php'; 
         $location_data = TblLocation::with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')->get();
          $home_footer_banners = HomeFooterBanner::get(); 
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
        $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
        return $home_footer_banner;
        });
        
        
        
        return view('websitefrontend.about.about_us', compact('about_us','pagename','location_data','home_footer_banners'));
    }
    
    public function careers(){
  
             $pagename = 'careers.php'; 
         $location_data = TblLocation::with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')->get();
          $home_footer_banners = HomeFooterBanner::get(); 
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
        $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
        return $home_footer_banner;
        });
                 return view('websitefrontend.careers.careers', compact('pagename','location_data','home_footer_banners'));
    } 

    public function contactus(){
        
         $pagename = 'contact_us.php'; 
         $location_data = TblLocation::with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')->get();
          $home_footer_banners = HomeFooterBanner::get(); 
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
        $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
        return $home_footer_banner;
        });
     
        return view('websitefrontend.contact.contact_us', compact('pagename','location_data','home_footer_banners'));
    }


    public function team(){
        $teams = TblTeam::where('status', 1)
                    ->whereNull('deleted_at')
                    ->orderBy('position', 'asc')
                    ->get();
                
         $pagename = 'team.php'; 
         $location_data = TblLocation::with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')->get();
          $home_footer_banners = HomeFooterBanner::get(); 
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
        $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
        return $home_footer_banner;
        });
        
        return view('websitefrontend.team.team', compact('teams','pagename','location_data','home_footer_banners'));
    }


    public function faqs(){
          $pagename = 'about_us.php'; 
        $faqs = TblFaq::where('status', 1)
                    ->whereNull('deleted_at')
                    ->orderBy('position', 'asc')
                    ->get();
                  
                  
         $location_data = TblLocation::with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')->get();
          $home_footer_banners = HomeFooterBanner::get(); 
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
        $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
        return $home_footer_banner;
        });
        
        return view('websitefrontend.faq.faqs', compact('faqs','pagename','location_data','home_footer_banners'));
    }
    
    function websitefrontend(){
          $pagename = 'corporatebookings.php'; 
          return view('websitefrontend.customersupport.corporatebookings', compact('data','home_footer_banners'));
    }
    
    function customersupport(){
         $pagename = 'customersupport.php'; 
         $location_data = TblLocation::with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')->get();
          $home_footer_banners = HomeFooterBanner::get(); 
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
        $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
        return $home_footer_banner;
        });
      return View('websitefrontend.customersupport.customersupport',compact('pagename','location_data','home_footer_banners'));
    }
    
    function corporatebooking(){
         $pagename = 'corporatebookings.php'; 
         $location_data = TblLocation::with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')->get();
          $home_footer_banners = HomeFooterBanner::get(); 
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
        $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
        return $home_footer_banner;
        });
          return View('websitefrontend.customersupport.corporatebookings',compact('pagename','location_data','home_footer_banners'));
    }
    
    

    public function blogs(Request $request){
        // Get the search query from the URL parameter
        $searchQuery = $request->query('search');
        // Check if the search query exists
        if ($searchQuery) {
            // Check if the search query is a valid date
            if (strtotime($searchQuery)) {
                // If it's a valid date, search for blogs by date
                $blogs = TblBlog::where('status', 1)
                                ->whereDate('date', $searchQuery)
                                ->orderBy('position', 'asc')
                                ->get();
            }
            else{
                // If it's not a valid date, search for blogs by title
                $blogs = TblBlog::where('status', 1)
                                ->where('title', 'like', '%' . $searchQuery . '%')
                                ->orderBy('position', 'asc')
                                ->get();
            }
        }
        else{
            // If there's no search query, fetch all blogs
            $blogs = TblBlog::where('status', 1)
                            ->whereNull('deleted_at')
                            ->orderBy('position', 'asc')
                            ->get();
        }

    

        // Return the view with the filtered or all blogs
        return view('frontend.blog', compact('blogs'));
         
    }

    public function blogdetails($slug){
        // Retrieve the blog from the database based on the provided id
        $blog = TblBlog::where('slug', $slug)
                ->where('status', 1)
                ->whereNull('deleted_at')
                ->orderBy('position', 'asc')
                ->firstOrFail();
        $latestBlogs = TblBlog::where('status', 1)
                ->whereNull('deleted_at')
                ->orderBy('position', 'asc')
                ->latest()
                ->take(3)
                ->get();
        // Pass the retrieved blog to the view
        return view('frontend.blog_details', ['blog' => $blog , 'latestBlogs' => $latestBlogs]);
    }

    public function ourdiffrence(){
        $our_diffrence = TblOurDifference::where('status', 1)
                    ->whereNull('deleted_at')
                    ->orderBy('position', 'asc')
                    ->get();

        return view('frontend.our_diffrence', compact('our_diffrence'));
    }
    
    public function newsroom(){
         $pagename = 'newsroom.php'; 
          $location_data = TblLocation::with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')->get();
          $home_footer_banners = HomeFooterBanner::get(); 
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
        $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
        return $home_footer_banner;
        });
        return View('websitefrontend.newsroom.newsroom',compact('pagename','location_data','home_footer_banners'));
    }
    
       public function investors(){
           
              $pagename = 'investors.php'; 
          $location_data = TblLocation::with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')->get();
          $home_footer_banners = HomeFooterBanner::get(); 
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
        $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
        return $home_footer_banner;
        });
         return View('websitefrontend.investors.investors',compact('pagename','location_data','home_footer_banners'));
    }
    
      public function impressums(){
             $pagename = 'impressum.php'; 
          $location_data = TblLocation::with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')->get();
          $home_footer_banners = HomeFooterBanner::get(); 
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
        $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
        return $home_footer_banner;
        });
        return View('websitefrontend.impressum.impressum',compact('pagename','location_data','home_footer_banners'));
    }


    public function policy(){
         $pagename = 'policy.php'; 
          $location_data = TblLocation::with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')->get();
          $home_footer_banners = HomeFooterBanner::get(); 
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
        $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
        return $home_footer_banner;
        });
        
        return view('websitefrontend.policy.privacy',compact('pagename','location_data','home_footer_banners'));
    }
       public function termsuse(){
           
             $pagename = 'terms_use.php'; 
          $location_data = TblLocation::with('property.homeImageVideo')
        ->where('tbl_location.status', 1)
        ->whereNull('tbl_location.deleted_at')->get();
          $home_footer_banners = HomeFooterBanner::get(); 
        $home_footer_banners = $home_footer_banners->map(function ($home_footer_banner) {
        $home_footer_banner->list_content = json_decode($home_footer_banner->list_content, true); // Pass true for associative array
        return $home_footer_banner;
        });
        return View('websitefrontend.policy.terms_use',compact('pagename','location_data','home_footer_banners'));
    }

     

    public function booking_page(){
        return view('frontend.booking_page');
    }

    public function cancellation_refund(){
        return view('websitefrontend.policy.refund_cancellation');
    }

    public function cookiepolicy(){
        return view('websitefrontend.policy.cookiepolicy');
    }

    public function hostwithnook(){
        return view('websitefrontend.policy.hostwithnook',['pagename' => 'index.php']);
    }

    // public function applyBookingCouponCode(Request $request){
    //     try{
    //         $currDate = date('Y-m-d');
    //         $checkin_date = date('Y-m-d', strtotime($request->checkin_date));
    //         $checkout_date = date('Y-m-d', strtotime($request->checkout_date));
    //         $detail = DiscountCouponCodeMapping::with('discountCoupon')->where('code', $request->coupon_code)->first();
          
    //         if($detail){
    //             if($detail->discountCoupon->status==1){
    //                 if($detail->discountCoupon->start_date <=$currDate && $detail->discountCoupon->end_date >=$currDate){
    //                     if($detail->discountCoupon->stay_date_from && $detail->discountCoupon->stay_date_to){
    //                         if($detail->discountCoupon->stay_date_from <=$checkin_date && $detail->discountCoupon->stay_date_to >=$checkout_date){
    //                             if($detail->discountCoupon->property_id){
    //                                 if(in_array($request->propertyId, $detail->discountCoupon->property_id)){
    //                                     return response()->json([
    //                                         'status' => true,
    //                                         'message' => "Success",
    //                                         'discount' => $detail->discountCoupon->discount,
    //                                         'discount_type' => $detail->discountCoupon->discount_type,
    //                                     ], 200);
    //                                 }
    //                                 else{
    //                                     return response()->json([
    //                                         'status' => false,
    //                                         'message' => "Invalid Coupon!",
    //                                     ], 200);
    //                                 }
    //                             }
    //                             else{
    //                                 return response()->json([
    //                                     'status' => true,
    //                                     'message' => "Success",
    //                                     'discount' => $detail->discountCoupon->discount,
    //                                     'discount_type' => $detail->discountCoupon->discount_type,
    //                                 ], 200);
    //                             }
                                
    //                         }
    //                         else{
    //                             return response()->json([
    //                                 'status' => false,
    //                                 'message' => "Invalid Coupon!",
    //                             ], 200);
    //                         }
    //                     }
    //                     else{
    //                         if($detail->discountCoupon->property_id){
    //                             if(in_array($request->propertyId, $detail->discountCoupon->property_id)){
    //                                 return response()->json([
    //                                     'status' => true,
    //                                     'message' => "Success",
    //                                     'discount' => $detail->discountCoupon->discount,
    //                                     'discount_type' => $detail->discountCoupon->discount_type,
    //                                 ], 200);
    //                             }
    //                             else{
    //                                 return response()->json([
    //                                     'status' => false,
    //                                     'message' => "Invalid Coupon!",
    //                                 ], 200);
    //                             }
    //                         }
    //                         else{
    //                             return response()->json([
    //                                 'status' => true,
    //                                 'message' => "Success",
    //                                 'discount' => $detail->discountCoupon->discount,
    //                                 'discount_type' => $detail->discountCoupon->discount_type,
    //                             ], 200);
    //                         }
    //                     }
    //                 }
    //                 else{
    //                     return response()->json([
    //                         'status' => false,
    //                         'message' => "Invalid Coupon!",
    //                     ], 200);
    //                 }
    //             }
    //             else{
    //                 return response()->json([
    //                     'status' => false,
    //                     'message' => "Invalid Coupon!",
    //                 ], 200);
    //             }    
    //         }
    //         else{
    //             return response()->json([
    //                 'status' => false,
    //                 'message' => "Invalid Coupon!",
    //             ], 200);
    //         }
    //     }
    //     catch(Exception $e){
    //         return response()->json([
    //             'status' => false,
    //             'message' => "Internal Error",
    //             'error' => $e->getMessage(),
    //         ], 200);
    //     }
    // }
    
    public function applyBookingCouponCode(Request $request){
        try{
            $currDate = date('Y-m-d');
            $checkin_date = date('Y-m-d', strtotime($request->checkin_date));
            $checkout_date = date('Y-m-d', strtotime($request->checkout_date));
            $detail = DiscountCouponCodeMapping::with('discountCoupon')->where('code', $request->coupon_code)->first();
          
            if($detail){
                if($detail->discountCoupon->status==1){
                    if($detail->discountCoupon->start_date <=$currDate && $detail->discountCoupon->end_date >=$currDate){
                        if($detail->discountCoupon->stay_date_from && $detail->discountCoupon->stay_date_to){
                            if($detail->discountCoupon->stay_date_from <=$checkin_date && $detail->discountCoupon->stay_date_to >=$checkout_date){
                                if($detail->discountCoupon->property_id){
                                    if(in_array($request->propertyId, $detail->discountCoupon->property_id)){
                                        return response()->json([
                                            'status' => true,
                                            'message' => "Success",
                                            'discount' => $detail->discountCoupon->discount,
                                            'discount_type' => $detail->discountCoupon->discount_type,
                                        ], 200);
                                    }
                                    else{
                                        return response()->json([
                                            'status' => false,
                                            'message' => "Invalid Coupon!",
                                        ], 200);
                                    }
                                }
                                else{
                                    return response()->json([
                                        'status' => true,
                                        'message' => "Success",
                                        'discount' => $detail->discountCoupon->discount,
                                        'discount_type' => $detail->discountCoupon->discount_type,
                                    ], 200);
                                }
                                
                            }
                            else{
                                return response()->json([
                                    'status' => false,
                                    'message' => "Invalid Coupon!",
                                ], 200);
                            }
                        }
                        else{
                            if($detail->discountCoupon->property_id){
                                if(in_array($request->propertyId, $detail->discountCoupon->property_id)){
                                    return response()->json([
                                        'status' => true,
                                        'message' => "Success",
                                        'discount' => $detail->discountCoupon->discount,
                                        'discount_type' => $detail->discountCoupon->discount_type,
                                    ], 200);
                                }
                                else{
                                    return response()->json([
                                        'status' => false,
                                        'message' => "Invalid Coupon!",
                                    ], 200);
                                }
                            }
                            else{
                                return response()->json([
                                    'status' => true,
                                    'message' => "Success",
                                    'discount' => $detail->discountCoupon->discount,
                                    'discount_type' => $detail->discountCoupon->discount_type,
                                ], 200);
                            }
                        }
                    }
                    else{
                        return response()->json([
                            'status' => false,
                            'message' => "Invalid Coupon!",
                        ], 200);
                    }
                }
                else{
                    return response()->json([
                        'status' => false,
                        'message' => "Invalid Coupon!",
                    ], 200);
                }    
            }
            else{
                return response()->json([
                    'status' => false,
                    'message' => "Invalid Coupon!",
                ], 200);
            }
        }
        catch(Exception $e){
            return response()->json([
                'status' => false,
                'message' => "Internal Error",
                'error' => $e->getMessage(),
            ], 200);
        }
    }
    
    
    public function SubscribeStore(Request $request){
        $validator = Validator::make($request->all(),[
            'email' => 'required|email|unique:subscribe_websites,email',
        ]);
        if($validator->passes()){
            $SubscribeWebsiteCreate = new SubscribeWebsite();
            $SubscribeWebsiteCreate->email = $request->email;
            $SubscribeWebsiteCreate->status = 1;
            $SubscribeWebsiteCreate->save();
            return response()->json([
                'status' => true,
                'message' => "Subscribe created successfully",
            ], 201);
        }
        else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
             ]);
        
        }
    }
    
    
    public function corporateBookings(){
        return view('websitefrontend.corporate-bookings');
    }
}
