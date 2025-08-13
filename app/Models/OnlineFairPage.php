<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineFairPage extends Model
{
    protected $table = 'online_fair_page';
    protected $primaryKey = 'online_fair_page_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
