<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromotionpageBannerImages extends Model
{
    use HasFactory;

    protected $table = 'banner_images_promotion';
    protected $primaryKey = 'banner_images_promotion_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
