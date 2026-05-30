<?php

namespace App\Notifications;

use Google\Cloud\Core\Report\CloudRunJobMetadataProvider;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FcmNotification;
use Kreait\Laravel\Firebase\Facades\Firebase;

class SakanCommentNotification extends Notification
{
    use Queueable;
    protected $comment;
    /**
     * Create a new notification instance.
     */
    public function __construct($comment)
    {
        $this->comment = $comment;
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
        ' علي منشورك ' . $this->comment->user->name . ' علق '
    ))->withData([
        'post_id'=>$this->comment->sakan_id,
        'type'=>'comment_post'
    ]);

    Firebase::messaging()->sendMulticast($message,$tokens);
    log::info(' علي منشورك ' . $this->comment->user->name . ' علق ');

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
            'message'=>'قام' . $this->comment->user->name . 'علي منشورك',
            'comment_id'=>$this->comment->id,
            'Sakan_id'=>$this->comment->sakan_id,
            'user_name'=>$this->comment->user->name

        ];
    }
}
