<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ConversationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
        'id' => $this->id,
       
        'other_user' => [
            'id'    => $this->other_user->id ?? null,
            'name'  => $this->other_user->name ?? null,
            'image' => $this->other_user->image ?? null, 
        ],

        'unread_count'=> (int) Auth::id() == $this->user_one ? $this->user_one_unread : $this->user_two_unread ,
        
      
        'last_message' => [
            'id'         => $this->lastMessage->id ?? null,
            'content'    => $this->lastMessage->message ?? 'لا توجد رسائل',
            'sender_id'  => $this->lastMessage->sender_id ?? null,
            'is_read'    => $this->lastMessage->is_read ?? 0,
            'type'       => $this->lastMessage->type ?? 'text',
            'created_at' => $this->lastMessage ? $this->lastMessage->created_at->diffForHumans() : null,
        ],
      
        'updated_at' => $this->updated_at->toDateTimeString(),
    ];
    }
}
