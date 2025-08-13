<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineFairPopularCities extends Model
{
    protected $table = 'online_fair_popular_cities';
    protected $primaryKey = 'online_fair_popular_city_id';
    protected $guarded = [];
    public $timestamps = true;
  
    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
