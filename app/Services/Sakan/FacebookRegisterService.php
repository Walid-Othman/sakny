<?php 
namespace App\Services\Sakan;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class FacebookRegisterService{

public function facebookRedirect(){
    return Socialite::driver('facebook')->stateless()->redirect();
}

public function facebookcallback(){
    $facebookUser = Socialite::driver('facebook')->stateless()->user();
    $user = User::updateOrCreate([
        'email'=>$facebookUser->email,
    ],
    [
     'facebook_id'=>$facebookUser->id,
     'name'=>$facebookUser->name,
    'password'=>Hash::make(Str::random(16)),  
    'email_verified_at' => now(),
    ]);
    // $user->update(['facebook_id'=>$facebookUser->id]);
    // $user->save();
    $token = $user->createToken('Auth_token')->plainTextToken;
    return [
        'user'=>$user,
        'token'=>$token
    ];
}
}