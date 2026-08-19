@extends('layouts.app')

@section('title', 'من نحن - library')

@section('content')
    <div class="about-page-wrapper">
        <!-- Hero Section -->
        <div class="hero-section text-center position-relative mb-20">
            <div class="hero-bg-overlay"></div>
            <div class="container position-relative z-index-2">
                <div class="symbol symbol-100px mb-5 animate__animated animate__fadeInDown">
                    <img src="{{ asset('assets/media/logos/fpsc.png') }}" alt="OneGov Logo" style="width: 250px; height: 250px; object-fit: contain;" />
                </div>
                <h1 class="display-3 fw-bolder text-black mb-5 animate__animated animate__fadeInUp">library Platform</h1>
                <p class="fs-2 text-black opacity-75 fw-bold animate__animated animate__fadeInUp animate__delay-1s">
                    نظام المكتبة الالكترونية
                </p>
            </div>

            <!-- Floating Shapes -->
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>

        <!-- System Description (Glassmorphism) -->
        <div class="container mb-20 mt-n15 position-relative z-index-3">
            <div class="card glass-card border-0 shadow-lg animate__animated animate__fadeInUp animate__delay-1s">
                <div class="card-body p-10 p-lg-15 text-center">
                    <h2 class="fs-1 fw-bolder text-dark mb-7">عن النظام</h2>
                    <p class="fs-4 text-gray-700 fw-bold lh-lg mb-0 text-justify-center">
                        منصة المكتبة الالكترونية هي الحل الرقمي المتكامل لإدارة الخدمات الحكومية بكفاءة وشفافية.
                        يهدف النظام إلى تسهيل الإجراءات الإدارية، توفير تقارير ذكية، وربط المؤسسات في بيئة عمل موحدة وسلسة.
                        تم تصميم النظام بأحدث التقنيات لضمان السرعة، الأمان، وتجربة المستخدم المثالية، مما يساهم في تحقيق
                        رؤية التحول الرقمي الحكومي.
                    </p>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="container mb-20">
            <div class="text-center mb-15">
                <h2 class="fs-2hx fw-bolder text-dark mb-5">فريق العمل </h2>
                <p class="text-gray-500 fs-4 fw-bold">مبرمجين ومحللين نظم في قسم الانظمة والبرامجيات</p>
            </div>

            <div class="row g-10 justify-content-center">
                <!-- Team Member 1 -->
                <div class="col-md-6 col-lg-4 ">
                    <div class="team-card h-100 animate__animated animate__zoomIn">
                        <div class="team-card-inner text-center">
                            <div class="team-avatar mb-5">
                                <div class="symbol symbol-circle shadow" style="width: 300px; height: 300px;">
<img src="{{ asset('assets/media/logos/ml.png') }}" alt="Member" style="width: 300px; height: 300px; object-fit: cover;"
                                        onerror="this.src='{{ asset('images/lg.jpg') }}'" />
                                </div>
                            </div>
                            <h3 class="fs-2 fw-bolder text-dark mb-1">علي جمعة جلاب</h3>
                            <p class="text-primary fw-bold fs-5 mb-4">مدير قسم الانظمة والبرامجيات & مطور شامل</p>
                            <p class="text-gray-600 fs-6 fw-semibold mb-6">
                                قائد الفريق ومطور   (Backend) والمسؤول عن بناء الهيكلية البرمجية للنظام.
                            </p>
                          
                        </div>
                    </div>
                </div>

                <!-- Team Member 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="team-card h-100 animate__animated animate__zoomIn animate__delay-1s">
                        <div class="team-card-inner text-center">   
                            <div class="team-avatar mb-5">  
                                <div class="symbol symbol-circle shadow" style="width: 300px; height: 300px;">
