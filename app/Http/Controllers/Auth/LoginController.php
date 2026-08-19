<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'], 
            'password' => ['required'],
        ]);

        // Visual Captcha Verification
        $selectedIcon = $request->input('captcha_icon'); 
        $targetIcon = session('captcha_target');
        
        if (!$selectedIcon || !$targetIcon) {
             return back()->withErrors(['captcha' => 'يرجى إكمال اختبار التحقق.']);
        }

        // Rate Limiting
        $rateLimitKey = 'login-captcha:' . $request->ip();
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($rateLimitKey);
             return back()->withErrors(['captcha' => 'محاولات كثيرة جداً. يرجى الانتظار ' . $seconds . ' ثانية.'])->withInput();
        }

        if ($selectedIcon !== $targetIcon) {
            \Illuminate\Support\Facades\RateLimiter::hit($rateLimitKey);
            return back()->withErrors(['captcha' => 'اختيار خاطئ، يرجى المحاولة مرة أخرى.'])->withInput();
        }
        
        \Illuminate\Support\Facades\RateLimiter::clear($rateLimitKey);

        if (Auth::attempt($request->only('email', 'password'), $request->remember)) {
            $user = Auth::user();

            if ($user->status === 'pending') {
                Auth::logout();
                session(['auth_otp_user_id' => $user->id]);
                return redirect()->route('otp.verify')->with('warning', 'الحساب غير مفعل بعد، يرجى إدخال رمز التحقق.');
            }

            if ($user->status !== 'active') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'عذراً، هذا الحساب غير مفعل أو تم إيقافه.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'بيانات الاعتماد غير صحيحة.',
        ])->onlyInput('email');
    }

    public function showLoginForm()
    {
        $captcha = $this->generateVisualCaptcha();
        return view('login', compact('captcha'));
    }

    private function generateVisualCaptcha()
    {
        $icons = [
            ['name' => 'كتاب', 'icon' => 'fa-book', 'id' => 'icon_1'],
            ['name' => 'سيارة', 'icon' => 'fa-car', 'id' => 'icon_2'],
            ['name' => 'سحابة', 'icon' => 'fa-cloud', 'id' => 'icon_3'],
            ['name' => 'شمس', 'icon' => 'fa-sun', 'id' => 'icon_4'],
            ['name' => 'هاتف', 'icon' => 'fa-mobile-alt', 'id' => 'icon_5'],
            ['name' => 'مفتاح', 'icon' => 'fa-key', 'id' => 'icon_6'],
            ['name' => 'طائرة', 'icon' => 'fa-plane', 'id' => 'icon_7'],
            ['name' => 'نجمة', 'icon' => 'fa-star', 'id' => 'icon_8'],
        ];

        shuffle($icons);
        $displayIcons = array_slice($icons, 0, 4);
        $target = $displayIcons[rand(0, 3)];

        session(['captcha_target' => $target['id']]);

        return [
            'target_name' => $target['name'],
            'options' => $displayIcons
        ];
    }

    public function refreshQuestions()
    {
        $captcha = $this->generateVisualCaptcha();
        return response()->json($captcha);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
