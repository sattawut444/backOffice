<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArticleWebsiteIndexSection extends Model {
    use HasFactory;
    
    protected $table = 'article_website_index_sections'; // Ensure correct table name

    protected $primaryKey = 'article_website_index_section_id';
    
    protected $fillable = ['section_no', 'tag', 'articles'];

    protected $casts = [
        'articles' => 'array', // Convert JSON to array
    ];
}
