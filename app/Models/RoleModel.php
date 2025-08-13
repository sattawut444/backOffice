<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleModel extends Model
{
    use HasFactory;

    protected $table = 'role';
    protected $primaryKey = 'role_id';
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
