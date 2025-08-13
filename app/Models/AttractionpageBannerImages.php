<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttractionpageBannerImages extends Model
{
    use HasFactory;

    protected $table = 'banner_images_attraction';
    protected $primaryKey = 'banner_images_attraction_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
