<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\OtpNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OtpController extends Controller
{
    public function showOtpForm()
    {
        // Log for debugging
        \Log::info('Checking OTP form access', [
            'session_has_otp_email' => session()->has('otp_email'),
            'session_otp_email' => session()->get('otp_email'),
            'is_authenticated' => Auth::check()
        ]);
        
        // Check if email is in session
        if (!session()->has('otp_email')) {
            return redirect()->route('login');
        }
        
        return view('auth.otp');
    }
    
    public function sendOtp(Request $request)
    {
        // Get email from session
        $email = $request->session()->get('otp_email');
        
        // If no email in session, redirect to login
        if (!$email) {
            return redirect()->route('login');
        }

        $user = User::where('email', $email)->first();

        // Generate a 6-digit numeric OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Save OTP to user with expiration time (10 minutes)
        $user->otp = $otp;
        $user->otp_expires_at = now()->addMinutes(10);
        $user->save();

        // Send OTP via email
        $user->notify(new OtpNotification($otp));

        return back()->with('success', 'OTP sent to your email address');
    }
    
    public function verifyOtp(Request $request)
    {
        // Get email from session
        $email = $request->session()->get('otp_email');
        
        // If no email in session, redirect to login
        if (!$email) {
            return redirect()->route('login');
        }

        $request->validate([
            'otp' => 'required|string',
        ]);

        $user = User::where('email', $email)->first();

        // Check if OTP is valid and not expired
        if ($user && $user->otp === $request->otp && $user->otp_expires_at > now()) {
            // Clear OTP
            $user->otp = null;
            $user->otp_expires_at = null;
            $user->save();

            // Remove email from session
            $request->session()->forget('otp_email');
            $request->session()->save(); // Explicitly save the session

            // Log in the user
            Auth::login($user);

            // Redirect admin users to admin dashboard, others to shop
            if ($user->is_admin) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('shop.index'));
        }

        return back()->withErrors(['otp' => 'Invalid or expired OTP']);
    }
}