<?php

namespace App\Http\Controllers;

use App\Services\Sakan\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
     protected $notificationService ;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
   
    }

    public function index(){
             try{
               $data =  $this->notificationService->getAllNotifactions();
                 return response()->json($data,200);
                 }catch(\Exception $e){
            return response()->json(['message'=>$e->getMessage()]);
        }
        
    }

    public function markAsRead( $id){

         try{
              $result =  $this->notificationService->readNotification($id);
                $status = ($result['message'] == 'الاشعار غير موجود') ? 404 : 200;
                return response()->json($result,$status);
                 }catch(\Exception $e){
            return response()->json(['message'=>$e->getMessage()]);
        }
    }

    public function destroy($id){
        try{
            $result = $this->notificationService->deleteNotfication($id);
            return response()->json([
                'message'=>$result['message']
            ],200);
        }catch(\Exception $e){

            return response()->json([
                'message'=> $e->getMessage()
            ]);
        }
    }
}
