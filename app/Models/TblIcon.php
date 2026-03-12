<?php



namespace App\Models;
use URL;


use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class TblIcon extends Model{

    use HasFactory;

    protected $guarded = [];
    protected $appends =['icon_url'];

    public function getIconUrlAttribute(){
        return URL('/').$this->icons_image;
    }

}

