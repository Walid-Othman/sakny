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

class MessageNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    protected $message;
    public function __construct($message)
    {
        $this->message = $message;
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
        $tokens =$notifiable->devices()->pluck('fcm_token')->toArray();
        if(!$tokens){
            Log::error('للمستخدم  FCM Token لا يوجد');
            return;
        }

        $message =CloudMessage::new()->withNotification(FcmNotification::create(
             ' رساله ' . $this->message->sender->name . 'ارسل اليك'
        ))->withData([
            'conversation_id'=>(String) $this->message->conversation_id,
            'message_id'=>(String) $this->message->id,
            'type'=>'Message'
        ]);
          
        Firebase::messaging()->sendMulticast($message,$tokens);
         log::info(' رساله جديده ' . $this->message->sender->name . ' ارسل اليك');

    }


    /**
     * Get the mail representation of the notification.
     */
    // public function toMail(object $notifiable): MailMessage
    // {
    //     return (new MailMessage)
    //         ->line('The introduction to the notification.')
    //         ->action('Notification Action', url('/'))
    //         ->line('Thank you for using our application!');
    // }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title'=>'رساله جديده',
            'message' =>'ارسل ' . $this->message->sender->name . 'رساله لك',
            'message_id'=>$this->message->id,
            'user_name'=>$this->message->sender->name,
            'user_id'=>Auth::id()
        ];
    }
}
