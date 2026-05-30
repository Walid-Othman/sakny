<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'message',
        'sender_id',
        'conversation_id',
        'type',
        'is_read'
    ];
    
public function sender() {
    return $this->belongsTo(User::class, 'sender_id');
}

 public function conversation(){
        return $this->belongsTo(Conversation::class);
    }

     public function images(){
        return $this->morphMany(Image::class,'imageable');
    }
    
}
