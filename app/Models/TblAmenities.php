<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblAmenities extends Model
{
    use HasFactory;

    protected $guarded = []; //for All field are avilabel for add and modify
    
    protected $appends =['icon_url'];

    public function getIconUrlAttribute(){
        return URL('/').'/storage/amenities/'.$this->amenities_image;
    }
}
