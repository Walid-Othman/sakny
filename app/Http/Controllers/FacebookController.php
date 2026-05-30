<?php

namespace App\Http\Controllers;

use App\Services\Sakan\FacebookRegisterService;
use Illuminate\Http\Request;

class FacebookController extends Controller
{

protected $facebookRegisterService;
    public function __construct(FacebookRegisterService $facebookRegisterService)
    {
        $this->facebookRegisterService = $facebookRegisterService;
    }

    public function redirectFacebook(){
        return $this->facebookRegisterService->facebookRedirect();
    }

    public function callbackFacebook(){
        try{
            $user = $this->facebookRegisterService->facebookcallback();
            return response()->json($user,201);
        }catch(\Exception $e){
            return response()->json([
            'status'=>'error',
            'message'=>$e->getMessage()
            ]);
        }
    }
}