<img src="{{ asset('assets/media/logos/ml.png') }}" alt="Member" style="width: 300px; height: 300px; object-fit: cover;"
                                        onerror="this.src='{{ asset('images/lg.jpg') }}'" />
                                </div>
                            </div>
                            <h3 class="fs-2 fw-bolder text-dark mb-1">مصطفى سليم محسن</h3>
                            <p class="text-success fw-bold fs-5 mb-4">مصمم ومبرمج الواجهات والتطبيقات</p>
                            <p class="text-gray-600 fs-6 fw-semibold mb-6">
                         المسؤول عن تصميم وتطوير واجهات المستخدم وتطبيقات النظام.
                            </p>
                          
                        </div>
                    </div>
                </div>

                <!-- Team Member 3 (Example) -->
                 <div class="col-md-6 col-lg-4">
                    <div class="team-card h-100 animate__animated animate__zoomIn animate__delay-2s">
                        <div class="team-card-inner text-center">
                            <div class="team-avatar mb-5">
                                <div class="symbol symbol-circle shadow" style="width: 300px; height: 300px;">
<img src="{{ asset('assets/media/logos/ml.png') }}" alt="Member" style="width: 300px; height: 300px; object-fit: cover;"
                                        onerror="this.src='{{ asset('images/lg.jpg') }}'" />
                                </div>
                            </div>
                            <h3 class="fs-2 fw-bolder text-dark mb-1">علي رباح حسن </h3>
                            <p class="text-info fw-bold fs-5 mb-4">محلل نظم ومبرمج</p>
                            <p class="text-gray-600 fs-6 fw-semibold mb-6">
                              المسؤول عن تحليل النظم وتطوير البرمجيات وبرمجة الback-end
                            </p>
                          
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="team-card h-100 animate__animated animate__zoomIn animate__delay-2s">
                        <div class="team-card-inner text-center">
                            <div class="team-avatar mb-5">
                                <div class="symbol symbol-circle shadow" style="width: 300px; height: 300px;">
<img src="{{ asset('assets/media/logos/ml.png') }}" alt="Member" style="width: 300px; height: 300px; object-fit: cover;"
                                        onerror="this.src='{{ asset('images/lg.jpg') }}'" />
                                </div>
                            </div>
                            <h3 class="fs-2 fw-bolder text-dark mb-1">لؤي سلام صبيح    </h3>
                            <p class="text-info fw-bold fs-5 mb-4">مبرمج ومطور back-end </p>
                            <p class="text-gray-600 fs-6 fw-semibold mb-6">
                             المسؤول عن تطوير البرمجيات وبرمجة الback-end للنظام
                            </p>
                          
                        </div>
                    </div>
                </div>

                 <div class="col-md-6 col-lg-4">
                    <div class="team-card h-100 animate__animated animate__zoomIn animate__delay-2s">
                        <div class="team-card-inner text-center">
                            <div class="team-avatar mb-5">
                                <div class="symbol symbol-circle shadow" style="width: 300px; height: 300px;">
