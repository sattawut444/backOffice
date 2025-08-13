<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripPlannerList extends Model
{
    use HasFactory;

    protected $table = 'trip_planner_list';
    protected $primaryKey = 'trip_planner_list_id';
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
