<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رمز التحقق</title>
    <style>
        body {
            font-family: 'Tajawal', Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            direction: rtl;
            text-align: right;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #ffffff;
            padding: 30px;
            text-align: center;
            border-bottom: 3px solid #006b8b;
        }
        .header img {
            max-width: 120px;
            margin-bottom: 15px;
        }
        .header h1 {
            color: #006b8b;
            font-size: 24px;
            margin: 0;
            font-weight: 700;
        }
        .header h2 {
            color: #555;
            font-size: 16px;
            margin: 5px 0 0;
            font-weight: 500;
        }
        .content {
            padding: 40px 30px;
            color: #333;
            line-height: 1.6;
            text-align: center;
        }
        .otp-box {
            background-color: #f8f9fa;
            border: 2px dashed #006b8b;
            color: #006b8b;
            font-size: 32px;
            font-weight: bold;
            padding: 15px 30px;
            display: inline-block;
            margin: 20px 0;
            letter-spacing: 5px;
            border-radius: 8px;
        }
        .footer {
            background-color: #f4f4f4;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #888;
            border-top: 1px solid #ddd;
        }
        .footer a {
            color: #006b8b;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header with Logo and System Name -->
        <div class="header">
            <!-- Ensure the logo is accessible publicly or use embedded CID if needed, for simplicity using path derived from prev context or absolute URL if user had one -->
            <img src="{{ $message->embed(public_path('images/lg.jpg')) }}" alt="شعار المجلس">
            <h1>المكتبة الالكترونية العامة</h1>
            <h2>مجلس الخدمة العامة الاتحادي</h2>
        </div>

        <!-- content -->
        <div class="content">
            <p style="font-size: 18px; margin-bottom: 20px;">مرحباً بك،</p>
            <p>يرجى استخدام رمز التحقق أدناه لإكمال عملية تسجيل الدخول أو تأكيد بريدك الإلكتروني.</p>
            
            <div class="otp-box">{{ $otp }}</div>
            
            <p style="font-size: 14px; color: #666; margin-top: 20px;">الرمز صالح لمدة 10 دقائق.</p>
            <p style="font-size: 14px; color: #666;">إذا لم تقم بطلب هذا الرمز، يرجى تجاهل هذا البريد.</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>&copy; {{ date('Y') }} مجلس الخدمة العامة الاتحادي /مديرية تكنولوجيا المعلومات / قسم الانظمة والبرامجيات. جميع الحقوق محفوظة.</p>
            <p>هذا بريد آلي، يرجى عدم الرد عليه.</p>
        </div>
    </div>
</body>
</html>
