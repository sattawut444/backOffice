<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductsMainSubCategories1 extends Model
{
    use HasFactory;

    protected $table = 'products_main_sub_categories1';
    protected $primaryKey = 'products_main_sub_categories1_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
