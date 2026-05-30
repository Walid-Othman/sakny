<?php

namespace App\Http\Controllers;

use App\Services\Sakan\GoogleRegisterService;
use Illuminate\Http\Request;

class GoogleController extends Controller
{
    protected $googleRegisterService;
    public function __construct(GoogleRegisterService $googleRegisterService){
     $this->googleRegisterService = $googleRegisterService;
    }

    public function googleRedirect(){
        return $this->googleRegisterService->redirectGoogle();
    }

    public function googleCallback(){
        try{
            $user = $this->googleRegisterService->callbackGoogle();
            return response()->json($user,201);
        }catch(\Exception $e){
            return response()->json([
                'status'=>'error',
                'message'=>$e->getMessage()
            ]);
        }
    }
 
}
