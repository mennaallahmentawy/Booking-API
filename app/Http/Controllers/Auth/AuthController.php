<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\VerifyEmailOtp;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResorce;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        //validtion
        $validator = Validator::make($request->all(),
        [
            "name"      => "required|string|max:255",
            "email"     => "required|string|email|unique:users,email",
            "password"  => "required|min:8",
            "role"      => "nullable",
        ]);

        if($validator->fails()){
            return response()->json([
                "success"  => false,
                "errors"   =>$validator->errors()
            ],422);
        }

        // $request->validate([
        //     "name"      => "required|string|max:255",
        //     "email"     => "required|string|email|unique:users,email",
        //     "password"  => "required|min:8",
        //     "role"      => "nullable",
        // ]);

        //create

        $user = User::create([
            "name"       =>$request->name,
            "email"      =>$request->email,
            "password"   =>Hash::make($request->password),
            "role"       =>$request->role ?? 'user',
        ]);

        //otp
        $otp = rand(100000, 999999);
        Cache::put('otp_' . $user->email, $otp, now()->addMinutes(10));

        //send email
        Mail::to($user->email)->send(new VerifyEmailOtp($otp));

         

        //responce

        return response()->json([
             "success"  => true,
             "message" => "User registered successfully. Please verify your email.",
             "user"     => new UserResorce($user),
        ],201);


    }

    public function login(Request $request)
    {
        //validate
        $request->validate([
            "email" => "required|email",
            "password" => "required|min:8",
        ]);

        //select
        $user = User::where('email',$request->email)->first();

        //check
        if(!$user || !Hash::check($request->password, $user->password))
        {
            return response()->json([
                "sucess"  => false,
                "message" => "Invalid Credentials",
            ],422);
        }

        //check verified email
         if (is_null($user->email_verified_at)) {
            return response()->json([
                'success' => false,
                'message' => 'Please verify your email first.',
            ], 403);
        }

        //Auth
        $token = $user->createToken('API Token')->plainTextToken;

        //responce
        return response()->json([
            'success' => true,
            'user' => new UserResorce($user),
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        // $user = Auth::user();
        // dd($user);

        // $user = Auth::logout();

        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => "logout successfully",
        ]);
    }


}
