<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TourismTrip extends Model
{
    use HasFactory , SoftDeletes;

    protected $table = 'tourism_trip';
    protected $primaryKey = 'tourism_trip_id';
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
