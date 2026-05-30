<?php 
namespace App\Services\Sakan;

use App\Models\Conversation;
use Illuminate\Support\Facades\Auth;

class ConversationService 
{

 public function openConvarsation($id){
 $user_id = Auth::id();
 $receiver_id = $id;
 if($user_id == $receiver_id){
   return [
        'message'=>'you cant not chat with yourself'
    ];
 }

 $user_one = min($user_id,$receiver_id);
 $user_two = max($user_id,$receiver_id);

 $conversation = Conversation::firstOrCreate([
    'user_one'=>$user_one,
    'user_two'=>$user_two
 ]);
  return [
      'conversation_id'=>$conversation->id,
      'status'=>true,
    'message'=>'تم انشاء غرفه المحادثه',
  ];

 }

 public function getConversations (){
  $user_id = Auth::id();
$conversation = Conversation::where(function($query) use ($user_id){
  $query->where('user_one',$user_id)->orWhere('user_two',$user_id);
  })->with(['lastMessage','userOne','userTwo'])->orderBy('updated_at','desc')->get();
   
  return $conversation->map(function($con) use ($user_id){
   $con->other_user = ($con->user_one == $user_id)? $con->userTwo : $con->userOne;
   $con->my_unread_message = ($con->user_one == $user_id)?$con->user_one_unread:$con->user_two_unread;
   return $con;
  });
}
}
