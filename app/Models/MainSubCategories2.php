<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MainSubCategories2 extends Model
{
    use HasFactory , SoftDeletes;

    protected $table = 'main_sub_categories2';
    protected $primaryKey = 'main_sub_categories2_id';
    protected $guarded = [];
    public $timestamps = true;

    protected $dates = ['deleted_at']; // Add this line to specify the deleted_at column

    
    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
