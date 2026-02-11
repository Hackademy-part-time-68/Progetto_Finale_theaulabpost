<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title',
        'category',
        'description',
        'body',
        'image',
        'visible',
        'user_id',
        'fact_checked',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}
