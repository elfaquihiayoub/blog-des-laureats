<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Builder;

#[Fillable([
    'title',
    'slug',
    'excerpt',
    'content',
    'author_name',
    'reading_time',
    'is_published',
    'published_at',
])]

class Article extends Model

{
    use HasFactory;

    protected function casts(): array
    {
        return [
            "is_published" => "boolean",
            "published_at" => "datatime",
            "reading_time" => "integer",
        ];
    }
        public function scopePublished(Builder $query): Builder
    {
         return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
    //
}
