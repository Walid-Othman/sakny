<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SakanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'name'=>$this->name,
            'governorate'=>$this->governorate,
            'city'=>$this->city,
            'street'=>$this->street,
            'price'=>$this->price,
            'type'=>$this->type,
            'images'=>$this->images?->map(function($image){
                return asset('storage/'.$image->image_path);
            }),
           'created_at'=>$this->created_at?->format('Y-m-d H:i:s')
        
        ];
    }
}
