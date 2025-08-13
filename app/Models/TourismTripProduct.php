<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourismTripProduct extends Model
{
    use HasFactory;

    protected $table = 'tourism_trip_product';
    protected $primaryKey = 'tourism_trip_product_id';
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
