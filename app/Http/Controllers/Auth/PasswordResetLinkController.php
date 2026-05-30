<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordResetLinkController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        // 1. توليد رقم عشوائي من 6 أرقام
        $otp = rand(100000, 999999);

        // 2. تخزين الكود في جدول password_reset_tokens (أو جدول مخصص)
        // نستخدم التحديث أو الإنشاء لضمان وجود كود واحد فقط صالح
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                // 'token' => $otp, // سنخزن الرقم مكان التوكن
                'token' => Hash::make($otp), // سنخزن الرقم مكان التوكن
                'created_at' => now()
            ]
        );

        // 3. إرسال الكود عبر الإيميل (نص بسيط أو Mailable)
        Mail::raw("كود إعادة تعيين كلمة المرور الخاص بك هو: $otp", function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('كود إعادة تعيين كلمة المرور');
        });

        return response()->json([
            'message' => 'تم إرسال كود التحقق إلى بريدك الإلكتروني.'
        ]);
    }
}