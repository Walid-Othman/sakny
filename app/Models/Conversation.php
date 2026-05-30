<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $fillable = [
        'user_one',
        'user_two',
        'user_one_unread',
        'user_two_unread',
    ];

    public function userOne(){
        return $this->belongsTo(User::class,'user_one');
    }
    public function userTwo(){
        return $this->belongsTo(User::class,'user_two');
    }

    public function messages(){
        return $this->hasMany(Message::class);
    }

    public function lastMessage(){
        return $this->hasOne(Message::class,'conversation_id')->latestOfMany();
    }
     public function images(){
        return $this->morphMany(Image::class,'imageable');
    }
}
