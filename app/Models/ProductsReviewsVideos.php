<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductsReviewsVideos extends Model
{
    use HasFactory;

    protected $table = 'products_reviews_videos';
    protected $primaryKey = 'products_reviews_videos_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
