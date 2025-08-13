<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductsGroupComboPicture extends Model
{
    use HasFactory;

    protected $table = 'products_group_combo_picture';
    protected $primaryKey = 'products_group_combo_picture_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
