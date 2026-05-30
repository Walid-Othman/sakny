<?php
namespace App\Services\Sakan;

use App\Models\Conversation;
use App\Models\Message;
use App\Notifications\MessageNotification;
use App\Notifications\MessagNotification;
use App\Notifications\MessagNotification as NotificationsMessagNotification;
use Illuminate\Support\Facades\Auth;

class MessageService {
    public function sendMessage($data){
       $user= Auth::user();
        $user_id =$user->id;
        $message = Message::create([
            'sender_id'=>$user_id,
            'conversation_id'=>$data['conversation_id'],
            'message'=>$data['message'],
            'type'=>$data['type']??'text',
            'is_read'=>false
        ]);

        $conversation = $message->conversation;
        if($message->sender_id == $conversation->user_one){
            $message->conversation()->increment('user_two_unread');
            $recipient = $conversation->userTwo;
            }else{
             $message->conversation()->increment('user_one_unread');
            $recipient = $conversation->userOne;
             }

             if($recipient){
                $recipient->notify(new MessageNotification($message));
             }
     
        $message->conversation()->touch();
      
        return $message;

    }

    public function getMessageById($id){
        $user_id = Auth::id();
        $message = Message::where(['sender_id'=>$user_id,'id'=>$id])->first();
        if(!$message){
            return [
                'status'=>'فشل',
                'message'=>'الرساله غير موجود ',
                'code'=>'404'
            ];
        }
        return [
            'status'=>'نجاح',
            'message'=>'تم جلب الرساله بنجاح',
            'content'=>$message,
            'code'=>200
        ];
    }

    public function getMessages ($conversation_id){
      $user_id = Auth::id();
       Message::where([
      ['conversation_id','=', $conversation_id],
      ['sender_id','!=',$user_id],
      ['is_read','=',false],
      ])->update(['is_read'=>true]);

     $conversation = Conversation::find($conversation_id);
      if($conversation->user_one == $user_id){
        $conversation->update([
            'user_one_unread'=>0
        ]);
      }else{
        $conversation->update([
            'user_two_unread'=>0
        ]);
      }

      return Message::where('conversation_id',$conversation_id)
      ->with('sender:id,name')
      ->latest()
      ->paginate(15);
    }



      public function updateMessage($id,$data){
        
       $user_id = Auth::id();
       $message = Message::where(['sender_id'=>$user_id,'id'=>$id])->first();
       if(!$message){
        return[
            'status'=>'خطاء',
            'message'=>'لا يمكنك تعديل هذه الرساله',
            'code'=>401
        ]; }
        $message->update([
         'message'=>$data['message']
        ]);
        if($message->wasChanged()){
            return [
                'status'=>'نجاح',
                'message'=>'تم تحديث الرساله بنجاح',
                'result'=>$message,
                'code'=>200

            ];
        }else{
            return[
            'status'=>'نجاح',
            'message'=>'لم يحدث اي تغيرات علي الرساله',
            'result'=>$message,
            'code'=>200];
        }
   

       }



    public function delete($id){
     $user_id = Auth::id();
    $message = Message::where(['id'=>$id,'sender_id'=>$user_id])->first();
    if(!$message){
      return  ['status'=>'error',
               'message'=>'لا يمكنك حذف هذه الرساله',
               'code'=>401
               ];
    }
    $message->delete();
    return ['status'=>'success',
            'message'=>'تم حذف الرساله بنجاح',
            'code'=>200];


    }
}
