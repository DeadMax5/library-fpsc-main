<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter; 

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        $captcha = $this->generateVisualCaptcha();
        return view('register', compact('captcha'));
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

        session(['register_captcha_target' => $target['id']]);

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

    public function register(Request $request)
    {
        // Cleanup 'pending' users with same email or username to allow re-registration
        $pendingUser = User::where('status', 'pending')
                            ->where(function ($query) use ($request) {
                                $query->where('email', $request->email)
                                      ->orWhere('username', $request->username);
                            })->first();

        if ($pendingUser) {
            $pendingUser->delete();
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/',
            ],
            'education_level' => 'required|string',
            'phone_number' => ['required', 'string', 'size:11', 'regex:/^07[0-9]{9}$/'],
            'age_group' => 'required|string',
        ], [
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.min' => 'يجب أن تكون كلمة المرور 8 أحرف على الأقل.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
            'password.regex' => 'يجب أن تحتوي كلمة المرور على حرف كبير، حرف صغير، رقم، ورمز خاص (@$!%*#?&).',
            'phone_number.regex' => 'رقم الهاتف يجب أن يبدأ بـ 07 ويتكون من 11 رقم.',
            'username.unique' => 'اسم المستخدم هذا مستخدم بالفعل.',
            'email.unique' => 'البريد الإلكتروني هذا مستخدم بالفعل.',
        ]);

        // Visual Captcha Verification
        $selectedIcon = $request->input('captcha_icon');
        $targetIcon = session('register_captcha_target');

        if (!$selectedIcon || !$targetIcon) {
            return back()->withErrors(['captcha' => 'يرجى إكمال اختبار التحقق.'])->withInput();
        }

        // Rate Limiting
        $rateLimitKey = 'register-captcha:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            return back()->withErrors(['captcha' => 'محاولات كثيرة جداً. يرجى الانتظار ' . $seconds . ' ثانية.'])->withInput();
        }

        if ($selectedIcon !== $targetIcon) {
            RateLimiter::hit($rateLimitKey);
            return back()->withErrors(['captcha' => 'اختيار خاطئ، يرجى المحاولة مرة أخرى.'])->withInput();
        }

        RateLimiter::clear($rateLimitKey);

        DB::beginTransaction();
        try {
            $otp = rand(100000, 999999);
            $otp_expires_at = now()->addMinutes(10);

            $user = User::create([
                'full_name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'status' => 'pending', // Set status to pending until verified
                'otp_code' => $otp,
                'otp_expires_at' => $otp_expires_at,
            ]);

            // Explicitly update profile fields to ensure save
            $user->education_level = $request->education_level;
            $user->phone_number = $request->phone_number;
            $user->age_group = $request->age_group;
            $user->save();

            // Assign default 'Student' role
            $role = Role::firstOrCreate(['name' => 'Student']);
            $user->roles()->attach($role->id);

            // Force status to pending using Raw DB update to bypass any Model defaults/Observers
            DB::table('users')->where('id', $user->id)->update(['status' => 'pending']);
            
            // Refresh user model to reflect changes
            $user->refresh();

            DB::commit();

            // Send OTP Email
            \Illuminate\Support\Facades\Log::info("OTP sent to user {$user->email}");
            
             try {
                \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\OtpMail($otp));
             } catch (\Exception $mailEx) {
                 \Illuminate\Support\Facades\Log::error("Failed to send OTP mail: " . $mailEx->getMessage());
             }

            // Store user ID in session to verify
            session(['auth_otp_user_id' => $user->id]);

            // Ensure no auto-login happens and user is logged out if they were somehow logged in as the new user
            // Note: If admin is registering someone, we might not want to logout the admin. 
            // But this is usually a public registration form.
            // If Auth::user() is the new user, logout.
            if (Auth::check() && Auth::id() == $user->id) {
                Auth::logout();
            }

            return redirect()->route('otp.verify')->with('success', 'Registration successful. Please check your email for the OTP code.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Registration failed: ' . $e->getMessage())->withInput();
        }
    }
}
