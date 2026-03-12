<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class TblLocation extends Model

{

    use HasFactory;

    protected $table = "tbl_location";



    protected $fillable = [

        'state_id',

        'ru_location_id',

        'location_name',

        'tax',

        'status',

        'meta_title',

        'meta_description',

        'meta_keyword',

        'title',

        'sub_title',

        'image',

    ];



    public function property()

    {

        return $this->hasMany(TblHome::class, 'location_id', 'id')->with(['price', 'images', 'imagesVideos', 'ImportantInformation.iconImage', 'tags', 'amenities', 'homeAmenities', 'homeFaqs', 'homeFeatures', 'homeReviews', 'additionalCharge', 'homeImageVideo']);

    }

   

    public function properties(){
        return $this->hasMany(TblHome::class, 'location_id', 'id')->with(['price', 'images', 'imagesVideos', 'ImportantInformation.iconImage', 'tags', 'amenities', 'homeAmenities', 'homeFaqs', 'homeFeatures', 'homeReviews', 'additionalCharge', 'homeImageVideo']);

    }
    
    
    public function showProprtiesOnHomePage(){
        return $this->hasMany(TblHome::class, 'location_id', 'id')->with(['price', 'images', 'ImportantInformation.iconImage', 'tags']);

    }





}

