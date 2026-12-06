<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArticleImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'article_id',
        'image_path',
        'file_size',
        'is_cover',
        'caption',
        'sort_order',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'is_cover' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
}
