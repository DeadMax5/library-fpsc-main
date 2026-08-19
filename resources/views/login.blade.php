<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | المكتبة الالكترونية العامة</title>
    <link href="{{ asset('font/font.css') }}" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <style>
        :root {
            --primary-color: #006b8b;
            --secondary-color: #079c90;
            --accent-color: #079c90;
            --text-color: #2b2d42;
            --bg-color: #f8f9fa;
            --white: #ffffff;
            --shadow-color: rgba(0, 0, 0, 0.1);
            --error-color: #e63946;
            --success-color: #2a9d8f;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Tajawal', 'Poppins', sans-serif;
            background-color: var(--bg-color);
            background-image: linear-gradient(135deg, #f8f9fa 0%, #e8f1f5 100%);
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--text-color);
            position: relative;
            overflow-x: hidden;
            padding: 20px 0;
        }

        /* إضافة تأثير الأشكال الهندسية في الخلفية */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(circle at 20% 30%, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0) 20%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0) 20%),
                radial-gradient(circle at 10% 80%, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0) 20%),
                radial-gradient(circle at 70% 90%, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0) 20%);
            z-index: -1;
        }

        .container {
            width: 100%;
            max-width: 420px;
            /* Reduced from 550px */
            padding: 0 15px;
        }

        .login-card {
            background-color: var(--white);
            border-radius: 15px;
            /* Slightly reduced radius */
            box-shadow: 0 10px 25px var(--shadow-color);
            padding: 30px 25px;
            /* Explicit padding added for better spacing control */
            text-align: center;
            position: relative;
            overflow: hidden;
            z-index: 1;
            width: 100%;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(94, 96, 206, 0.03) 0%, rgba(116, 0, 184, 0.03) 100%);
            z-index: -1;
        }

        .logo {
            margin-bottom: 25px;
        }

        .logo img {
            width: 70%;
            height: auto;
            max-width: 120px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        .login-title {
            font-size: 24px;
            /* Reduced from 28px */
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--primary-color);
            line-height: 1.3;
        }

        .login-subtitle {
            font-size: 14px;
            /* Reduced from 16px */
            color: #666;
            margin-bottom: 20px;
            /* Reduced from 30px */
            line-height: 1.4;
        }

        .form-group {
            margin-bottom: 15px;
            /* Reduced from 25px */
            text-align: right;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 15px;
        }

        .form-input {
            width: 100%;
            padding: 10px 15px;
            /* Reduced vertical padding from 15px */
            border: 1px solid #e1e1e1;
            border-radius: 8px;
            /* Reduced radius */
            font-size: 14px;
            /* Slightly smaller font */
            transition: all 0.3s ease;
            direction: rtl;
            font-family: 'Poppins', sans-serif;
        }

        .form-input::placeholder {
            color: #aaa;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(94, 96, 206, 0.15);
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            transition: all 0.3s ease;
        }

        .form-input:focus+.input-icon {
            color: var(--primary-color);
        }

        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .forgot-password {
            color: var(--secondary-color);
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .forgot-password:hover {
            color: var(--accent-color);
            text-decoration: underline;
        }

        .remember-me {
            display: flex;
            align-items: center;
        }

        .remember-me input {
            margin-left: 8px;
        }

        .btn {
            width: 100%;
            padding: 10px 15px;
            /* Reduced padding from 15px */

            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            justify-content: center;
            align-items: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: var(--white);
            box-shadow: 0 5px 15px rgba(105, 48, 195, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(105, 48, 195, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .login-divider {
            display: flex;
            align-items: center;
            margin: 30px 0;
            color: #aaa;
        }

        .login-divider::before,
        .login-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background-color: #e1e1e1;
        }

        .login-divider span {
            padding: 0 15px;
            font-size: 14px;
        }

        .social-login {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .social-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
            color: #555;
            border: 1px solid #e1e1e1;
            text-decoration: none;
        }

        .social-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        .facebook:hover {
            background-color: #3b5998;
            color: white;
        }

        .google:hover {
            background-color: #db4437;
            color: white;
        }

        .apple:hover {
            background-color: #000;
            color: white;
        }

        .signup-text {
            font-size: 14px;
            margin-top: 25px;
        }

        .signup-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .signup-link:hover {
            color: var(--accent-color);
            text-decoration: underline;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }

        /* الشاشات الكبيرة جداً (أكبر من 1200px) */
        @media screen and (min-width: 1201px) {
            .container {
                max-width: 600px;
            }

            .login-card {
                padding: 20px 10px;
            }

            .login-title {
                font-size: 32px;
            }

            .login-subtitle {
                font-size: 18px;
            }
        }

        /* الشاشات المتوسطة (768px - 1200px) */
        @media screen and (min-width: 769px) and (max-width: 1200px) {
            .container {
                max-width: 500px;
            }

            .login-card {
                padding: 15px 5px;
            }
        }

        /* الأجهزة اللوحية (481px - 768px) */
        @media screen and (min-width: 481px) and (max-width: 768px) {
            .container {
                max-width: 450px;
                padding: 0 15px;
            }

            .login-card {
                padding: 15px 5px;
            }

            .login-title {
                font-size: 26px;
            }

            .login-subtitle {
                font-size: 15px;
            }

            .form-footer {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }

        /* الهواتف الذكية (320px - 480px) */
        @media screen and (max-width: 480px) {
            body {
                padding: 10px 0;
            }

            .container {
                padding: 0 10px;
            }

            .login-card {

                border-radius: 15px;
            }

            .login-title {
                font-size: 24px;
                line-height: 1.2;
            }

            .login-subtitle {
                font-size: 14px;
                margin-bottom: 25px;
            }

            .form-group {
                margin-bottom: 20px;
            }

            .form-input {
                padding: 12px;
                font-size: 14px;
            }

            .form-footer {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .remember-me {
                font-size: 13px;
            }

            .forgot-password {
                font-size: 13px;
            }

            .btn {
                padding: 12px;
                font-size: 15px;
            }

            .social-login {
                gap: 12px;
            }

            .social-btn {
                width: 45px;
                height: 45px;
                font-size: 18px;
            }

            .signup-text {
                font-size: 13px;
                line-height: 1.4;
            }
        }

        /* الهواتف الصغيرة جداً (أقل من 320px) */
        @media screen and (max-width: 319px) {
            .container {
                padding: 0 5px;
            }

            .login-card {}

            .login-title {
                font-size: 22px;
            }

            .login-subtitle {
                font-size: 13px;
            }

            .form-input {
                padding: 10px;
                font-size: 13px;
            }

            .btn {
                padding: 10px;
                font-size: 14px;
            }

            .social-btn {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }
        }

        /* تحسينات للشاشات العمودية */
        @media screen and (orientation: portrait) and (max-height: 600px) {
            body {
                align-items: flex-start;
                padding: 20px 0;
            }

            .login-card {
                margin: 20px 0;
            }
        }

        /* تحسينات للشاشات الأفقية على الهواتف */
        @media screen and (orientation: landscape) and (max-width: 768px) {
            body {
                align-items: flex-start;
                padding: 10px 0;
            }

            .login-card {
                margin: 10px 0;

            }

            .login-title {
                font-size: 22px;
                margin-bottom: 8px;
            }

            .login-subtitle {
                font-size: 14px;
                margin-bottom: 20px;
            }

            .form-group {
                margin-bottom: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="login-card">
            <div class="logo">
                <div>
                    <img src="{{ asset('images/lg.jpg') }}" alt="Logo">
                </div>
                <h1 class="login-title">مرحباً بك في المكتبة الالكترونية العامة</h1>
                <h1 class="login-title"> مجلس الخدمة العامة الاتحادي </h1>

            </div>

            <!-- Global Alerts -->
            @if (session('success'))
                <div class="alert" style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb;">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert" style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('warning'))
                <div class="alert" style="background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba;">
                    {{ session('warning') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert"
                    style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; text-align: right;">
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        @foreach ($errors->all() as $error)
                            <li><i class="fas fa-exclamation-circle" style="margin-left: 5px;"></i> {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">اسم المستخدم</label>
                    <div class="input-group">
                        <input type="email" id="email" name="email" class="form-input"
                            placeholder="example@email.com" required>
                        <i class="input-icon fas fa-envelope"></i>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">كلمة المرور</label>

                    <div class="input-group">
                        <input type="password" id="password" name="password" class="form-input" placeholder="••••••••"
                            required>

                        <i class="input-icon fas fa-eye" id="togglePassword" style="cursor: pointer;"></i>
                    </div>
                </div>

                <!-- Custom reCAPTCHA-Style Component -->
                <div id="captcha-component-wrapper" class="mb-4">
                    <!-- Custom Checkbox (The Trigger) -->
                    <div id="custom-checkbox-trigger" onclick="openCaptchaModal()"
                        style="cursor: pointer; display: flex; align-items: center; justify-content: space-between; padding: 12px 18px; border: 1px solid #d1d5db; border-radius: 3px; background: #f9f9f9; box-shadow: 0 1px 3px rgba(0,0,0,0.08); width: 100%; transition: all 0.2s;">
                        <div class="d-flex align-items-center">
                            <div id="visual-checkbox"
                                style="width: 26px; height: 26px; border: 2px solid #c1c1c1; border-radius: 2px; background: #fff; margin-left: 15px; display: flex; align-items: center; justify-content: center; transition: all 0.2s;">
                                <!-- Checkmark will appear here -->
                            </div>
                            <span id="checkbox-label" style="font-size: 14px; color: #555; font-weight: 500;">أنا لست
                                برنامج روبوت</span>
                        </div>
                        <div class="d-flex flex-column align-items-center" style="opacity: 0.8;">
                            <i class="fas fa-shield-alt text-primary" style="font-size: 20px;"></i>
                            <small style="font-size: 8px; color: #999; margin-top: 2px;">نظام الحماية</small>
                        </div>
                    </div>

                    <!-- Custom Puzzle Modal (Hidden by Default) -->
                    <div id="puzzle-modal-overlay"
                        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.25); z-index: 9999; align-items: center; justify-content: center;">
                        <div id="puzzle-modal-content"
                            style="width: 320px; border-radius: 8px; overflow: hidden; animation: modalSlide 0.3s ease-out; background: #ffffff; box-shadow: 0 25px 50px rgba(0,0,0,0.25);">
                            <!-- Header -->
                            <div class="p-3"
                                style="background: var(--primary-color); color: white; text-align: right;">
                                <p class="mb-1 small opacity-75">إثبات الهوية البشري</p>
                                <h5 class="mb-0 fw-bold">اختر صورة: <span
                                        id="target-name-modal">{{ $captcha['target_name'] }}</span></h5>
                            </div>
                            <!-- Body -->
                            <div class="p-3">
                                <div class="row g-2 justify-content-center" id="modal-icons-grid">
                                    @foreach ($captcha['options'] as $option)
                                        <div class="col-4">
                                            <div class="puzzle-item-card"
                                                onclick="selectPuzzleIcon('{{ $option['id'] }}', this)"
                                                style="cursor: pointer; height: 75px; border: 2px solid #f1f5f9; border-radius: 6px; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease;">
                                                <i class="fas {{ $option['icon'] }} fa-2x text-muted"></i>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <!-- Footer Actions -->
                                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                                    <div class="d-flex gap-3 text-muted">
                                        <i class="fas fa-sync-alt cursor-pointer" onclick="refreshPuzzleContent()"
                                            title="تحديث" style="cursor: pointer;"></i>
                                        <i class="fas fa-info-circle opacity-50"></i>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-light btn-sm"
                                            onclick="closeCaptchaModal()">إلغاء</button>
                                        <button type="button" class="btn btn-primary btn-sm px-4"
                                            onclick="verifyPuzzleSelection()">تحقق</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="captcha_icon" id="selected-icon-input" required>
                    @error('captcha')
                        <div class="error-message text-center small mt-2" style="color: var(--error-color);">
                            {{ $message }}</div>
                    @enderror
                </div>

                <style>
                    @keyframes modalSlide {
                        from {
                            opacity: 0;
                            transform: translateY(-20px);
                        }

                        to {
                            opacity: 1;
                            transform: translateY(0);
                        }
                    }

                    .puzzle-item-card:hover {
                        border-color: var(--primary-color) !important;
                        background: #f8fafc;
                    }

                    .puzzle-item-card.active {
                        border-color: #10b981 !important;
                        background: #f0fdf4;
                        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
                    }

                    .puzzle-item-card.active i {
                        color: #10b981 !important;
                    }

                    #custom-checkbox-trigger.verified {
                        border-color: #10b981;
                        background: #f0fdf4;
                        pointer-events: none;
                    }
                </style>

                <button type="submit" class="btn btn-primary" id="login-btn">
                    تسجيل الدخول
                    <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>
                </button>

                <div style="margin-top: 25px; text-align: center;">
                    <span style="color: #64748b; font-size: 14px;">ليس لديك حساب؟</span>
                    <a href="{{ route('register') }}" class="signup-link ms-1" style="font-size: 14px;">
                        إنشاء حساب جديد
                    </a>
                </div>
            </form>

            <script>
                let isCaptchaSolved = false;

                function openCaptchaModal() {
                    if (isCaptchaSolved) return;
                    const modal = document.getElementById('puzzle-modal-overlay');
                    modal.style.display = 'flex';
                }

                function closeCaptchaModal() {
                    const modal = document.getElementById('puzzle-modal-overlay');
                    modal.style.display = 'none';
                }

                function selectPuzzleIcon(id, element) {
                    document.getElementById('selected-icon-input').value = id;
                    document.querySelectorAll('.puzzle-item-card').forEach(el => el.classList.remove('active'));
                    element.classList.add('active');
                }

                function verifyPuzzleSelection() {
                    const selected = document.getElementById('selected-icon-input').value;
                    if (!selected) {
                        alert('يرجى اختيار الصورة المطلوبة للمتابعة.');
                        return;
                    }

                    // Close Modal
                    closeCaptchaModal();

                    // Visual Success State on Checkbox
                    const trigger = document.getElementById('custom-checkbox-trigger');
                    const visualBox = document.getElementById('visual-checkbox');
                    const label = document.getElementById('checkbox-label');

                    trigger.classList.add('verified');
                    visualBox.style.background = '#10b981';
                    visualBox.style.borderColor = '#10b981';
                    visualBox.innerHTML = '<i class="fas fa-check text-white" style="font-size: 14px;"></i>';
                    label.innerText = 'تم التحقق بنجاح';
                    label.style.color = '#059669';

                    isCaptchaSolved = true;
                }

                function refreshPuzzleContent() {
                    const grid = document.getElementById('modal-icons-grid');
                    grid.style.opacity = '0.3';

                    fetch('{{ route('login.captcha.refresh') }}')
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('target-name-modal').innerText = data.target_name;
                            document.getElementById('selected-icon-input').value = '';

                            grid.innerHTML = '';
                            data.options.forEach(option => {
                                grid.innerHTML += `
                                    <div class="col-4">
                                        <div class="puzzle-item-card" onclick="selectPuzzleIcon('${option.id}', this)" 
                                             style="cursor: pointer; height: 75px; border: 2px solid #f1f5f9; border-radius: 6px; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease;">
                                            <i class="fas ${option.icon} fa-2x text-muted"></i>
                                        </div>
                                    </div>
                                `;
                            });
                            grid.style.opacity = '1';
                        });
                }
            </script>


        </div>
    </div>


    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        togglePassword.addEventListener('click', function() {

            const type = password.getAttribute('type') === 'password' ?
                'text' :
                'password';

            password.setAttribute('type', type);

            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>

</html>
