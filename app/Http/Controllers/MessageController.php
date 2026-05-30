<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Requests\UpdateMessageRequest;
use App\Services\Sakan\MessageService;
use Illuminate\Http\Request;

class MessageController extends Controller

{
    protected $messageService;
    public function __construct(MessageService $messageService)
    {
       $this->messageService = $messageService;
    }

    public function storeMessage(StoreMessageRequest $request){
        try{
               $data = $request->validated();
              $message = $this->messageService->sendMessage($data);
              return response()->json([
                'message'=>'تم انشاء الرساله بنجاح',
                'data'=>$message
              ]);
        }catch(\Exception $e){
            return response()->json([
                'status'=>'error',
                'message'=>$e->getMessage()
            ]);
        }
 

    }

    public function getMessage($id){
        try{
            $message = $this->messageService->getMessageById($id);
            return response()->json([
                'result'=>$message
            ],$message['code']??200);
        }catch(\Exception $e){
            return response()->json([
                'status'=>'error',
                'message'=>$e->getMessage()
            ]);
        }
    }

    public function getAllMessages($conversation_id){
     try{

         $messages = $this->messageService->getMessages($conversation_id);
         return response()->json([
            'message'=>'allMessages',
            'data'=>$messages
        ] );
     }catch(\Exception $e){
        return response()->json([
            'status'=>'error',
            'message'=>$e->getMessage()
        ]);
     }
     
    }

    public function update( UpdateMessageRequest $request,$id ){
        try{

            $data = $request->validated();
            $message = $this->messageService->updateMessage($id, $data);
            return response()->json([
                'result'=>$message
            ],$message['code']??200);
        }catch(\Exception $e){
            return response()->json([
                'status'=>'error',
                'message'=>$e->getMessage()
            ]);
        }

    }

    public function deleteMessage($id){
        try{
          $message =  $this->messageService->delete($id);
            return response()->json([
                'status'=>$message['status'],
                'message'=>$message['message']
            ],$message['code']??200);
        }catch(\Exception $e){
            return response()->json([
                'status'=>'error',
                'message'=>$e->getMessage()
            ]);
        }
    }
}
