<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'category', 'price', 'chef', 'dietary_info',
        'description', 'image', 'available'
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    protected $casts = [
        'available' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($menu) {
            if ($menu->isForceDeleting()) {
                if ($menu->image && Storage::disk('public')->exists($menu->image)) {
                    Storage::disk('public')->delete($menu->image);
                }
            }
        });
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
