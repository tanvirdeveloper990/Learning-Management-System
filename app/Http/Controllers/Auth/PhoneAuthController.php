<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PhoneOtp;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PhoneAuthController extends Controller
{
    // OTP কতক্ষণ valid থাকবে (মিনিট) এবং resend এর জন্য কতক্ষণ wait করতে হবে (সেকেন্ড)
    const OTP_EXPIRE_MINUTES = 5;
    const RESEND_WAIT_SECONDS = 60;

    /* ================= REGISTRATION ================= */

    public function showRegisterForm()
    {
        return view('auth.phone-register');
    }

   public function sendRegisterOtp(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'phone'    => ['required', 'string', 'regex:/^(?:\+?880|0)1[3-9]\d{8}$/', 'unique:users,phone'],
        // ✅ NEW: email এখন required, format valid, আর অন্য কোনো user এর সাথে ডুপ্লিকেট না
        'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        'password' => 'required|min:6|confirmed',
    ], [
        'phone.regex'  => 'সঠিক বাংলাদেশি ফোন নম্বর দিন (যেমন 01XXXXXXXXX)।',
        'phone.unique' => 'এই ফোন নম্বর দিয়ে ইতিমধ্যে একটি অ্যাকাউন্ট আছে।',
        'email.unique' => 'এই ইমেইল দিয়ে ইতিমধ্যে একটি অ্যাকাউন্ট আছে।',
    ]);
 
    $phone = $request->phone;
 
    // ✅ Throttle — একই নম্বরে বারবার OTP পাঠানো আটকানো
    $recent = PhoneOtp::where('phone', $phone)
        ->where('purpose', 'register')
        ->latest()
        ->first();
 
    if ($recent && $recent->created_at->diffInSeconds(now()) < self::RESEND_WAIT_SECONDS) {
        $wait = self::RESEND_WAIT_SECONDS - $recent->created_at->diffInSeconds(now());
        return back()->withErrors(['phone' => "আবার OTP পাঠাতে {$wait} সেকেন্ড অপেক্ষা করুন।"])->withInput();
    }
 
    $otp = (string) random_int(100000, 999999);
 
    // আগের unverified OTP গুলো মুছে ফেলা
    PhoneOtp::where('phone', $phone)->where('purpose', 'register')->delete();
 
    PhoneOtp::create([
        'phone'      => $phone,
        'otp'        => $otp,
        'purpose'    => 'register',
        'payload'    => json_encode([
            'name'     => $request->name,
            'phone'    => $phone,
            'email'    => $request->email, // ✅ NEW
            'password' => Hash::make($request->password),
        ]),
        'expires_at' => now()->addMinutes(self::OTP_EXPIRE_MINUTES),
    ]);
 
    $sent = SmsService::sendOtp($phone, $otp);
 
    if (!$sent) {
        return back()->withErrors(['phone' => 'OTP পাঠাতে সমস্যা হয়েছে, আবার চেষ্টা করুন।'])->withInput();
    }
 
    session(['otp_phone' => $phone, 'otp_purpose' => 'register']);
 
    return redirect()->route('phone.register.verify.form');
}

    // ধাপ ২: OTP verify ফর্ম দেখানো
    public function showRegisterOtpForm()
    {
        if (!session('otp_phone') || session('otp_purpose') !== 'register') {
            return redirect()->route('phone.register');
        }

        return view('auth.phone-register-otp', ['phone' => session('otp_phone')]);
    }

   
   
   
   public function verifyRegisterOtp(Request $request)
{
    $request->validate([
        'otp' => 'required|digits:6',
    ]);
 
    $phone = session('otp_phone');
 
    if (!$phone || session('otp_purpose') !== 'register') {
        return redirect()->route('phone.register');
    }
 
    $record = PhoneOtp::where('phone', $phone)
        ->where('purpose', 'register')
        ->where('otp', $request->otp)
        ->latest()
        ->first();
 
    if (!$record) {
        return back()->withErrors(['otp' => 'ভুল OTP দেওয়া হয়েছে।']);
    }
 
    if ($record->isExpired()) {
        return back()->withErrors(['otp' => 'OTP এর মেয়াদ শেষ হয়ে গেছে, আবার পাঠান।']);
    }
 
    $payload = json_decode($record->payload, true);
 
    // Race-condition safety: এই ফাঁকে অন্য কেউ একই ফোনে/ইমেইলে register করে ফেলেনি তো
    if (User::where('phone', $payload['phone'])->exists() ||
        (!empty($payload['email']) && User::where('email', $payload['email'])->exists())
    ) {
        $record->delete();
        session()->forget(['otp_phone', 'otp_purpose']);
        return redirect()->route('login')->with('error', 'এই ফোন নম্বর বা ইমেইল দিয়ে ইতিমধ্যে অ্যাকাউন্ট তৈরি হয়ে গেছে।');
    }
 
    $user = User::create([
        'name'              => $payload['name'],
        'phone'             => $payload['phone'],
        // ✅ NEW: এখন সত্যিকারের email সেভ হচ্ছে (synthetic placeholder আর দরকার নেই)
        'email'             => $payload['email'],
        'password'          => $payload['password'], // আগে থেকেই hashed
        'username'          => 'user_' . Str::random(8),
        'phone_verified_at' => now(),
    ]);
 
    $record->update(['verified_at' => now()]);
    $record->delete();
 
    session()->forget(['otp_phone', 'otp_purpose']);
 
    event(new Registered($user));
    Auth::login($user);
 
    return redirect()->intended('/')->with('success', 'রেজিস্ট্রেশন সফল হয়েছে!');
}
   
   
    /* ================= RESEND (registration & reset — শেয়ার্ড) ================= */

    public function resendOtp(Request $request)
    {
        $purpose = session('otp_purpose');
        $phone   = session('otp_phone');

        if (!$phone || !$purpose) {
            return response()->json(['success' => false, 'message' => 'Session expired, আবার শুরু করুন।'], 422);
        }

        $recent = PhoneOtp::where('phone', $phone)->where('purpose', $purpose)->latest()->first();

        if ($recent && $recent->created_at->diffInSeconds(now()) < self::RESEND_WAIT_SECONDS) {
            $wait = self::RESEND_WAIT_SECONDS - $recent->created_at->diffInSeconds(now());
            return response()->json(['success' => false, 'message' => "আবার OTP পাঠাতে {$wait} সেকেন্ড অপেক্ষা করুন।"], 422);
        }

        $otp = (string) random_int(100000, 999999);

        // পুরনো payload (registration হলে) ধরে রেখে নতুন OTP বসানো
        $oldPayload = optional($recent)->payload;

        PhoneOtp::where('phone', $phone)->where('purpose', $purpose)->delete();

        PhoneOtp::create([
            'phone'      => $phone,
            'otp'        => $otp,
            'purpose'    => $purpose,
            'payload'    => $oldPayload,
            'expires_at' => now()->addMinutes(self::OTP_EXPIRE_MINUTES),
        ]);

        $sent = SmsService::sendOtp($phone, $otp);

        return response()->json(['success' => $sent, 'message' => $sent ? 'OTP আবার পাঠানো হয়েছে।' : 'পাঠাতে সমস্যা হয়েছে।']);
    }

    /* ================= FORGOT PASSWORD ================= */

    public function showForgotForm()
    {
        return view('auth.phone-forgot-password');
    }

    // ধাপ ১: ফোন নম্বর দিয়ে OTP চাওয়া
    public function sendForgotOtp(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'string', 'exists:users,phone'],
        ], [
            'phone.exists' => 'এই ফোন নম্বরে কোনো অ্যাকাউন্ট পাওয়া যায়নি।',
        ]);

        $phone = $request->phone;

        $recent = PhoneOtp::where('phone', $phone)->where('purpose', 'reset')->latest()->first();

        if ($recent && $recent->created_at->diffInSeconds(now()) < self::RESEND_WAIT_SECONDS) {
            $wait = self::RESEND_WAIT_SECONDS - $recent->created_at->diffInSeconds(now());
            return back()->withErrors(['phone' => "আবার OTP পাঠাতে {$wait} সেকেন্ড অপেক্ষা করুন।"])->withInput();
        }

        $otp = (string) random_int(100000, 999999);

        PhoneOtp::where('phone', $phone)->where('purpose', 'reset')->delete();

        PhoneOtp::create([
            'phone'      => $phone,
            'otp'        => $otp,
            'purpose'    => 'reset',
            'expires_at' => now()->addMinutes(self::OTP_EXPIRE_MINUTES),
        ]);

        $sent = SmsService::sendOtp($phone, $otp);

        if (!$sent) {
            return back()->withErrors(['phone' => 'OTP পাঠাতে সমস্যা হয়েছে, আবার চেষ্টা করুন।'])->withInput();
        }

        session(['otp_phone' => $phone, 'otp_purpose' => 'reset']);

        return redirect()->route('phone.forgot.verify.form');
    }

    // ধাপ ২: OTP + নতুন পাসওয়ার্ড ফর্ম
    public function showResetForm()
    {
        if (!session('otp_phone') || session('otp_purpose') !== 'reset') {
            return redirect()->route('phone.forgot');
        }

        return view('auth.phone-reset-password', ['phone' => session('otp_phone')]);
    }

    // ধাপ ৩: OTP verify + password reset — একসাথেই করা হচ্ছে
    public function resetPassword(Request $request)
    {
        $request->validate([
            'otp'      => 'required|digits:6',
            'password' => 'required|min:6|confirmed',
        ]);

        $phone = session('otp_phone');

        if (!$phone || session('otp_purpose') !== 'reset') {
            return redirect()->route('phone.forgot');
        }

        $record = PhoneOtp::where('phone', $phone)
            ->where('purpose', 'reset')
            ->where('otp', $request->otp)
            ->latest()
            ->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'ভুল OTP দেওয়া হয়েছে।']);
        }

        if ($record->isExpired()) {
            return back()->withErrors(['otp' => 'OTP এর মেয়াদ শেষ হয়ে গেছে, আবার পাঠান।']);
        }

        $user = User::where('phone', $phone)->first();

        if (!$user) {
            return redirect()->route('phone.forgot')->withErrors(['phone' => 'ব্যবহারকারী পাওয়া যায়নি।']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        $record->update(['verified_at' => now()]);
        $record->delete();

        session()->forget(['otp_phone', 'otp_purpose']);

        return redirect()->route('login')->with('success', 'পাসওয়ার্ড পরিবর্তন সফল হয়েছে! এখন লগইন করুন।');
    }
}