<?php

namespace App\Notifications;
use Kreait\Firebase\Messaging\Notification as FcmNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Laravel\Firebase\Facades\Firebase;

class LikeCommentNotification extends Notification
{
    use Queueable;
    
    /**
     * Create a new notification instance.
    */
    protected $like ;
    public function __construct($like)
    {
        $this->like = $like;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database','fcm'];
    }

    public function toFcm($notifiable){
        $tokens = $notifiable->devices()->pluck('fcm_token')->toArray();
        if(!$tokens){
           Log::error('للمستخدم  FCM Token لا يوجد');
            return;
        }
        $message = CloudMessage::new()->withNotification(FcmNotification::create(
          ' بتعليقك ' . $this->like->user->name . ' اعجب '
        ))->withData([
            'comment_id'=>$this->like->likeable_id,
            'type'=>'like_comment'
        ]);

        Firebase::messaging()->sendMulticast($message,$tokens);
        log::info(' بتعليقك ' . $this->like->user->name . ' اعجب ');
    }
        
    

    /**
     * Get the mail representation of the notification.
     */
    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message'=>'تقاعل' . $this->like->user->name . 'علي تعليقك',
            'like_id'=>$this->like->id,
            'comment_id'=>$this->like->likeable->id,
            'user_name'=>$this->like->user->name,
            'user_id'=>Auth::id(),
        ];
    }
}
