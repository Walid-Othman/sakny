<?php

namespace App\Providers;
use Illuminate\Support\Facades\Notification;
use App\Notifications\LikeSakanNotification;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            return config('app.frontend_url')."/password-reset/$token?email={$notifiable->getEmailForPasswordReset()}";
        });

        Relation::morphMap([
            'comment'=>\App\Models\Comment::class,
            'sakan'=>\App\Models\Sakan::class,
        ]);
        Notification::extend('fcm', function ($app) {
        return new \App\Channels\FcmChannel(); 
    });
    }

    
}
