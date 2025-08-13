<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EkiLocationImages extends Model
{
    use HasFactory;

    protected $table = 'eki_location_images';
    protected $primaryKey = 'eki_location_images_id';
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
