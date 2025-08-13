<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UsersApplicationsStamp extends Model
{
    use HasFactory , SoftDeletes;

    protected $table = 'users_applications_stamp';
    protected $primaryKey = 'users_applications_stamp_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
