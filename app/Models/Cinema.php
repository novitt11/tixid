<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    //mendaftar extends model
    use SoftDeletes;
    // mendaftar nama nama -column yang akan diisi nama nama column lain selain id dan timestamp
    protected $fillable=['name','location'];

    //fungsi relasi, karna one to mny, nama nya
    public function schedles()
    {
        //pendefinisian jenis relasi ( one to one / one to many)
        return $this->hasMany(Schedule::class);

    }
     public function cinema()
    {
        return $this->belongsTo(Cinema::class);
    }


}




