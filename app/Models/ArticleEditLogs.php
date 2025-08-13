<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleEditLogs extends Model
{
    protected $table = 'article_edit_logs';
    protected $primaryKey = 'article_edit_log_id';
    protected $guarded = [];
    public $timestamps = true;

    protected static function boot()
    {
        parent::boot();
        date_default_timezone_set('Asia/Bangkok');
    }
}
