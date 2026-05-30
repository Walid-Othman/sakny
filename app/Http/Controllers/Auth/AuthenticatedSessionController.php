<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        $user = User::where('email',$request->email)->first();
         if(!$user||!Auth::attempt($request->only('email','password'))){
            return response()->json(['Message'=>'wrong email or password'],401);
         }
         $token = $user->createToken('user_token')->plainTextToken;
         return response()->json(['message'=>'Logged in successfully','User'=>$user,'Token'=>$token],200);
        
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['Message'=>'Logged out successfully'],200);
    }
}
