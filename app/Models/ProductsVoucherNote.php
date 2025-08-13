<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductsVoucherNote extends Model
{
    use HasFactory;

    protected $table = 'products_voucher_note';
    protected $primaryKey = 'products_voucher_note_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
