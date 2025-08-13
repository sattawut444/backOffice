<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EkiStampImages extends Model
{
    use HasFactory;

    protected $table = 'eki_stamp_images';
    protected $primaryKey = 'eki_stamp_images_id';
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
