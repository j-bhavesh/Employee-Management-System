<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpResetMail;
use App\Models\PasswordOtpReset;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OtpPasswordResetController extends Controller
{
    public function showRequestForm()
    {
        return view('auth.otp-request');
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email', 'exists:users,email']]);

        PasswordOtpReset::where('email', $request->email)->delete();

        $otp = (string) random_int(100000, 999999);

        PasswordOtpReset::create([
            'email' => $request->email,
            'otp' => Hash::make($otp),
            'expires_at' => Carbon::now()->addMinutes(10),
        ]);

        try {
            Mail::to((string) $request->email)->send(new OtpResetMail($otp));
        } catch (\Throwable $exception) {
            Log::error('OTP email failed', ['error' => $exception->getMessage()]);

            return back()->withErrors(['email' => 'Failed to send OTP email. Please try again.']);
        }

        return to_route('password.otp.verify.form')
            ->with('status', 'OTP sent to your registered email address.')
            ->with('email', $request->email);
    }

    public function showVerifyForm(Request $request)
    {
        return view('auth.otp-verify', ['email' => $request->session()->get('email')]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $otpRecord = PasswordOtpReset::where('email', $request->email)->latest()->first();

        if (! $otpRecord || $otpRecord->is_used || Carbon::now()->greaterThan($otpRecord->expires_at)) {
            return back()->withErrors(['otp' => 'OTP is invalid or expired.']);
        }

        if (! Hash::check($request->otp, $otpRecord->otp)) {
            return back()->withErrors(['otp' => 'OTP does not match.']);
        }

        User::where('email', $request->email)->update(['password' => Hash::make($request->password)]);
        $otpRecord->update(['is_used' => true]);

        return to_route('login')->with('status', 'Password has been reset.');
    }
}
