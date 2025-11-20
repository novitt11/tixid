<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Movie extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'genre', 'duration', 'director', 'age_rating',
        'description', 'poster', 'actived'
    ];

public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    protected $casts = [
        'actived' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($movie) {
            if ($movie->isForceDeleting()) {
                if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
                    Storage::disk('public')->delete($movie->poster);
                }
            }
        });
    }

     public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
}
