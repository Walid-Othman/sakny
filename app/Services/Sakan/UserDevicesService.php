<?php
namespace App\Services\Sakan;

use App\Models\UserDevice;
use Illuminate\Support\Facades\Auth;

class UserDevicesService{
    

public function StoreToTokenFcm( $data)
{
    $user_id = Auth::id();
   
 return   UserDevice::updateOrCreate([
          'user_id'=>$user_id,
          'fcm_token'=>$data['fcm_token'],
          'device_type'=>$data['devic_type']??null
        ]);
       
}
}
