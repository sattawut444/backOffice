<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductsMainSubCategories2 extends Model
{
    use HasFactory;

    protected $table = 'products_main_sub_categories2';
    protected $primaryKey = 'products_main_sub_categories2_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
