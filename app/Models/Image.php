<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = [
        'sakan_id',
        'image_path',       
    ];
      
    public function sakan(){
        return $this->belongsTo(Sakan::class);
    }

    public function imageable(){
        return $this->morphTo();
    }
}
