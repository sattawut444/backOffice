<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class OnlineFairRecommendedJapanallpassHeader extends Model
{
    protected $table = 'online_fair_recommended_japanallpass_header';
    protected $primaryKey = 'online_fair_recommended_japanallpass_header_id';
    protected $guarded = [];
    public $timestamps = true;
  
    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
