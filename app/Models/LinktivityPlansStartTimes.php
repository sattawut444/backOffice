<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinktivityPlansStartTimes extends Model
{
    use HasFactory;

    protected $table = 'linktivity_plans_start_times';
    protected $primaryKey = 'linktivity_plans_start_times_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
