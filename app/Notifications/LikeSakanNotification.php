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

class LikeSakanNotification extends Notification
{
    use Queueable;
protected $like;
    /**
     * Create a new notification instance.
     */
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
        if(empty($tokens)){
            Log::error('للمستخدم  FCM Token لا يوجد');
            return;
        }
       
            $message = CloudMessage::new()->withNotification(FcmNotification::create(
                ' مع منشورك ' . $this->like->user->name . ' تقاعل ' 
            ))->withData([
                'sakan_id'=>$this->like->likeable_id,
                'type'=>'like_sakan'
            ]);
            Firebase::messaging()->sendMulticast($message,$tokens);
            Log::info(' مع منشورك ' . $this->like->user->name . ' تفاعل ');
        
    }

   
    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $sakan = $this->like->likeable;
        return [
            'message' => 'تفاعل' . $this->like->user->name . 'مع منشورك' ,
            'like_id' => $this->like->id,
            'Sakan_id' => $sakan->id,
            'user_name' => $this->like->user->name,
            'user_id' => Auth::id()
        ];
    }
}
