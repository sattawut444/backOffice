<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineFairEditLogs extends Model
{
    protected $table = 'online_fair_edit_logs';
    protected $primaryKey = 'online_fair_edit_log_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
