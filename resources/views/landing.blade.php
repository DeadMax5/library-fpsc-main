@extends('layouts.landing')

@section('extra_css')
<style>
    body {
        text-align: right;
    }
    .hero-title {
        line-height: 1.4;
    }
    .text-gradient {
        background: linear-gradient(135deg, var(--primary), #00b4d8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .badge-saas {
        background: rgba(0, 70, 155, 0.1);
        color: var(--primary);
    }
    .feature-icon {
        background: rgba(0, 70, 155, 0.1);
        color: var(--primary);
    }
    .navbar-nav {
        padding-right: 0;
    }
    .hero-section {
        position: relative;
        background: linear-gradient(135deg, #f7f9fc 0%, #eef5fb 100%);
    }
    .hero-section::before {
        content: '';
        position: absolute;
        inset: 0 0 auto auto;
        width: 42%;
        height: 100%;
        background: linear-gradient(135deg, rgba(0, 70, 155, .1), transparent 70%);
        pointer-events: none;
    }
    .hero-panel {
        position: relative;
        padding: 16px;
        border-radius: 28px;
        background: #0d2d50;
        box-shadow: 0 30px 70px rgba(0, 40, 90, .2);
        transform: rotate(-2deg);
    }
    .hero-panel img { width: 100%; border-radius: 17px; display: block; }
    .floating-stat {
        position: absolute;
        right: -18px;
        bottom: 30px;
        padding: 14px 18px;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 16px 35px rgba(0, 35, 80, .16);
        transform: rotate(2deg);
    }
    .stats-strip { background: #fff; border-block: 1px solid #e7edf5; }
    .stat-item { padding: 24px 18px; border-left: 1px solid #e7edf5; }
    .stat-item:last-child { border-left: 0; }
    .section-label { color: var(--primary); font-size: .78rem; font-weight: 800; }
    .category-card {
        display: block;
        height: 100%;
        padding: 20px;
        color: inherit;
        text-decoration: none;
        background: #fff;
        border: 1px solid #e5ebf3;
        border-radius: 16px;
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .category-card:hover { transform: translateY(-5px); box-shadow: 0 16px 30px rgba(15, 50, 90, .1); }
    .category-count { color: var(--primary); font-weight: 800; }
    .catalog-search { max-width: 760px; padding: 8px; background: #fff; border: 1px solid #d9e3ef; border-radius: 14px; box-shadow: 0 14px 30px rgba(20, 60, 100, .07); }
    .catalog-search input { border: 0; box-shadow: none !important; }
    .empty-filter { display: none; }
    @media (max-width: 767px) {
        .hero-title {
            font-size: 2.1rem !important;
            line-height: 1.3 !important;
        }
        .hero-section {
            padding: 110px 0 60px !important;
        }
        .btn-lg {
            width: 100% !important;
            margin-bottom: 0.5rem;
            display: block;
        }
                .navbar { background: rgba(247, 249, 252, .86); }
                .landing-shell { overflow: hidden; }
                .hero-section { position: relative; padding: 150px 0 90px; background: #f7f9fc; }
                .hero-section:before { content: ''; position: absolute; inset: 0 0 auto auto; width: 48%; height: 100%; background: linear-gradient(135deg, rgba(0,70,155,.1), transparent 70%); pointer-events: none; }
                .hero-title { font-size: clamp(2.35rem, 5vw, 4.4rem); line-height: 1.18; letter-spacing: 0; }
                .hero-copy { max-width: 600px; font-size: 1.08rem; line-height: 2; }
                .badge-saas { background: #e5effb; color: var(--primary); letter-spacing: 0; }
                .text-gradient { background: linear-gradient(120deg, #00469b, #008fa8); }
                .hero-panel { position: relative; padding: 18px; border-radius: 28px; background: #0d2d50; box-shadow: 0 30px 70px rgba(0, 40, 90, .2); transform: rotate(-2deg); }
                .hero-panel img { width: 100%; border-radius: 17px; display: block; }
                .hero-panel:after { content: ''; position: absolute; z-index: -1; inset: 28px -24px -24px 28px; border: 1px solid #a8c7e8; border-radius: 28px; }
                .floating-stat { position: absolute; right: -20px; bottom: 36px; padding: 14px 18px; border-radius: 14px; background: #fff; box-shadow: 0 16px 35px rgba(0, 35, 80, .16); transform: rotate(2deg); }
                .stats-strip { position: relative; margin-top: -1px; background: #fff; border-top: 1px solid #e7edf5; border-bottom: 1px solid #e7edf5; }
                .stat-item { padding: 24px 18px; border-left: 1px solid #e7edf5; }
                .stat-item:last-child { border-left: 0; }
                .section-label { color: var(--primary); font-size: .78rem; font-weight: 800; letter-spacing: .08em; }
                .feature-card, .book-card, .category-card { background: #fff; border: 1px solid #e5ebf3; border-radius: 16px; transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
                .feature-card:hover, .book-card:hover, .category-card:hover { transform: translateY(-6px); border-color: #a9c8e8; box-shadow: 0 18px 36px rgba(15, 50, 90, .1); }
                .feature-card { height: 100%; padding: 24px; }
                .feature-icon { width: 48px; height: 48px; margin-bottom: 20px; border-radius: 12px; background: #e8f1fb; color: var(--primary); display: grid; place-items: center; font-size: 1.25rem; }
                .catalog-section { background: #eef4fa; }
                .book-card { height: 100%; overflow: hidden; }
                .book-cover { height: 225px; width: 100%; object-fit: cover; background: #dce7f2; }
                .book-placeholder { height: 225px; display: grid; place-items: center; color: #7890a9; background: #dce7f2; }
                .category-card { display: block; height: 100%; padding: 20px; color: inherit; text-decoration: none; }
                .category-count { color: var(--primary); font-weight: 800; }
                .catalog-search { max-width: 760px; margin: 0 auto; padding: 8px; background: #fff; border: 1px solid #d9e3ef; border-radius: 14px; box-shadow: 0 14px 30px rgba(20, 60, 100, .07); }
                .catalog-search input { border: 0; box-shadow: none !important; }
                .catalog-search .btn { border-radius: 10px; }
                .empty-filter { display: none; }
                .nav-link { transition: color .2s ease; }
                @media (max-width: 991px) { .hero-section { padding-top: 125px; } .hero-panel { max-width: 620px; margin: 20px auto 0; } .stat-item { border-left: 0; border-bottom: 1px solid #e7edf5; } }
                @media (max-width: 575px) { .hero-section { padding-bottom: 65px; } .floating-stat { right: 8px; bottom: 18px; } .hero-panel:after { inset: 18px -10px -10px 10px; } .stat-item { padding: 15px; } }
        .navbar-brand small {
            font-size: 0.65rem !important;
        }
        .card-feature {
            padding: 1.5rem !important;
            border-radius: 16px !important;
        }
        .d-flex.flex-wrap.gap-3 {
            flex-direction: column !important;
            gap: 0.5rem !important;
        }
        .navbar-collapse {
            background: #ffffff;
            padding: 1.25rem;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            margin-top: 0.75rem;
        }
        .navbar-collapse .d-flex {
            flex-direction: column !important;
            width: 100%;
            gap: 0.75rem;
            margin-top: 1rem;
        }
        .navbar-collapse .d-flex a {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endsection

@section('content')
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <div class="rounded-3 p-1 ms-3 d-inline-flex align-items-center justify-content-center" style="width: 50px; height: 50px; overflow: hidden;">
                    <img src="{{ asset('images/lg.jpg') }}" style="width: 100%; height: 100%; object-fit: contain;" alt="لوجو المجلس">
                </div>
                <div class="d-flex flex-column">
                    <span class="fw-bold fs-5 text-dark lh-1">مجلس الخدمة العامة الاتحادي</span>
                    <small class="text-muted fw-semibold" style="font-size: 0.7rem;">المكتبة الالكترونية العامة</small>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link fw-medium text-dark px-3" href="#features">المميزات</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium text-dark px-3" href="#how-it-works">كيف يعمل</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium text-dark px-3" href="#dashboard">لوحة التحكم</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <a href="{{ route('login') }}" class="btn btn-link text-dark fw-bold text-decoration-none ms-3">تسجيل الدخول</a>
                    <a href="{{ route('register') }}" class="btn btn-primary px-4 shadow-sm">ابدأ مجاناً</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-up">
                    <span class="badge-saas">مستقبل إدارة المكتبات الأكاديمية</span>
                    <h1 class="hero-title mb-4">
                        أدر <span class="text-gradient">المحتوى المعرفي</span> <br>
                        والأبحاث العلمية <br>
                        بنظام ذكي متكامل.
                    </h1>
                    <p class="lead text-muted mb-5">
                        المنصة المتكاملة لإدارة المجموعات المكتبية، تتبع طلبات الباحثين، ورقمنة الأرشيف العلمي. وفر الوقت لطلابك وباحثيك من خلال بوابة رقمية متطورة.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5">ابدأ الفترة التجريبية</a>
                        <a href="#how-it-works" class="btn btn-outline-primary btn-lg px-5">
                            <i class="fas fa-play-circle ms-2"></i> شاهد العرض
                        </a>
                    </div>
                    <div class="mt-5 d-flex align-items-center">
                        <div class="d-flex ms-3">
                            <img src="{{ asset('images/lg.jpg') }}" class="rounded-circle border border-white border-3" style="width: 40px; height: 40px; object-fit: cover; margin-left: -10px;" alt="عضو">
                            <img src="{{ asset('images/lg.jpg') }}" class="rounded-circle border border-white border-3" style="width: 40px; height: 40px; object-fit: cover; margin-left: -10px;" alt="عضو">
                            <img src="{{ asset('images/lg.jpg') }}" class="rounded-circle border border-white border-3" style="width: 40px; height: 40px; object-fit: cover;" alt="عضو">
                        </div>
                        <span class="text-muted small fw-medium">انضم إلينا أكثر من <strong class="text-dark">500+</strong> مؤسسة تعليمية</span>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="hero-panel">
                        <img src="{{ asset('library_system_hero_mockup_1777538561826.png') }}" class="img-fluid" alt="واجهة المكتبة الإلكترونية">
                        <div class="floating-stat"><small class="text-muted d-block">كتب منشورة</small><strong class="fs-4 text-dark">{{ number_format($publishedBooksCount) }}+</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-strip">
        <div class="container"><div class="row text-center">
            <div class="col-6 col-lg-3 stat-item"><strong class="fs-3 text-dark d-block">{{ number_format($publishedBooksCount) }}</strong><span class="text-muted small">كتاب منشور</span></div>
            <div class="col-6 col-lg-3 stat-item"><strong class="fs-3 text-dark d-block">{{ number_format($categoriesCount) }}</strong><span class="text-muted small">تصنيف معرفي</span></div>
            <div class="col-6 col-lg-3 stat-item"><strong class="fs-3 text-dark d-block">{{ number_format($authorsCount) }}</strong><span class="text-muted small">مؤلف وباحث</span></div>
            <div class="col-6 col-lg-3 stat-item"><strong class="fs-3 text-dark d-block">24/7</strong><span class="text-muted small">وصول متاح</span></div>
        </div></div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5 mt-5">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="badge-saas">مميزات النظام</span>
                <h2 class="fw-bold fs-1 mb-3">كل ما تحتاجه لإدارة <br> مكتبة رقمية حديثة</h2>
                <p class="text-muted lead mx-auto" style="max-width: 600px;">توقف عن استخدام السجلات الورقية. انتقل إلى نظام احترافي يضمن دقة البيانات وسهولة الوصول.</p>
            </div>
            <div class="row g-4 mt-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-feature">
                        <div class="feature-icon"><i class="fas fa-file-pdf"></i></div>
                        <h4 class="fw-bold mb-3">المعاينة الآمنة</h4>
                        <p class="text-muted mb-0">نظام متطور لمعاينة الكتب والأبحاث (PDF) بشكل آمن يمنع التحميل غير المصرح به ويحمي حقوق الملكية.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-feature">
                        <div class="feature-icon"><i class="fas fa-tasks"></i></div>
                        <h4 class="fw-bold mb-3">إدارة الطلبات</h4>
                        <p class="text-muted mb-0">نظام متكامل لمعالجة طلبات التحميل والطباعة من الباحثين، مع إمكانية القبول أو الرفض من قبل الإدارة.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card-feature">
                        <div class="feature-icon"><i class="fas fa-users-cog"></i></div>
                        <h4 class="fw-bold mb-3">بوابة الباحثين والطلاب</h4>
                        <p class="text-muted mb-0">واجهة مخصصة لكل فئة (طالب، باحث، موظف) تسمح لهم بمتابعة كتبهم المفضلة وطلباتهم السابقة.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="card-feature">
                        <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                        <h4 class="fw-bold mb-3">سجل التدقيق (Audit Logs)</h4>
                        <p class="text-muted mb-0">تتبع كامل لكافة العمليات داخل النظام (رفع، تعديل، حذف) لضمان أعلى مستويات الأمان والشفافية.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="card-feature">
                        <div class="feature-icon"><i class="fas fa-tags"></i></div>
                        <h4 class="fw-bold mb-3">تصنيفات متقدمة</h4>
                        <p class="text-muted mb-0">تنظيم المحتوى حسب الفئة، المؤلف، سنة النشر، والكلمات المفتاحية لتسهيل عملية البحث السريع.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
                    <div class="card-feature">
                        <div class="feature-icon"><i class="fas fa-chart-pie"></i></div>
                        <h4 class="fw-bold mb-3">إحصائيات المشاهدة</h4>
                        <p class="text-muted mb-0">تقارير حية حول الكتب الأكثر قراءة، وعدد التحميلات، ونشاط المستخدمين داخل المنصة.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Book Gallery Preview -->
    <section id="catalog" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="badge-saas">المحتوى المعرفي</span>
                <h2 class="fw-bold fs-1 mb-3">تصفح عناوين المكتبة</h2>
                <p class="text-muted lead mx-auto" style="max-width: 600px;">لمحة عن أحدث الكتب والأبحاث العلمية المضافة مؤخراً في منصتنا.</p>
            </div>
            
            <form action="{{ route('catalog.index') }}" method="GET" class="catalog-search d-flex align-items-center mx-auto mb-4">
                <i class="fas fa-search text-muted mx-3"></i><input name="search" class="form-control" placeholder="ابحث عن كتاب، مؤلف أو كلمة مفتاحية" aria-label="البحث في الكتب"><button class="btn btn-primary px-4" type="submit">بحث</button>
            </form>
            <div class="row g-4" id="book-grid">
                @forelse($recentBooks as $book)
                <div class="col-6 col-md-4 col-lg-2 book-item" data-title="{{ strtolower($book->title . ' ' . ($book->author ?? '')) }}" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 50 }}">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="position-relative">
                            @if($book->cover_storage_path)
                                @if(config('filesystems.disks.s3.bucket'))
                                    <img src="{{ $book->cover_url_handled }}" class="card-img-top" style="height: 220px; object-fit: cover;" alt="{{ $book->title }}">
                                @else
                                    <img src="{{ $book->cover_url_handled }}" class="card-img-top" style="height: 220px; object-fit: cover;" alt="{{ $book->title }}">
                                @endif
                            @else
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 220px;">
                                    <i class="fas fa-book fa-3x opacity-20"></i>
                                </div>
                            @endif
                            <div class="position-absolute top-0 end-0 p-2">
                                <span class="badge bg-primary rounded-pill small">{{ $book->category->name ?? 'عام' }}</span>
                            </div>
                        </div>
                        <div class="card-body p-3 text-center">
                            <h6 class="fw-bold text-dark text-truncate mb-1" title="{{ $book->title }}">{{ $book->title }}</h6>
                            <p class="text-muted small mb-0">{{ $book->author }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">لا توجد كتب منشورة حالياً للعرض.</p>
                </div>
                @endforelse
                <div class="col-12 text-center py-4 empty-filter"><p class="text-muted">لم نعثر على عنوان مطابق.</p></div>
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('catalog.index') }}" class="btn btn-outline-primary px-5 rounded-pill">
                    تصفح المزيد من الكتب <i class="fas fa-arrow-left ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <section id="categories" class="py-5">
        <div class="container py-4">
            <div class="mb-4"><span class="section-label">تصفح حسب الاهتمام</span><h2 class="fw-bold mt-2">التصنيفات الأكثر نشاطًا</h2></div>
            <div class="row g-3">
                @forelse($popularCategories as $category)
                    <div class="col-6 col-md-4 col-lg"><a class="category-card" href="{{ route('catalog.index', ['category' => $category->id]) }}"><i class="fas fa-layer-group text-primary mb-3"></i><strong class="d-block text-dark text-truncate">{{ $category->name }}</strong><span class="category-count small">{{ $category->books_count }} كتاب</span></a></div>
                @empty
                    <div class="col-12 text-muted">ستظهر التصنيفات عند إضافة الكتب.</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="py-5 bg-light">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0" data-aos="fade-left">
                    <span class="badge-saas">سهولة الاستخدام</span>
                    <h2 class="fw-bold fs-1 mb-4">رقمنة مكتبتك في <br> ثلاث خطوات بسيطة</h2>
                    <div class="d-flex mb-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center ms-3 flex-shrink-0" style="width: 40px; height: 40px;">1</div>
                        <div>
                            <h5 class="fw-bold">رفع المحتوى العلمي</h5>
                            <p class="text-muted">قم برفع الكتب والأبحاث بصيغة PDF مع إضافة البيانات الوصفية والكلمات المفتاحية.</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center ms-3 flex-shrink-0" style="width: 40px; height: 40px;">2</div>
                        <div>
                            <h5 class="fw-bold">إدارة الصلاحيات</h5>
                            <p class="text-muted">حدد من يمكنه المعاينة، ومن يحتاج إلى إذن للتحميل أو الطباعة بناءً على نوع العضوية.</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center ms-3 flex-shrink-0" style="width: 40px; height: 40px;">3</div>
                        <div>
                            <h5 class="fw-bold">التفاعل مع الباحثين</h5>
                            <p class="text-muted">استقبل الطلبات، تواصل مع الباحثين عبر نظام الرسائل المدمج، وتابع نمو مكتبتك.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 text-center" data-aos="fade-right">
                    <img src="/library_analytics_preview_1777538580803.png" class="img-fluid rounded-4 shadow-lg border" alt="إحصائيات النظام">
                </div>
            </div>
        </div>
    </section>

    <!-- Dashboard Preview -->
    <section id="dashboard" class="py-5 text-center" style="background-color: #f1f5f9;">
        <div class="container py-5">
            <div class="mb-5" data-aos="fade-up">
                <span class="badge-saas">مركز القيادة</span>
                <h2 class="fw-bold fs-1" style="color: #0f172a;">لوحة تحكم شاملة لكل التفاصيل</h2>
                <p class="text-muted">واجهة ذكية مصممة لتسهيل إدارة المحتوى والمستخدمين بدقة متناهية</p>
            </div>
            <div class="rounded-5 p-2 p-md-5 shadow-2xl" data-aos="zoom-in" style="background: linear-gradient(145deg, #1e293b 0%, #0f172a 100%); box-shadow: 0 40px 80px rgba(0,0,0,0.15);">
                 <img src="/library_system_hero_mockup_1777538561826.png" class="img-fluid rounded-4" style="box-shadow: 0 0 40px rgba(0,0,0,0.3);" alt="واجهة النظام">
            </div>
        </div>
    </section>

    <!-- CTA Section -->


    <!-- Footer -->
    <footer style="background-color: #001a35; color: #cbd5e1;">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-white rounded-3 p-1 ms-3 d-inline-flex" style="width: 45px; height: 45px; overflow: hidden;">
                            <img src="{{ asset('images/lg.jpg') }}" style="width: 100%; height: 100%; object-fit: contain;" alt="Logo">
                        </div>
                        <div class="d-flex flex-column">
                            <span class="fw-bold fs-5 text-white lh-1">مجلس الخدمة العامة الاتحادي</span>
                            <small class="text-white-50" style="font-size: 0.7rem;">المكتبة الالكترونية العامة</small>
                        </div>
                    </div>
                    <p class="text-white" style="max-width: 300px;">الجيل القادم من أنظمة إدارة المحتوى العلمي والأرشفة الرقمية للمؤسسات الأكاديمية.</p>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="fw-bold mb-4">المنتج</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="footer-link">المميزات</a></li>
                        <li class="mb-2"><a href="#" class="footer-link">التكاملات</a></li>
                        <li class="mb-2"><a href="#" class="footer-link">الأسعار</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="fw-bold mb-4">المؤسسة</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="footer-link">عن النظام</a></li>
                        <li class="mb-2"><a href="#" class="footer-link">الخصوصية</a></li>
                        <li class="mb-2"><a href="#" class="footer-link">الشروط</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="fw-bold mb-4">اشترك في نشرتنا البريدية</h6>
                    <p class="text-white small mb-3">احصل على آخر التحديثات والمقالات العلمية مباشرة في بريدك.</p>
                    <form class="d-flex gap-2">
                        <input type="email" class="form-control bg-dark border-secondary text-white" placeholder="بريدك الإلكتروني">
                        <button class="btn btn-primary">اشتراك</button>
                    </form>
                </div>
            </div>
            <hr class="border-secondary mb-4">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="text-white small mb-0">&copy; {{ date('Y') }} جميع الحقوق محفوظة لنظام المكتبة الرقمي.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <span class="text-white small">تم التطوير بكل <i class="fas fa-heart text-danger"></i> لخدمة العلم والعلماء.</span>
                </div>
            </div>
        </div>
    </footer>
@endsection

@section('extra_js')
<script>
    const bookSearch = document.querySelector('.catalog-search input');
    const bookItems = [...document.querySelectorAll('.book-item')];
    const emptyFilter = document.querySelector('.empty-filter');
    if (bookSearch) {
        bookSearch.addEventListener('input', (event) => {
            const query = event.target.value.trim().toLowerCase();
            let visible = 0;
            bookItems.forEach((item) => {
                const matches = !query || item.dataset.title.includes(query);
                item.style.display = matches ? '' : 'none';
                if (matches) visible++;
            });
            if (emptyFilter) emptyFilter.style.display = visible ? 'none' : 'block';
        });
    }
</script>
@endsection
