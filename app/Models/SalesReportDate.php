<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesReportDate extends Model
{
    use HasFactory;

    protected $table = 'sales_report_date';
    protected $primaryKey = 'sales_report_date_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
