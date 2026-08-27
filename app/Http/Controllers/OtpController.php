<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Election;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class OtpController extends Controller
{
    public function showVerifyForm(Election $election)
    {
        $user = Auth::user();

        if (!$user->otp || now()->greaterThan($user->otp_expires_at)) {
            $this->generateAndSendOtp($user);
        }

        return view('verify_otp', compact('election'));
    }

    public function verifyOtp(Request $request, Election $election)
    {
        $request->validate(['otp' => 'required|numeric']);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($request->otp == $user->otp && now()->lessThanOrEqualTo($user->otp_expires_at)) {
            
            session(['otp_verified_for_' . $election->id => true]);
            
            $user->update(['otp' => null, 'otp_expires_at' => null]);

            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Invalid or expired code. Please try again.');
    }

    public function resendOtp(Election $election)
    {
        $key = 'resend-otp-' . Auth::id();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->with('error', "Too many attempts. Please try again in {$seconds} seconds.");
        }

        RateLimiter::hit($key, 60);

        try {
            $this->generateAndSendOtp(Auth::user());
            return back()->with('success', 'A new verification code has been sent to your email.');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Mailtrap rate limit reached. Please wait a few seconds before requesting another code.');
        }
    }

    private function generateAndSendOtp($user)
    {
        $code = rand(100000, 999999);
        
        /** @var \App\Models\User $user */
        $user->update([
            'otp' => $code,
            'otp_expires_at' => now()->addMinutes(10)
        ]);
        
        Mail::to($user->email)->send(new OtpMail($code));
    }
}