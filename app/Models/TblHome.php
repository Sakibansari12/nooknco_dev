<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use App\helper\MasterHelper;
use App\Models\RuPropertyPrice;
use App\Models\RuPropertyAvailability;
use Carbon\Carbon;
use URL;

class TblHome extends Model{

    use HasFactory, SoftDeletes;
    protected $guarded = [];

    protected $appends = ['admin_emails', 'is_pet_friendly', 'image_full_path', 'price_and_avaliability'];

    public function homeImageVideo(){
        return $this->hasMany(TblHomeImageVideo::class, 'home_id')->orderBy('position');
    }

    public function homeImage(){
        return $this->hasMany(TblHomeImageVideo::class, 'home_id')
                ->where('type', 'image')
                ->select('*', DB::raw(" CONCAT('/storage/home/images/', filename)  AS filepath"));
                // ->select('*', DB::raw("CASE WHEN type = 'image' THEN CONCAT('/storage/home/images/', filename) WHEN type = 'video' THEN CONCAT('/storage/home/videos/', filename) END AS filepath"));
    }



    public function homeVideo()
    {
        return $this->hasMany(TblHomeImageVideo::class, 'home_id')->where('type', 'video')
                    ->select('*', DB::raw(" CONCAT('/storage/home/video/', filename)  AS filepath"))
                    ->orderBy('position', 'asc');
    }
    
    public function Area()
    {
        return $this->belongsTo(TblArea::class, 'area_id', 'id'); 
    }

    public function homeFeatures(){
        return $this->hasMany(TblFeatures::class, 'home_id');
    }

    public function additionalCharge(){
        return $this->hasMany(HomeAdditionalCharge::class, 'home_id', 'id');
    }

    public function homeFaqs(){
        return $this->hasMany(HomeFaq::class, 'home_id', 'id');
    }
    public function ImportantInformation(){
        return $this->hasMany(HomeImportantInformation::class, 'home_id', 'id');
    }
    public function ownerDetail(){
        return $this->hasOne(HomeOwnerDetail::class, 'home_id');
    }

    public function homeAmenities(){
        return $this->hasMany(TblHomeAmenities::class, 'home_id');
    }
    public function hometags(){
        return $this->hasMany(TblHomeTags::class, 'home_id', 'id');
    }
    public function homeReviews(){
        return $this->hasMany(TblHomeReview::class, 'home_id');
    }

    public function amenities(){
        return $this->hasMany(TblHomeAmenities::class, 'home_id')->join('tbl_amenities', 'tbl_amenities.id', '=', 'tbl_home_amenities.amenities_id');
    }
    
    public function tags(){
        return $this->hasMany(TblHomeTags::class, 'home_id')->join('tbl_tags', 'tbl_tags.id', '=', 'tbl_home_tags.tags_id');
    }

    public function images(){
        return $this->hasMany(TblHomeImageVideo::class, 'home_id', 'id')
            ->where('status', 1)
            ->whereIn('type',['image'])
            ->whereNull('deleted_at');

    }


    public function imagesVideos(){
        return $this->hasMany(TblHomeImageVideo::class, 'home_id', 'id')
            ->where('status', 1)
            ->whereIn('type',['image', 'video'])
            ->whereNull('deleted_at')->orderBy('position');

    }
    
    
    public function prices()
    {
        return $this->hasMany(RuPropertyPrice::class, 'ru_property_id', 'ru_property_id');
    }

    

    public function price(){
        // Get today's date
        $today = Carbon::today()->toDateString();
        // Fetch data where created_at is equal to today's date
        return $this->hasMany(RuPropertyPrice::class, 'ru_property_id', 'ru_property_id')
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->whereDate('price_date', $today);

    }


    public function cprice(){
        // Get today's date
        $today = Carbon::today()->toDateString();
        // Fetch data where created_at is equal to today's date
        return $this->hasOne(RuPropertyPrice::class, 'ru_property_id', 'ru_property_id')
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->whereDate('price_date', $today);

    }


    public function propertyAvailabilities(){
        return $this->hasMany(RuPropertyAvailability::class, 'ru_property_id', 'ru_property_id');
    }

    public function owner(){
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function stateDetail(){
        return $this->hasOne(TblState::class, 'id', 'state_id')->with('companyInfo');
    }


    public function getAdminEmailsAttribute(){
        if($this->comms){
           return json_decode($this->comms);
        }
        return NULL;
    }


    public function getIsPetFriendlyAttribute(){
        $detail = TblHomeAmenities::where(['home_id'=>$this->id, 'amenities_id'=>14])->first();
        $status = false;
        if($detail){
            $status = true;
        }
        return $status;
    }

    public function getImageFullPathAttribute(){
        $detail = TblHomeImageVideo::where(['home_id'=>$this->id, 'type'=>'image'])->first();
        $fullPath = URL('/').'/storage/home/images/no-image.png';
        if($detail){
            $path = URL('/').'/'.$detail->filename;
            if(file_exists($detail->filename)){
                $fullPath = $path;
            }
        }
        return $fullPath;
    }
    
   
    
    public function availabilities(){
        return $this->hasMany(RuPropertyAvailability::class, 'ru_property_id', 'id');
    }



    public function getPriceAndAvaliabilityAttribute(){
        $checkInDate =  date('Y-m-d'); 
        // $propertyCheckInDate = DB::table('ru_property_availabilities')->where('ru_property_id', $this->ru_property_id)->where('is_available', 'yes')->where('availability_date', '>=', $checkInDate)->orderBy('availability_date', 'asc')->first();
        // if(isset($propertyCheckInDate->availability_date)){
        //     $checkInDate =  $propertyCheckInDate->availability_date;
        // }
        $checkOutDate = date('Y-m-d', strtotime($checkInDate. '+1 days'));
        
        // $price = RuPropertyPrice::where('ru_property_id', $this->ru_property_id)->whereBetween('price_date', [date('Y-m-d', strtotime($checkInDate)),date('Y-m-d', strtotime(date('Y-m-d', strtotime($checkOutDate)). '-1 days'))])->sum('price');

        // if(setting()->website_markup){
        //     $price = $price +  ($price*setting()->website_markup)/100;
        // }
        return array('per_night_price'=>10000, 'next_available_date_from'=>$checkInDate, 'next_available_date_to'=>$checkOutDate);
    }
    
    
    
    
    public function tagsData(){
        return $this->hasManyThrough(
            TblTag::class,
            TblHomeTags::class,
            'home_id',
            'id',
            'id',
            'tags_id'
        );
    }

}



