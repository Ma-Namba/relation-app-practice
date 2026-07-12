<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    protected $fillable = [
        'title',
        'content',
    ];

    //この投稿は複数のCommentを持つ
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    //この投稿は複数のtagを持つ
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
