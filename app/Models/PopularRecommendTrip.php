<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PopularRecommendTrip extends Model
{
    use HasFactory;

    protected $table = 'popular_recommend_trip';
    protected $primaryKey = 'popular_recommend_trip_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
