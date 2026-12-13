<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Throwable;

class RegisteredUserController extends Controller
{
    private const OTP_EXPIRY_MINUTES = 5;

    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $otp = (string) random_int(100000, 999999);

        Session::put('temp_user', [
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
            'otp'        => $otp,
            'expires_at' => now()->addMinutes(self::OTP_EXPIRY_MINUTES)->timestamp,
        ]);

        try {
            $this->sendOtpEmail($validated['email'], $validated['name'], $otp);
        } catch (Throwable $e) {
            Log::error('OTP email delivery failed.', [
                'email' => $validated['email'],
                'error' => $e->getMessage(),
            ]);

            Session::forget('temp_user');

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => 'Unable to send the verification code at this time. Please try again.']);
        }

        return redirect()->route('otp.view');
    }

    public function otpView(): View
    {
        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $tempUser = Session::get('temp_user');

        if (! $tempUser) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Your verification session has expired. Please register again.']);
        }

        if (now()->timestamp > $tempUser['expires_at']) {
            Session::forget('temp_user');

            return redirect()->route('register')
                ->withErrors(['email' => 'Your verification code has expired. Please register again.']);
        }

        if (! hash_equals($tempUser['otp'], trim($request->otp))) {
            return back()->withErrors(['otp' => 'The verification code you entered is incorrect.']);
        }

        $user = User::create([
            'name'              => $tempUser['name'],
            'email'             => $tempUser['email'],
            'password'          => $tempUser['password'],
            'email_verified_at' => now(),
        ]);

        Session::forget('temp_user');
        Auth::login($user);

        return redirect()->route('index');
    }

    private function sendOtpEmail(string $email, string $name, string $otp): void
    {
        $appName = config('app.name', 'Laravel');
        $expiry  = self::OTP_EXPIRY_MINUTES;

        $messageBody = <<<TEXT
        Dear {$name},

        Thank you for registering with {$appName}. To complete your account setup, please verify your email address using the One-Time Password (OTP) below:

        Verification Code: {$otp}

        This code is valid for {$expiry} minutes. For your security, please do not share this code with anyone.

        If you did not create an account with {$appName}, please disregard this email.

        Best regards,
        The {$appName} Team
        TEXT;

        Mail::raw($messageBody, function ($message) use ($email, $appName) {
            $message->to($email)
                    ->subject("{$appName} - Email Verification Code");
        });
    }
}