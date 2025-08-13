<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesReportCustomerList extends Model
{
    use HasFactory;

    protected $table = 'sales_report_customer_list';
    protected $primaryKey = 'sales_report_customer_list_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
