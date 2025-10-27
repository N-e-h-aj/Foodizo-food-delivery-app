<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class OTPVerificationController extends Controller
{
    //
    public function sendOTP(Request $request)
    {
        $user = Auth::user();

        $otp = rand(100000, 999999); // 6-digit OTP
        $user->email_otp = $otp;
        $user->email_otp_expires_at = Carbon::now()->addMinutes(10);
        $user->save();

        // Send the OTP via email
        Mail::raw("This is Your OTP Verofication Mail.\nYour OTP is: $otp", function ($message) use ($user) {
            $message->to($user->email)
                ->subject('Email Verification OTP');
        });

        return redirect()->route('verify.otp.form')->with('status', 'OTP sent to your email.');
    }
    public function showForm()
    {
        return view('auth.verify-email');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $user = Auth::user();
        echo $user->otp;
        if ($user->email_otp !== $request->input('otp')) {
            return back()->withErrors(['otp' => 'Invalid OTP']);
        }

        if (Carbon::now()->greaterThan($user->email_otp_expires_at)) {
            return back()->withErrors(['otp' => 'OTP expired']);
        }

        $user->email_verified_at = now();
        $user->email_otp = null;
        $user->email_otp_expires_at = null;
        $user->email_verified_at = now(); // Optional, if you want to use Laravel's built-in email_verified_at
        $user->save();

        return redirect($user->type . '/dashboard')->with('status', 'Email verified successfully.');
    }
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }
    public function sendForgotOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User not found.']);
        }

        $otp = rand(100000, 999999);
        $user->email_otp = $otp;
        $user->email_otp_expires_at = now()->addMinutes(10);
        $user->save();

        // Send OTP email
        Mail::raw("Your OTP is: $otp", function ($message) use ($user) {
            $message->to($user->email)->subject('Your Password Reset OTP');
        });

        session(['otp_email' => $user->email]);

        return redirect()->route('password.verifyforgot.otp')->with('status', 'OTP sent to your email.');
    }
    public function showOtpForm()
    {
        return view('auth.verify-password-otp');
    }
    public function verifyForgetOtp(Request $request)
    {
        $request->validate(['otp' => 'required|numeric']);

        $user = User::where('email', session('otp_email'))->first();
        print_r($user);
        if (!$user || $user->email_otp !== $request->otp || now()->gt($user->email_otp_expires_at)) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        session(['email_verified_at' => now()]);

        return redirect()->route('password.reset');
    }
    public function showResetForm()
    {
        if (!session('email_verified_at')) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::where('email', session('otp_email'))->first();

        if (!$user) {
            return redirect()->route('password.request')->withErrors(['email' => 'Session expired. Try again.']);
        }

        $user->password = Hash::make($request->password);
        $user->email_otp = null;
        $user->email_otp_expires_at = null;
        $user->save();

        session()->forget(['otp_verified', 'otp_email']);

        return redirect()->route('login')->with('status', 'Password has been reset.');
    }
}
