<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفعيل الحساب | المكتبة الالكترونية العامة</title>
    <link href="{{ asset('font/font.css') }}" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <style>
        /* Shared Styles */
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

        * { margin: 0; padding: 0; box-sizing: border-box; }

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

        .container {
            width: 100%;
            max-width: 500px;
            padding: 0 20px;
        }

        .login-card {
            background-color: var(--white);
            border-radius: 20px;
            box-shadow: 0 15px 35px var(--shadow-color);
            text-align: center;
            position: relative;
            overflow: hidden;
            z-index: 1;
            width: 100%;
            padding: 30px;
        }

        .login-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--primary-color);
        }

        .form-group {
            margin-bottom: 20px;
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
            padding: 15px;
            border: 1px solid #e1e1e1;
            border-radius: 12px;
            font-size: 18px;
            transition: all 0.3s ease;
            direction: ltr; /* OTP is usually numbers */
            text-align: center;
            letter-spacing: 5px;
            font-family: 'Poppins', sans-serif;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(94, 96, 206, 0.15);
        }

        .btn {
            width: 100%;
            padding: 15px;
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

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: right;
        }
        .alert-danger { background-color: #f8d7da; color: #721c24; }
        .alert-success { background-color: #d4edda; color: #155724; }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <h1 class="login-title">{{ __('messages.verify') ?? 'تفعيل الحساب' }}</h1>

            <div class="mb-4 text-sm text-gray-600" style="margin-bottom: 20px; color: #666;">
                {{ __('messages.otp_sent_message') ?? 'لقد قمنا بإرسال رمز تحقق (OTP) إلى بريدك الإلكتروني.' }}
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul style="list-style: none;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('otp.verify.submit') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" style="text-align: center;">{{ __('messages.otp_code') ?? 'أدخل الرمز' }}</label>
                    <input type="text" name="otp" class="form-input" required autofocus maxlength="6" placeholder="------">
                </div>

                <div style="text-align: center; margin-bottom: 20px;">
                    <span id="timer-label" style="color: #666;">{{ __('messages.otp_expires_in') }}</span>
                    <span id="timer" style="font-weight: bold; color: var(--primary-color);">10:00</span>
                </div>

                <button type="submit" class="btn btn-primary" id="verify-btn">
                    <i class="fas fa-check-circle ms-2"></i> {{ __('messages.verify') ?? 'تحقق من الرمز' }}
                </button>
            </form>

            <form method="POST" action="{{ route('otp.resend') }}" id="resend-form" style="margin-top: 15px; display: none;">
                @csrf
                <button type="submit" class="btn" style="background: transparent; color: var(--primary-color); border: 1px solid var(--primary-color);">
                    <i class="fas fa-redo ms-2"></i> {{ __('messages.resend_otp') }}
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var remainingSeconds = {{ $remaining_seconds }};
            var timerDisplay = document.getElementById("timer");
            var timerLabel = document.getElementById("timer-label");
            var resendForm = document.getElementById("resend-form");
            var verifyBtn = document.getElementById("verify-btn");

            function updateTimer() {
                if (remainingSeconds <= 0) {
                    timerDisplay.innerHTML = "00:00";
                    timerLabel.innerHTML = "{{ __('messages.otp_timer_expired') ?? 'Expired' }}";
                    resendForm.style.display = "block";
                    // verifyBtn.disabled = true; // Optional
                    return;
                }

                var minutes = Math.floor(remainingSeconds / 60);
                var seconds = Math.floor(remainingSeconds % 60);

                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = seconds < 10 ? "0" + seconds : seconds;

                timerDisplay.innerHTML = minutes + ":" + seconds;
                remainingSeconds--;
            }

            // Initial call
            updateTimer();
            
            // Interval if time remains
            if (remainingSeconds > 0) {
                var timerInterval = setInterval(updateTimer, 1000);
            }
        });
    </script>
</body>
</html>
