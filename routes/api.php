<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ConversationsController;
use App\Http\Controllers\FacebookController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SakanController;
use App\Http\Controllers\UserDeviceController;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Dom\Comment;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});




// مسارات الضيوف (Guest) - لا يحتاج المستخدم لتسجيل دخول
Route::middleware('guest')->group(function () {
    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->name('register');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login');

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');

    Route::get('auth/google/redirect',[GoogleController::class,'googleRedirect']);    
    Route::get('auth/google/callback',[GoogleController::class,'googleCallback']);    
    Route::get('auth/facebook/redirect',[FacebookController::class,'redirectFacebook']);    
    Route::get('auth/facebook/callback',[FacebookController::class,'callbackFacebook']);    
});


// مسارات المصادقة (Authenticated) - يجب استخدام middleware الخاص بـ API (مثل sanctum)
Route::middleware('auth:sanctum')->group(function () {
    
    // التحقق من الإيميل (الرابط الذي يضغط عليه المستخدم)
    // ملاحظة: جعلناه GET لأنه غالباً ما يتم فتحه من المتصفح عبر رابط الإيميل
    Route::get('/verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    // إعادة إرسال رابط التحقق
    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    // تسجيل الخروج
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

        Route::get('sakans/filter', [SakanController::class, 'filter']);
        Route::apiResource('sakans', SakanController::class);
        Route::post('sakans/{sakan_id}/comments',[CommentController::class,'store']);
        // Route::post('comments/{comment_id}/reply',[CommentController::class,'replyComment']);
        Route::apiResource('comments', CommentController::class)->only(['update','destroy']);
        Route::post('sakans/{id}/like',[LikeController::class,'Like']);
        Route::post('commetn/{id}/like',[LikeController::class,'Like']);
        Route::get('notifications',[NotificationController::class,'index']);
        Route::post('notifications/{id}/mark-as-read',[NotificationController::class,'markAsRead']);
        Route::post('notifications/{id}/distroy',[NotificationController::class,'destroy']);
        Route::apiResource('tokenFcm',UserDeviceController::class);
        Route::post('openConversation',[ConversationsController::class, 'conversation']);
        Route::post('sendMessage',[MessageController::class,'storeMessage']);
        Route::get('conversation/{id}/messages',[MessageController::class,'getAllMessages']);
        Route::get('conversations',[ConversationsController::class,'getAllConversation']);
        Route::delete('message/{id}/delete',[MessageController::class,'deleteMessage']);
        Route::put('message/{id}/update',[MessageController::class,'update']);
        Route::get('message/{id}',[MessageController::class,'getMessage']);
        });


// Route::get('/firebase-test', function () {

//     $database = Firebase::database();

//     $database->getReference('test')->set([
//         'status' => 'connected',
//         'time' => now()->toDateTimeString(),
//     ]);

//     return 'Firebase Connected ✅';
// });