<img src="{{ asset('assets/media/logos/fm.png') }}" alt="Member" style="width: 300px; height: 300px; object-fit: cover;"
                                        onerror="this.src='{{ asset('images/lg.jpg') }}'" />
                                </div>
                            </div>
                            <h3 class="fs-2 fw-bolder text-dark mb-1">م.اسراء عبد الكاظم مهاوي      </h3>
                            <p class="text-danger fw-bold fs-5 mb-4"> Tester & Auditor  </p>
                            <p class="text-gray-600 fs-6 fw-semibold mb-6">
                             المسؤولة عن فحص وتجربة النظام و مراجعة العمليات
                            </p>
                          
                        </div>
                    </div>
                </div>

                 
            </div>
        </div>

        <!-- Tech Stack -->
        <div class="container mb-20">
            <div class="card bg-light-primary border-0 rounded-4 p-10 text-center animate__animated animate__fadeInUp">
                <h3 class="fs-2 fw-bold text-gray-800 mb-10">مدعوم بأحدث التقنيات</h3>
                <div class="d-flex flex-wrap justify-content-center gap-10">
                    <div class="d-flex flex-column align-items-center gap-2">
                        <i class="bi bi-code-slash fs-10x text-danger"></i>
                        <span class="fw-bold fs-6 text-gray-800">Laravel</span>
                    </div>
                    <div class="d-flex flex-column align-items-center gap-2">
                        <i class="bi bi-bootstrap fs-3x text-primary"></i>
                        <span class="fw-bold fs-6 text-gray-800">Bootstrap 5</span>
                    </div>
                    <div class="d-flex flex-column align-items-center gap-2">
                        <i class="bi bi-hdd-stack fs-3x text-warning"></i>
                        <span class="fw-bold fs-6 text-gray-800">MySQL</span>
                    </div>
                    <div class="d-flex flex-column align-items-center gap-2">
                        <i class="bi bi-cpu fs-3x text-dark"></i>
                        <span class="fw-bold fs-6 text-gray-800">Livewire</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Styles for About Page -->
    @push('styles')
        <style>
            /* Hide default container padding/margins if needed for full width hero */
            /* .app-main .app-content { padding: 0 !important; } */

            /* Hero */
            .hero-section {
                background: linear-gradient(135deg, #1e1e2d 0%, #2b2b40 100%);
                padding-top: 100px;
                padding-bottom: 200px;
                border-bottom-left-radius: 50px;
                border-bottom-right-radius: 50px;
                overflow: hidden;
            }

            .hero-bg-overlay {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
                opacity: 0.2;
            }

            /* Animated Shapes */
            .shape {
                position: absolute;
                opacity: 0.1;
                filter: blur(50px);
                animation: float 10s infinite ease-in-out alternate;
            }

            .shape-1 {
                width: 300px;
                height: 300px;
                background: #009ef7;
                top: -50px;
                left: -50px;
                border-radius: 50%;
            }

            .shape-2 {
                width: 200px;
                height: 200px;
                background: #7239ea;
                bottom: 50px;
                right: 0;
                border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
                animation-duration: 15s;
            }

            .shape-3 {
                width: 150px;
                height: 150px;
                background: #f1416c;
                bottom: 200px;
                left: 20%;
                border-radius: 50%;
                animation-duration: 8s;
            }

            @keyframes float {
                0% {
                    transform: translateY(0) rotate(0deg);
                }

                100% {
                    transform: translateY(20px) rotate(10deg);
                }
            }

            /* Glassmorphism Card */
            .glass-card {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.3);
                border-radius: 20px;
                transition: transform 0.4s ease, box-shadow 0.4s ease;
            }

            .glass-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1) !important;
            }

            /* Team Cards */
            .team-card {
                background: #fff;
                border-radius: 20px;
                padding: 2px;
                /* Border gradient simulated */
                background: linear-gradient(145deg, #ffffff, #f3f3f3);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
                transition: all 0.4s ease;
                position: relative;
                overflow: hidden;
                border: 1px solid #eee;
            }

            .team-card:hover {
                transform: translateY(-10px);
                box-shadow: 0 20px 40px rgba(0, 158, 247, 0.15);
                border-color: rgba(0, 158, 247, 0.3);
            }

            .team-card-inner {
                background: #fff;
                border-radius: 18px;
                padding: 40px 30px;
                height: 100%;
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .team-avatar img {
                border: 5px solid #fff;
                transition: transform 0.4s ease;
            }

            .team-card:hover .team-avatar img {
                transform: scale(1.1);
            }

            /* Social Icons */
            .team-social {
                margin-top: auto;
                display: flex;
                justify-content: center;
                gap: 15px;
                opacity: 0.5;
                transition: opacity 0.3s ease;
            }

            .team-card:hover .team-social {
                opacity: 1;
            }

            .social-link {
                color: #7e8299;
                transition: color 0.3s ease, transform 0.3s ease;
            }

            .social-link:hover {
                color: #009ef7;
                /* Primary */
                transform: scale(1.2);
            }

            .text-justify-center {
                text-align: justify;
                text-align-last: center;
            }
        </style>
        <!-- Animate.css for entrance animations -->
        <link rel="stylesheet" href="{{ asset('vendor/animate/animate.min.css') }}" />
    @endpush

    @push('scripts')
        <script>
            // Optional: Add simple JS interaction/animations here if needed beyond CSS
            console.log("Creative About Page Loaded!");
        </script>
    @endpush

@endsection
