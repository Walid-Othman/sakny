<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'content',
        'user_id',
        'sakan_id',
        'parent_id',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function sakan(){
        return $this->belongsTo(Sakan::class);
    }

    public function replies(){
        return $this->hasMany(Comment::class, 'parent_id');
    }

    public function parent(){
        return $this->belongsTo(Comment::class,'parent_id');
    }

      public function like(){
        return $this->morphMany(Like::class,'likeable');
    }

    public function images(){
        return $this->morphMany(Image::class,'imageable');
    }
}
