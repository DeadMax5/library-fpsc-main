<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class OtpController extends Controller
{
    public function showVerifyForm()
    {
        if (!session()->has('auth_otp_user_id')) {
            return redirect()->route('login');
        }
        
        $userId = session('auth_otp_user_id');
        $user = User::find($userId);
        
        if (!$user) {
            return redirect()->route('login');
        }

        $remaining_seconds = 0;
        if ($user->otp_expires_at) {
            $remaining_seconds = now()->diffInSeconds($user->otp_expires_at, false);
        }

        // If expired (negative seconds), set to 0
        if ($remaining_seconds < 0) {
            $remaining_seconds = 0;
        }

        return view('auth.verify-otp', ['remaining_seconds' => $remaining_seconds]);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        if (!session()->has('auth_otp_user_id')) {
             return redirect()->route('login')->with('error', 'Session expired. Please login again.');
        }

        $userId = session('auth_otp_user_id');
        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('login')->with('error', 'User not found.');
        }

        if ($user->otp_code === $request->otp) {
            
            // Check expiry
            if ($user->otp_expires_at < now()) {
                 return back()->with('error', 'OTP has expired. Please request a new one (not implemented yet, re-register if stuck).');
            }

            // Verify User
            $user->otp_code = null;
            $user->otp_expires_at = null;
            $user->email_verified_at = now(); // Mark as verified
            $user->status = 'active'; // Activate user
            $user->save();

            // Auth::login($user); // User requested redirect to login page instead of auto-login
            session()->forget('auth_otp_user_id');

            return redirect()->route('login')->with('success', 'Email verified successfully! Please login.');
        }

        return back()->with('error', 'Invalid OTP code.');
    }

    public function resend()
    {
        if (!session()->has('auth_otp_user_id')) {
            return redirect()->route('login');
        }

        $userId = session('auth_otp_user_id');
        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('login')->with('error', 'User not found.');
        }

        // Generate new OTP
        $otp = rand(100000, 999999);
        $user->otp_code = $otp;
        $user->otp_expires_at = now()->addMinutes(10);
        $user->save();

        // Log OTP (simulating email)
        // Log OTP (simulating email) - redacted for security
        \Illuminate\Support\Facades\Log::info("Resent OTP to user {$user->email}");

        // Send Email (Try/Catch)
        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\OtpMail($otp));
        } catch (\Exception $mailEx) {
            \Illuminate\Support\Facades\Log::error("Failed to resend OTP mail: " . $mailEx->getMessage());
        }

        return back()->with('success', 'A new OTP has been sent to your email.');
    }
}
