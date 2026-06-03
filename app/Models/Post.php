<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['user_id', 'title', 'slug', 'featured_image', 'excerpt', 'content', 'status', 'published_at'])]
class Post extends Model
{
    protected $casts = [
        'published_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'foreign_key', 'other_key');
    }

    protected static function boot()
    {
        parent::boot();

        //Model event
        static::creating( function ($post) {
            if (empty($post->slug)) {
                $post->post = Str::slug($post->slug);
            }
        });
    }
}