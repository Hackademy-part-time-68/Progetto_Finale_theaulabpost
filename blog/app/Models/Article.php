<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    protected $fillable = [
        'title',
        'category',
        'category_id',
        'description',
        'body',
        'image',
        'visible',
        'user_id',
        'fact_checked',
    ];
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }
    
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function getReadingTimeAttribute(): int
    {
        $text = strip_tags(($this->body ?? '') . ' ' . ($this->description ?? ''));
        $words = Str::wordCount($text);
        $minutes = (int) ceil($words / 200);

        return max(1, $minutes);
    }
}
