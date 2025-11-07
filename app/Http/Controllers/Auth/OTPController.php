<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;

class OTPController extends Controller
{

    //check OTP
    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|numeric',
        ]);

        // بنجيب الكود اللي كان متخزن في الكاش باسم otp_email
        $cachedOtp = Cache::get('otp_' . $request->email);

        if (!$cachedOtp) {
            return response()->json([
                'status' => false,
                'message' => 'OTP expired or not found.'
            ], 404);
        }

        if ($cachedOtp != $request->otp) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP.'
            ], 400);
        }



        //  لو الكود صح نحذف الكاش
        Cache::forget('otp_' . $request->email);
         //  تحديث حالة الإيميل كـ Verified
        $user = \App\Models\User::where('email', $request->email)->first();
        if ($user) {
            $user->update(['email_verified_at' => now()]);
        }

        return response()->json([
            'status' => true,
            'message' => 'OTP verified successfully.'
        ]);
    }
}
