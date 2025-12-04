<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reservation extends Model
{
    use SoftDeletes;

    protected $fillable=['restaurant_id','menu_id','time','price'];

    //memanggil relasi restaurant, reservation mempunyai FK Restaurant
    //karna one ( restaurant ) to many ( reservation ) : nam tunggal

    public function restaurant()

    {
        // untuk table yang memegang FK gunakan ini
        return $this->belongsTo(Restaurant::class);

    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
// casts : memastikan tipe data. agar json jadi array
    protected function casts(): array
    {
        return[
            'time' => 'array'
        ];

    }
}
