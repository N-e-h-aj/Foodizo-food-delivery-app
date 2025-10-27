<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOTPIsVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

         if (! $user->email_verified_at) {
            // Avoid redirect loop if already on OTP page
            if (! $request->is('verify-otp') && ! $request->is('logout') && ! $request->is('resend-otp')) {
                return redirect()->route('verify.otp.form')
                    ->with('status', 'Please verify your email with the OTP.');
            }
        }

        return $next($request);
    }
}
