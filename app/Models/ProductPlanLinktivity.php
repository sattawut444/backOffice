<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPlanLinktivity extends Model
{
    use HasFactory;

    protected $table = 'product_linktivity_plan';
    protected $primaryKey = 'product_linktivity_plan_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
