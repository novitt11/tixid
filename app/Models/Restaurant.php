<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Restaurant extends Model
{
    //mendaftar extends model
    use SoftDeletes;
    // mendaftar nama nama -column yang akan diisi nama nama column lain selain id dan timestamp
    protected $fillable=['name','location'];

    //fungsi relasi, karna one to mny, nama nya
    public function reservations()
    {
        //pendefinisian jenis relasi ( one to one / one to many)
        return $this->hasMany(Reservation::class);

    }
     public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }


}




