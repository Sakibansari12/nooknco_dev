<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use URL;

class TblHomeReview extends Model{
    use HasFactory, SoftDeletes;
    protected $guarded = [];

    protected $fillable = [
        'home_id',
        'guest_name',
        'review_date',
        'rating',
        'comment',
        'position',
        'img',
        'status',
        'add_ip',
        'add_by',
        'update_ip',
        'update_by'
    ];



    protected $casts = [
        'img' => 'string',
    ];

    public function getImgAttribute($value){
        $path= 'storage/review/'.$value;
        if(file_exists($path)){
            $path= URL::to('/').'/storage/review/'.$value;
        }
        else{
            $path= 'assets/images/noimage-property.jpg';
        }
        return $path;
    }


}



