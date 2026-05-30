<?php
namespace App\Services\Sakan;

use Illuminate\Support\Facades\Auth;

class NotificationService 
{

public function getAllNotifactions(){
    $user = Auth::user();
    $unreadCount = $user->unreadNotifications->count();
    $notifications = $user->notifications;
    return [
        'unread_count' => $unreadCount,
        'notifications'=>$notifications,
    ];
    
    }

    public function readNotification($id){
     /** @var \App\Models\User $user */
    $user = Auth::user();
    $notification = $user->notifications()->find($id);
    if($notification && $user->id === $notification->notifiable_id){
        if($notification->unread()){

            $notification->markAsRead();
            }
            return  [
                    'message'=>'تمت العمليه بنجاح'
                ]
            ;
        
    }

return ['message' => 'عفواً، لا تملك صلاحية الوصول لهذا الإشعار'];
    }

    public function deleteNotfication($id){
    /** @var \App\Models\User $user */
    $user = Auth::user();
    $notification = $user->notifications()->find($id);
    if($notification && $notification->notifiable_id === $user->id){
        $notification->delete();
     return   [
            'message'=>'تم حذف الاشعار بنجاح'
        ];
    }
    return ['message'=>'عفوأ, لا تملك صلاحيه لحذف هذا الاشعار'];

    }


}