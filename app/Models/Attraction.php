<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attraction extends Model
{
    use HasFactory;

    protected $table = 'attraction';
    protected $primaryKey = 'attraction_id';
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }

    public function coverImage()
    {
        return $this->hasOne(AttractionImg::class, 'attraction_id', 'attraction_id');
    }

    public function items()
    {
        return $this->hasMany(AttractionList::class, 'attraction_id', 'attraction_id');
    }
}
