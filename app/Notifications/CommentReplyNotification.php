<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FcmNotification;
use Kreait\Laravel\Firebase\Facades\Firebase;

class CommentReplyNotification extends Notification
{
    use Queueable;
protected $reply;
    /**
     * Create a new notification instance.
     */
    public function __construct($reply)
    {
        $this->reply = $reply;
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
           ' علي تعليقك ' . $this->reply->user->name . ' رد '
        ))->withData([
            'post_id'=>$this->reply->sakan_id,
            'Comment_id'=>$this->reply->parent_id,
            'type'=>'reply_to_comment'
        ]);

        Firebase::messaging()->sendMulticast($message,$tokens);

        Log::info(' علي تعليقك ' . $this->reply->user->name . ' رد ');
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
            'message'=>'قام'.$this->reply->user->name.' بالرد علي تعليقك',
            'reply_id'=>$this->reply->id,
            'parent_id'=>$this->reply->parent_id,
            'user_id'=>$this->reply->user->id,
            'user_name'=>$this->reply->user->name
        ];
    }
}
