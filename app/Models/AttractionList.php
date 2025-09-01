<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttractionList extends Model
{
    use HasFactory;

    protected $table = 'attraction_list';
    protected $primaryKey = 'attraction_list_id';
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
