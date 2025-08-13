<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderSendMailCountLogV2 extends Model
{
    use HasFactory;

    protected $table = 'order_send_mail_count_logs';
    protected $primaryKey = 'order_send_mail_count_log_id';
    public $incrementing = true;
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
