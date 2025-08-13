<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TagsHotelTrip extends Model
{
    use HasFactory;

    protected $table = 'tags_hotel_trip';
    protected $primaryKey = 'tags_hotel_trip_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
