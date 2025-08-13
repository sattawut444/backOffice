<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CouponsGroupProductNo extends Model
{
    use HasFactory;

    protected $table = 'coupons_group_product_no';
    protected $primaryKey = 'coupons_group_product_no_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
