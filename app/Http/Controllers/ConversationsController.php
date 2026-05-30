<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConversationRequest;
use App\Http\Resources\ConversationResource;
use App\Services\Sakan\ConversationService;
use Illuminate\Http\Request;

class ConversationsController extends Controller
{

protected $conversationSevice;

public function __construct(ConversationService $conversationSevice)
{
    $this->conversationSevice = $conversationSevice;
}


    public function conversation(StoreConversationRequest $request){
        try{
            $data = $request->validated();
            $conversation = $this->conversationSevice->openConvarsation($data['receiver_id']);
            return response()->json([
                // 'conversation_id'=>$conversation['conversation_id'],
                'data'=>$conversation,
                // 'status'=>$conversation['status'],
                // 'message'=>$conversation['message']
            ]);

        }catch(\Exception $e){
            return response()->json([
                'error'=>'فشل فتح المحادثه',
                'message'=>$e->getMessage()
            ]);
        }
    }

    public function getAllConversation(){
        try{

            $conversation = $this->conversationSevice->getConversations();
            return response()->json([
                'data'=>ConversationResource::collection($conversation)
            ]);
        }catch(\Exception $e){
        return response()->json([
            'status'=>'error',
            'message'=>$e->getMessage()
        ]);
        }
    }
}
