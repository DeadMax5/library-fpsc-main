<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Library SaaS') }} - {{ __('Modern Library Management') }}</title>
    
    <!-- Fonts -->
    <link href="{{ asset('font/font.css') }}" rel="stylesheet">
    
    <!-- Bootstrap 5 RTL/LTR -->
    @if(app()->getLocale() == 'ar')
        <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.rtl.min.css') }}">
    @else
        <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    @endif
    
    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    
    <!-- AOS Animation -->
    <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet">
    
    <style>
        :root {
            --primary: #00469b;
            --primary-dark: #003370;
            --secondary: #001a35;
            --accent: #0056b3;
            --bg-light: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Almarai', sans-serif;
            color: var(--text-main);
            background-color: #fff;
            overflow-x: hidden;
        }

        .navbar {
            transition: all 0.3s ease;
            padding: 1.25rem 0;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }

        .navbar.scrolled {
            padding: 0.75rem 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .btn-primary {
            background-color: var(--primary);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
        }

        .btn-outline-primary {
            border-color: var(--primary);
            color: var(--primary);
            border-radius: 10px;
            font-weight: 600;
        }

        .hero-section {
            padding: 100px 0 160px;
            background: radial-gradient(circle at 100% 0%, rgba(79, 70, 229, 0.05) 0%, transparent 50%),
                        radial-gradient(circle at 0% 100%, rgba(99, 102, 241, 0.05) 0%, transparent 50%);
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.02em;
            color: var(--secondary);
        }

        .text-gradient {
            background: linear-gradient(135deg, var(--primary), #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card-feature {
            border: none;
            padding: 2.5rem;
            border-radius: 24px;
            background: #fff;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            border: 1px solid #f1f5f9;
        }

        .card-feature:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border-color: var(--primary);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .mockup-container {
            position: relative;
            z-index: 1;
        }

        .mockup-img {
            border-radius: 24px;
            box-shadow: 0 50px 100px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .badge-saas {
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
            padding: 0.5rem 1rem;
            border-radius: 100px;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 1.5rem;
            display: inline-block;
        }

        .testimonial-card {
            background: #fff;
            border-radius: 24px;
            padding: 2.5rem;
            border: 1px solid #f1f5f9;
        }

        footer {
            background-color: var(--secondary);
            color: #fff;
            padding: 80px 0 40px;
        }

        .footer-link {
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-link:hover {
            color: #fff;
        }

        @media (max-width: 991px) {
            .hero-title {
                font-size: 2.5rem;
            }
        }
    </style>
    @yield('extra_css')
</head>
<body>

    @yield('content')

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/aos/aos.js') }}"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.querySelector('.navbar').classList.add('scrolled');
            } else {
                document.querySelector('.navbar').classList.remove('scrolled');
            }
        });
    </script>
    @yield('extra_js')
</body>
</html>
