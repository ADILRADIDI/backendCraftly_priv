<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'excerpt',
        'author',
        'category',
        'language',
        'image_url',
        'image_path',
        'tags',
        'content',
        'seo_title',
        'seo_description',
        'is_featured',
    ];

    protected $casts = [
    'tags' => 'array',
];
}
