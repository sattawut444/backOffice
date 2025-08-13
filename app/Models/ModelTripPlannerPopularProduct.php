<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ModelTripPlannerPopularProduct extends Model
{
    use HasFactory ,SoftDeletes;

    protected $table = 'model_trip_planner_popular_product';
    protected $primaryKey = 'model_trip_planner_popular_product_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
