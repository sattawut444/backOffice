<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'order'; // Ensure your table name matches exactly
    protected $primaryKey = 'order_id';
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function amphur()
    {
        return $this->belongsTo(Amphur::class, 'amphur_id');
    }

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id');
    }
}
