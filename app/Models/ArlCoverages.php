<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArlCoverages extends Model
{
    use HasFactory;

    protected $table = 'arl_coverages';
    protected $primaryKey = 'id';
    protected $guarded = [];
    // public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}