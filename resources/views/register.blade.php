<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد | المكتبة الالكترونية العامة</title>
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
            max-width: 700px; /* Increased for 2-column layout */
            padding: 0 15px;
        }

        .login-card {
            background-color: var(--white);
            border-radius: 15px;
            box-shadow: 0 10px 25px var(--shadow-color);
            padding: 30px 25px;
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
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--primary-color);
            line-height: 1.3;
        }

        .login-subtitle {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
            line-height: 1.4;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: right;
        }
        
        /* New class for side-by-side fields */
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 15px;
        }

        .form-input, select.form-input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #e1e1e1;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            direction: rtl;
            font-family: 'Poppins', sans-serif;
            height: 45px;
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

        .btn {
            width: 100%;
            padding: 10px 15px;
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
        
        .error-message {
            color: var(--error-color);
            font-size: 13px;
            margin-top: 5px;
        }

        @media (max-width: 600px) {
            .form-row {
                flex-direction: column;
                gap: 0;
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
                <h1 class="login-title">إنشاء حساب جديد</h1>
                <h1 class="login-title"> مجلس الخدمة العامة الاتحادي </h1>
            </div>

            <!-- Global Error/Success Messages -->
            @if(session('success'))
                <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: right;">
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        @foreach ($errors->all() as $error)
                            <li style="margin-bottom: 5px;">- {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('register') }}" method="POST">
                @csrf
                
                <!-- Row 1: Name & Username -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="name">{{ __('messages.name') }}</label>
                        <div class="input-group">
                            <input type="text" id="name" name="name" class="form-input" value="{{ old('name') }}" required autofocus placeholder="{{ __('messages.name') }}">
                            <i class="input-icon fas fa-user"></i>
                        </div>
                        @error('name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="username">اسم المستخدم</label>
                        <div class="input-group">
                            <input type="text" id="username" name="username" class="form-input" value="{{ old('username') }}" required placeholder="username">
                            <i class="input-icon fas fa-at"></i>
                        </div>
                        @error('username')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Row 2: Email & Phone -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="phone_number">{{ __('messages.phone_number') }}</label>
                        <div class="input-group">
                            <input type="text" id="phone_number" name="phone_number" class="form-input" value="{{ old('phone_number') }}" required maxlength="11" placeholder="07xxxxxxxxx">
                            <i class="input-icon fas fa-phone"></i>
                        </div>
                        @error('phone_number')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">{{ __('messages.email_address') }}</label>
                        <div class="input-group">
                            <input type="email" id="email" name="email" class="form-input" value="{{ old('email') }}" required placeholder="example@email.com">
                            <i class="input-icon fas fa-envelope"></i>
                        </div>
                        @error('email')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Row 3: Education & Age Group -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="education_level">{{ __('messages.education_level') }}</label>
                        <div class="input-group">
                            <select id="education_level" name="education_level" class="form-input" required>
                                <option value="">{{ __('messages.select_education_level') }}</option>
                                <option value="Diploma" {{ old('education_level') == 'Diploma' ? 'selected' : '' }}>{{ __('messages.edu_diploma') }}</option>
                                <option value="Bachelor" {{ old('education_level') == 'Bachelor' ? 'selected' : '' }}>{{ __('messages.edu_bachelor') }}</option>
                                <option value="Higher Diploma" {{ old('education_level') == 'Higher Diploma' ? 'selected' : '' }}>{{ __('messages.edu_higher_diploma') }}</option>
                                <option value="Master" {{ old('education_level') == 'Master' ? 'selected' : '' }}>{{ __('messages.edu_master') }}</option>
                                <option value="PhD" {{ old('education_level') == 'PhD' ? 'selected' : '' }}>{{ __('messages.edu_phd') }}</option>
                            </select>
                            <i class="input-icon fas fa-graduation-cap"></i>
                        </div>
                        @error('education_level')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="age_group">{{ __('messages.age_group') }}</label>
                        <div class="input-group">
                            <select id="age_group" name="age_group" class="form-input" required>
                                <option value="">{{ __('messages.select_age_group') }}</option>
                                <option value="20-29" {{ old('age_group') == '20-29' ? 'selected' : '' }}>20-29</option>
                                <option value="30-39" {{ old('age_group') == '30-39' ? 'selected' : '' }}>30-39</option>
                                <option value="40-49" {{ old('age_group') == '40-49' ? 'selected' : '' }}>40-49</option>
                                <option value="50-59" {{ old('age_group') == '50-59' ? 'selected' : '' }}>50-59</option>
                            </select>
                            <i class="input-icon fas fa-calendar-alt"></i>
                        </div>
                        @error('age_group')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Row 4: Password & Confirm -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="password">{{ __('messages.password') }}</label>
                        <div class="input-group">
                            <input type="password" id="password" name="password" class="form-input" required autocomplete="new-password" placeholder="••••••••">
                            <i class="input-icon fas fa-lock"></i>
                        </div>
                        <small style="color: #666; font-size: 11px; display: block; margin-top: 4px;">
                            يجب أن تكون 8 أحرف على الأقل وتحتوي على (A-z, 0-9, @$!%*#?&)
                        </small>
                        @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">{{ __('messages.confirm_password') }}</label>
                        <div class="input-group">
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" required autocomplete="new-password" placeholder="••••••••">
                            <i class="input-icon fas fa-lock"></i>
                        </div>
                        @error('password_confirmation')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Custom reCAPTCHA-Style Component -->
                <div id="captcha-component-wrapper" class="mb-4">
                    <!-- Custom Checkbox (The Trigger) -->
                    <div id="custom-checkbox-trigger" onclick="openCaptchaModal()" 
                         style="cursor: pointer; display: flex; align-items: center; justify-content: space-between; padding: 12px 18px; border: 1px solid #d1d5db; border-radius: 3px; background: #f9f9f9; box-shadow: 0 1px 3px rgba(0,0,0,0.08); width: 100%; transition: all 0.2s;">
                        <div class="d-flex align-items-center" style="display: flex; align-items: center;">
                            <div id="visual-checkbox" style="width: 26px; height: 26px; border: 2px solid #c1c1c1; border-radius: 2px; background: #fff; margin-left: 15px; display: flex; align-items: center; justify-content: center; transition: all 0.2s;">
                            </div>
                            <span id="checkbox-label" style="font-size: 14px; color: #555; font-weight: 500;">أنا لست برنامج روبوت</span>
                        </div>
                        <div style="display: flex; flex-direction: column; align-items: center; opacity: 0.8;">
                            <i class="fas fa-shield-alt" style="font-size: 20px; color: var(--primary-color);"></i>
                            <small style="font-size: 8px; color: #999; margin-top: 2px;">نظام الحماية</small>
                        </div>
                    </div>

                    <!-- Custom Puzzle Modal -->
                    <div id="puzzle-modal-overlay" 
                         style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.25); z-index: 9999; align-items: center; justify-content: center;">
                        <div id="puzzle-modal-content" 
                             style="width: 320px; border-radius: 8px; overflow: hidden; animation: modalSlide 0.3s ease-out; background: #ffffff; box-shadow: 0 25px 50px rgba(0,0,0,0.25);">
                            <div style="background: var(--primary-color); color: white; padding: 15px; text-align: right;">
                                <p style="margin-bottom: 5px; font-size: 13px; opacity: 0.9;">إثبات الهوية البشري</p>
                                <h5 style="margin: 0; font-weight: bold; font-size: 22px;">اختر صورة: <span id="target-name-modal">{{ $captcha['target_name'] }}</span></h5>
                            </div>
                            <div style="padding: 15px;">
                                <div style="display: flex; flex-wrap: wrap; gap: 8px; justify-content: center;" id="modal-icons-grid">
                                    @foreach($captcha['options'] as $option)
                                    <div class="puzzle-item-card" onclick="selectPuzzleIcon('{{ $option['id'] }}', this)" 
                                         style="cursor: pointer; width: calc(33% - 8px); height: 75px; border: 2px solid #f1f5f9; border-radius: 6px; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease;">
                                        <i class="fas {{ $option['icon'] }} fa-2x" style="color: #94a3b8;"></i>
                                    </div>
                                    @endforeach
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px; padding-top: 12px; border-top: 1px solid #eee;">
                                    <div style="display: flex; gap: 12px; color: #94a3b8;">
                                        <i class="fas fa-sync-alt" onclick="refreshPuzzleContent()" title="تحديث" style="cursor: pointer;"></i>
                                        <i class="fas fa-info-circle" style="opacity: 0.5;"></i>
                                    </div>
                                    <div style="display: flex; gap: 8px;">
                                        <button type="button" onclick="closeCaptchaModal()" style="padding: 6px 16px; border: 1px solid #ddd; background: #f9f9f9; border-radius: 4px; cursor: pointer; font-size: 13px;">إلغاء</button>
                                        <button type="button" onclick="verifyPuzzleSelection()" style="padding: 6px 20px; border: none; background: var(--primary-color); color: white; border-radius: 4px; cursor: pointer; font-size: 13px;">تحقق</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="captcha_icon" id="selected-icon-input" required>
                    @error('captcha')
                        <div class="error-message" style="margin-top: 8px; text-align: center;">{{ $message }}</div>
                    @enderror
                </div>

                <style>
                    @keyframes modalSlide {
                        from { opacity: 0; transform: translateY(-20px); }
                        to { opacity: 1; transform: translateY(0); }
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

                <button type="submit" class="btn btn-primary">
                    {{ __('messages.register_btn') }}
                    <i class="fas fa-user-plus" style="margin-right: 8px;"></i>
                </button>

                <div style="margin-top: 15px; text-align: center;">
                    <span style="color: #666;">{{ __('messages.already_registered') }}</span>
                    <a href="{{ route('login') }}" class="signup-link" style="margin-right: 5px;">
                        تسجيل الدخول
                    </a>
                </div>
            </form>

            <script>
                let isCaptchaSolved = false;

                function openCaptchaModal() {
                    if (isCaptchaSolved) return;
                    document.getElementById('puzzle-modal-overlay').style.display = 'flex';
                }

                function closeCaptchaModal() {
                    document.getElementById('puzzle-modal-overlay').style.display = 'none';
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
                    
                    closeCaptchaModal();
                    
                    const trigger = document.getElementById('custom-checkbox-trigger');
                    const visualBox = document.getElementById('visual-checkbox');
                    const label = document.getElementById('checkbox-label');
                    
                    trigger.classList.add('verified');
                    visualBox.style.background = '#10b981';
                    visualBox.style.borderColor = '#10b981';
                    visualBox.innerHTML = '<i class="fas fa-check" style="color: white; font-size: 14px;"></i>';
                    label.innerText = 'تم التحقق بنجاح';
                    label.style.color = '#059669';
                    
                    isCaptchaSolved = true;
                }

                function refreshPuzzleContent() {
                    const grid = document.getElementById('modal-icons-grid');
                    grid.style.opacity = '0.3';
                    
                    fetch('{{ route("captcha.refresh_questions") }}')
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('target-name-modal').innerText = data.target_name;
                            document.getElementById('selected-icon-input').value = '';
                            
                            grid.innerHTML = '';
                            data.options.forEach(option => {
                                const div = document.createElement('div');
                                div.className = 'puzzle-item-card';
                                div.onclick = function() { selectPuzzleIcon(option.id, this); };
                                div.style = 'cursor: pointer; width: calc(33% - 8px); height: 75px; border: 2px solid #f1f5f9; border-radius: 6px; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease;';
                                div.innerHTML = '<i class="fas ' + option.icon + ' fa-2x" style="color: #94a3b8;"></i>';
                                grid.appendChild(div);
                            });
                            grid.style.opacity = '1';
                        });
                }
            </script>
        </div>
    </div>
</body>

</html>
