<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\OtpNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            // Store user email in session for OTP verification
            $request->session()->put('otp_email', $credentials['email']);
            $request->session()->save(); // Explicitly save the session
            
            // Get the user
            $user = Auth::user();
            
            // Generate a 6-digit numeric OTP
            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            // Save OTP to user with expiration time (10 minutes)
            $user->otp = $otp;
            $user->otp_expires_at = now()->addMinutes(10);
            $user->save();

            // Send OTP via email automatically
            $user->notify(new OtpNotification($otp));
            
            // Log for debugging
            \Log::info('Redirecting to OTP form', [
                'user_id' => $user->id,
                'email' => $credentials['email'],
                'session_otp_email' => $request->session()->get('otp_email')
            ]);
            
            // Redirect to OTP verification page
            return redirect()->route('otp.form')->with('status', 'OTP has been sent to your email');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }
}