<?php
namespace App\Services\Sakan;

use App\Http\Resources\CommentResource;
use App\Models\Comment;;
use App\Models\Sakan;
use App\Notifications\CommentReplyNotification;
use App\Notifications\SakanCommentNotification;
use Illuminate\Support\Facades\Auth;

class CommentService 
{
    public function addCommentOrReply($saka, array $commentData) {
        $sakan = Sakan::findOrFail($saka);
        $sakan_id = $sakan->id;
        $wonerSakan = $sakan->user;
        $user_id = Auth::id();
        $comment = Comment::create([
            'content'=>$commentData['content'],
            'sakan_id'=>$sakan_id,
            'user_id'=>$user_id,  
            'parent_id'=>$commentData['parent_id'] ?? null,  
        ]);
        if($wonerSakan->id !== $user_id){
           $wonerSakan->notify(new SakanCommentNotification($comment));
        }
        if($comment->parent_id){
         $parentCommentOwner = $comment->parent->user;
         if($parentCommentOwner->id !==$user_id && $parentCommentOwner->id!==$wonerSakan->id){
              $parentCommentOwner->notify(new CommentReplyNotification($comment));
         }
        }

        return $comment;
    }

  // public function replyToComment($comment , array $replayData){
  //   $comment = Comment::findOrFail($comment);
  //   $comment_id = $comment->id;
  //   $sakan_id = $comment->sakan_id;
  //   $user_id = Auth::id();
  //   $reply = Comment::create([
  //       'content'=>$replayData['content'],
  //       'sakan_id'=>$sakan_id,
  //       'user_id'=>$user_id,  
  //       'parent_id'=>$comment_id,   
  //   ]);
  //   // add notification 
  //   $parentCommentOwner = $comment->user;
  //   if($parentCommentOwner->id !== Auth::id()){

  //     // $parentCommentOwner->notify(new CommentReplyNotification($reply));
  //   }
  //   return $reply;
  // }

  public function updateComment($comment , array $updateCommentDatat){
    $comment = Comment::findOrFail($comment);
    $user_id = $comment->user_id;
    if($user_id !== Auth::id()){
  throw new \Exception('لا يمكنك تعديل هذا التعليق', 403);
        
    }
    $comment->update([
      'content'=>$updateCommentDatat['content']
    ]);
  return $comment;
 
  }

  public function deleteCommetn($id){
    $comment = Comment::find($id);
    if(!$comment){
        throw new \Exception('التعليق غير موجود',404);
    }
    $user_id = $comment->user_id;
    if($user_id !== Auth::id()){
        throw new \Exception('لا يمكنك حذف هذا التعليق ',403);
    }
    $comment->delete();
  }
}



