<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NearbyPlacesOfHotel extends Model
{
    use HasFactory;

    protected $table = 'nearby_places_of_hotel';
    protected $primaryKey = 'nearby_places_of_hotel_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
