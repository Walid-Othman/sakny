<?php 
namespace App\Services\Sakan;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleRegisterService {

public function redirectGoogle(){
  
    return Socialite::driver('google')->stateless()->redirect();
}
    
public function callbackGoogle(){
    $googleUser = Socialite::driver('google')->stateless()->user();
    
    $user = User::updateOrCreate([
        'email'=>$googleUser->email
        ],
        [
        'google_id'=>$googleUser->id,    
        'name'=>$googleUser->name,
        'password'=>Hash::make(Str::random(16)),
        'email_verified_at'=>now(),
        ]);
    //  $user->update(['google_id'=>$googleUser->id]);
    //  $user->save();
    $token = $user->createToken('Auth_token')->plainTextToken;
    return (['user'=>$user,'token'=>$token]);
}

}