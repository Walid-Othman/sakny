<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sakan extends Model
{
    protected $fillable = [
        'title',
        'name',
        'governorate',
        'city',
        'street',
        'price',
        'user_id',
        'type',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function comments(){
        return $this->hasMany(Comment::class);
    }

   public function images(){
        return $this->morphMany(Image::class,'imageable');
    }

    public function like(){
        return $this->morphMany(Like::class,'likeable');
    }
}
