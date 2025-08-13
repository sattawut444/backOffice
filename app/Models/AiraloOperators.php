<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiraloOperators extends Model
{
    use HasFactory;

    protected $table = 'arl_operators';
    protected $primaryKey = 'id';
    protected $guarded = [];
    // public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}