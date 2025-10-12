<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Database\Factories\faker;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    protected $fillable =[
        'user_id',
        'title',
        'slug',
        'content',
        'is_published',
        'published_at',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
