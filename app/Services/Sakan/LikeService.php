<?php
namespace App\Services\Sakan;
use App\Models\Like;
use App\Models\Sakan;
use App\Notifications\LikeCommentNotification;
use App\Notifications\LikeSakanNotification;
use Illuminate\Support\Facades\Auth;

class LikeService{
    public function AddLike($id, array $data){
        $model = $data['likeable_type'];
        $user_id = Auth::id();
        $existingLike = Like::where(['user_id'=>$user_id,'likeable_type'=>$model,'likeable_id'=>$id])->first();
        if($existingLike){
        
        if($existingLike->type ===$data['type']){
          $existingLike->delete();
          return ['status'=>'removed','message'=>'تم ازاله التقاعل بنجاح'];
        }

        $existingLike->update(['type'=>$data['type']]);
        return ['status'=>'updated','message'=>'تم تغير نوع التفاعل','like'=>$existingLike];

        }

    $like = Like::create([
        'user_id'=>$user_id,
        'likeable_type'=>$model,
        'likeable_id'=>$id,
        'type' =>$data['type']
    ]);

    $target = $like->likeable;

  if (!$target || !$target->user) {
    return ['message' => 'تم اضافه تفاعل', 'status' => 'created', 'like' => $like];
}

    $woner = $target->user;
    if($model == 'sakan' && $woner->id !== $user_id){
        $woner->notify(new LikeSakanNotification($like));
    }

    if($model == 'comment'&& $woner->id !== $user_id ){
        $woner->notify(new LikeCommentNotification($like));
    }

    return ['message'=>'تم اضافه تفاعل','status'=>'created','like'=>$like];
    }
}