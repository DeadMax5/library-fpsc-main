@extends('layouts.app')

@section('title', 'الصفحة الرئيسية')

@section('content')
<div class="student-home">
    {{-- Hero Slider Section --}}
    <div class="hero-slider mb-4" id="heroSlider">
        <div class="slider-track">
            {{-- Slide 1: Welcome --}}
            <div class="slide active" data-slide="0">
                <div class="slide-bg slide-bg-1"></div>
                <div class="slide-content">
                    <div class="slide-text">
                        <span class="slide-badge"><i class="fas fa-hand-sparkles me-1"></i> أهلاً وسهلاً</span>
                        <h2 class="slide-title">مرحباً بك، {{ Auth::user()->full_name }}!</h2>
                        <p class="slide-desc">استكشف مكتبة مجلس الخدمة العامة الاتحادي الرقمية — اطلع على أحدث الإصدارات والمراجع العلمية</p>
                        <a href="{{ route('catalog.index') }}" class="slide-btn">
                            <i class="fas fa-compass me-2"></i> تصفح المكتبة
                        </a>
                    </div>
                    <div class="slide-visual">
                        <div class="floating-icon fi-1"><i class="fas fa-book-open"></i></div>
                        <div class="floating-icon fi-2"><i class="fas fa-graduation-cap"></i></div>
                        <div class="floating-icon fi-3"><i class="fas fa-lightbulb"></i></div>
                    </div>
                </div>
            </div>

            {{-- Slide 2: Catalog --}}
            <div class="slide" data-slide="1">
                <div class="slide-bg slide-bg-2"></div>
                <div class="slide-content">
                    <div class="slide-text">
                        <span class="slide-badge"><i class="fas fa-search me-1"></i> اكتشف</span>
                        <h2 class="slide-title">+{{ number_format($stats['total_books']) }} كتاب رقمي</h2>
                        <p class="slide-desc">مكتبة رقمية شاملة تضم آلاف المراجع العلمية والأكاديمية في مختلف التخصصات</p>
                        <a href="{{ route('catalog.index') }}" class="slide-btn">
                            <i class="fas fa-search me-2"></i> استعرض الكتب
                        </a>
                    </div>
                    <div class="slide-visual">
                        <div class="floating-icon fi-1"><i class="fas fa-database"></i></div>
                        <div class="floating-icon fi-2"><i class="fas fa-server"></i></div>
                        <div class="floating-icon fi-3"><i class="fas fa-search"></i></div>
                    </div>
                </div>
            </div>

            {{-- Slide 3: Upload --}}
            <div class="slide" data-slide="2">
                <div class="slide-bg slide-bg-3"></div>
                <div class="slide-content">
                    <div class="slide-text">
                        <span class="slide-badge"><i class="fas fa-cloud-upload-alt me-1"></i> ساهم</span>
                        <h2 class="slide-title">شارك المعرفة</h2>
                        <p class="slide-desc">أضف مساهماتك العلمية — ارفع أبحاثك وكتبك وشاركها مع المجتمع الأكاديمي</p>
                        <a href="{{ route('books.upload') }}" class="slide-btn">
                            <i class="fas fa-upload me-2"></i> رفع كتاب جديد
                        </a>
                    </div>
                    <div class="slide-visual">
                        <div class="floating-icon fi-1"><i class="fas fa-pen-fancy"></i></div>
                        <div class="floating-icon fi-2"><i class="fas fa-file-pdf"></i></div>
                        <div class="floating-icon fi-3"><i class="fas fa-cloud"></i></div>
                    </div>
                </div>
            </div>

            {{-- Slide 4: Profile --}}
            <div class="slide" data-slide="3">
                <div class="slide-bg slide-bg-4"></div>
                <div class="slide-content">
                    <div class="slide-text">
                        <span class="slide-badge"><i class="fas fa-user-graduate me-1"></i> ملفك الأكاديمي</span>
                        <h2 class="slide-title">أكمل ملفك الشخصي</h2>
                        <p class="slide-desc">أضف خبراتك العلمية وشهاداتك ومهاراتك لتبني حضوراً أكاديمياً مميزاً</p>
                        <a href="{{ route('profile.edit') }}" class="slide-btn">
                            <i class="fas fa-user-edit me-2"></i> تعديل الملف الشخصي
                        </a>
                    </div>
                    <div class="slide-visual">
                        <div class="floating-icon fi-1"><i class="fas fa-award"></i></div>
                        <div class="floating-icon fi-2"><i class="fas fa-certificate"></i></div>
                        <div class="floating-icon fi-3"><i class="fas fa-star"></i></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Navigation Arrows --}}
        <button class="slider-arrow arrow-next" onclick="heroSliderNav(-1)" aria-label="السابق">
            <i class="fas fa-chevron-right"></i>
        </button>
        <button class="slider-arrow arrow-prev" onclick="heroSliderNav(1)" aria-label="التالي">
            <i class="fas fa-chevron-left"></i>
        </button>

        {{-- Dots + Progress --}}
        <div class="slider-controls">
            <div class="slider-dots">
                <button class="dot active" onclick="heroSliderGoTo(0)"><span class="dot-progress"></span></button>
                <button class="dot" onclick="heroSliderGoTo(1)"><span class="dot-progress"></span></button>
                <button class="dot" onclick="heroSliderGoTo(2)"><span class="dot-progress"></span></button>
                <button class="dot" onclick="heroSliderGoTo(3)"><span class="dot-progress"></span></button>
            </div>
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card stat-books">
                <div class="stat-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-number">{{ number_format($stats['total_books']) }}</h3>
                    <span class="stat-label">كتاب متاح</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-categories">
                <div class="stat-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-number">{{ number_format($stats['total_categories']) }}</h3>
                    <span class="stat-label">تصنيف علمي</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-favorites">
                <div class="stat-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-number">{{ number_format($stats['my_favorites']) }}</h3>
                    <span class="stat-label">في مفضلتي</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Browse by Category --}}
    @if($categories->count() > 0)
    <div class="section-block mb-4">
        <div class="section-header">
            <h5 class="section-title"><i class="fas fa-tags me-2"></i> تصفح حسب التصنيف</h5>
        </div>
        <div class="categories-grid">
            @foreach($categories as $cat)
            <a href="{{ route('catalog.index', ['category' => $cat->id]) }}" class="category-chip">
                <i class="fas fa-folder-open me-2"></i>
                <span>{{ $cat->name }}</span>
                <span class="chip-count">{{ $cat->books_count }}</span>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Recently Added Books --}}
    <div class="section-block mb-4">
        <div class="section-header">
            <h5 class="section-title"><i class="fas fa-clock me-2"></i> أحدث الإصدارات</h5>
            <a href="{{ route('catalog.index', ['sort' => 'latest']) }}" class="section-link">عرض الكل <i class="fas fa-arrow-left ms-1"></i></a>
        </div>
        <div class="books-scroll-container">
            <div class="books-scroll-row">
                @forelse($recentBooks as $book)
                <div class="book-card-home">
                    <a href="{{ route('book.show', $book) }}" class="text-decoration-none" style="pointer-events: auto; display: block;">
                        <div class="book-cover-wrapper" style="pointer-events: none;">
                            @if($book->cover_url_handled)
                                <img src="{{ $book->cover_url_handled }}" alt="{{ $book->title }}" class="book-cover-img" style="pointer-events: none;">
                            @else
                                <div class="book-cover-placeholder" style="pointer-events: none;">
                                    <i class="fas fa-book fa-3x"></i>
                                </div>
                            @endif
                            <div class="book-overlay">
                                <span class="overlay-btn"><i class="fas fa-eye"></i> معاينة</span>
                            </div>
                        </div>
                        <div class="book-info-home" style="pointer-events: none;">
                            <h6 class="book-title-home" title="{{ $book->title }}">{{ Str::limit($book->title, 35) }}</h6>
                            <p class="book-author-home">{{ Str::limit($book->author, 25) }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                @if($book->category)
                                    <span class="book-category-badge">{{ $book->category->name }}</span>
                                @endif
                                <span class="text-warning small d-flex align-items-center gap-1 fw-bold">
                                    <i class="fas fa-star" style="font-size: 0.75rem;"></i>
                                    {{ number_format($book->averageRating(), 1) }}
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
                @empty
                <div class="text-center text-muted py-5 w-100">
                    <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i>
                    <p>لم يتم إضافة كتب بعد</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Popular Books --}}
    @if($popularBooks->count() > 0)
    <div class="section-block mb-4">
        <div class="section-header">
            <h5 class="section-title"><i class="fas fa-fire me-2 text-danger"></i> الأكثر قراءة</h5>
            <a href="{{ route('catalog.index', ['sort' => 'popular']) }}" class="section-link">عرض الكل <i class="fas fa-arrow-left ms-1"></i></a>
        </div>
        <div class="row g-3">
            @foreach($popularBooks as $book)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('book.show', $book) }}" class="text-decoration-none" style="pointer-events: auto; display: block;">
                    <div class="popular-book-card" style="pointer-events: none;">
                        <div class="popular-cover">
                            @if($book->cover_url_handled)
                                <img src="{{ $book->cover_url_handled }}" alt="{{ $book->title }}" style="pointer-events: none;">
                            @else
                                <div class="popular-cover-placeholder" style="pointer-events: none;">
                                    <i class="fas fa-book fa-2x"></i>
                                </div>
                            @endif
                            <div class="view-count-badge">
                                <i class="fas fa-eye me-1"></i>{{ $book->view_count }}
                            </div>
                        </div>
                        <h6 class="popular-title">{{ Str::limit($book->title, 30) }}</h6>
                        <small class="popular-author">{{ Str::limit($book->author, 20) }}</small>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- My Favorites --}}
    @if($favoriteBooks->count() > 0)
    <div class="section-block mb-4">
        <div class="section-header">
            <h5 class="section-title"><i class="fas fa-heart me-2 text-danger"></i> مفضلتي</h5>
            <a href="{{ route('catalog.index', ['favorites' => 1]) }}" class="section-link">عرض الكل <i class="fas fa-arrow-left ms-1"></i></a>
        </div>
        <div class="row g-3">
            @foreach($favoriteBooks as $book)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('book.show', $book) }}" class="text-decoration-none" style="pointer-events: auto; display: block;">
                    <div class="popular-book-card favorite-card" style="pointer-events: none;">
                        <div class="popular-cover">
                            @if($book->cover_url_handled)
                                <img src="{{ $book->cover_url_handled }}" alt="{{ $book->title }}" style="pointer-events: none;">
                            @else
                                <div class="popular-cover-placeholder" style="pointer-events: none;">
                                    <i class="fas fa-book fa-2x"></i>
                                </div>
                            @endif
                            <div class="favorite-badge">
                                <i class="fas fa-heart"></i>
                            </div>
                        </div>
                        <h6 class="popular-title">{{ Str::limit($book->title, 30) }}</h6>
                        <small class="popular-author">{{ Str::limit($book->author, 20) }}</small>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Quick Actions --}}
    <div class="section-block mb-4">
        <div class="section-header">
            <h5 class="section-title"><i class="fas fa-bolt me-2"></i> وصول سريع</h5>
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <a href="{{ route('catalog.index') }}" class="quick-action-card action-catalog">
                    <div class="action-icon"><i class="fas fa-search"></i></div>
                    <div class="action-info">
                        <h6>تصفح المكتبة</h6>
                        <small>ابحث واستكشف جميع الكتب المتاحة</small>
                    </div>
                    <i class="fas fa-chevron-left action-arrow"></i>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('books.upload') }}" class="quick-action-card action-upload">
                    <div class="action-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                    <div class="action-info">
                        <h6>رفع كتاب</h6>
                        <small>ساهم بإضافة كتاب إلى المكتبة</small>
                    </div>
                    <i class="fas fa-chevron-left action-arrow"></i>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('profile.edit') }}" class="quick-action-card action-profile">
                    <div class="action-icon"><i class="fas fa-user-edit"></i></div>
                    <div class="action-info">
                        <h6>ملفي الشخصي</h6>
                        <small>حدّث معلوماتك الشخصية والعلمية</small>
                    </div>
                    <i class="fas fa-chevron-left action-arrow"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- System Feedback Modal (NEW) --}}
    @if(!$hasRecentFeedback)
    <div class="modal fade" id="systemFeedbackModal" tabindex="-1" aria-labelledby="systemFeedbackModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-header bg-primary text-white border-0 rounded-top-4 p-4">
                    <h5 class="modal-title fw-bold" id="systemFeedbackModalLabel">
                        <i class="fas fa-star-half-alt me-2 text-warning"></i> قيم تجربتك في المنصة
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" onclick="resetFeedbackTimer()"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-secondary small mb-4">
                        نحن نهتم جداً برأيك لتطوير خدمات المكتبة وتجربتك الأكاديمية معنا. رأيك يساعدنا على الارتقاء بالمنصة.
                    </p>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold mb-3 d-block text-center text-primary">ما هو انطباعك العام عن المنصة؟</label>
                        <div class="feedback-options-grid d-flex flex-wrap gap-2 justify-content-center">
                            @php
                                $options = [
                                    1 => ['label' => 'ضعيف'],
                                    2 => ['label' => 'مقبول'],
                                    3 => ['label' => 'جيد'],
                                    4 => ['label' => 'جيد جداً'],
                                    5 => ['label' => 'ممتاز'],
                                ];
                            @endphp
                            @foreach($options as $val => $opt)
                            <button type="button" class="btn btn-outline-secondary btn-feedback-opt flex-grow-1 p-2 rounded-3 text-center border d-flex flex-column align-items-center justify-content-center gap-1" data-val="{{ $val }}" onclick="setSysRating({{ $val }})">
                                
                                <span class="small fw-bold">{{ $opt['label'] }}</span>
                                <div class="feedback-stars-mini d-flex text-warning fs-6">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa{{ $i <= $val ? 's' : 'r' }} fa-star"></i>
                                    @endfor
                                </div>
                            </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-primary">رأيك أو مقترحك (اختياري)</label>
                        <textarea id="sysFeedbackText" class="form-control rounded-3 p-3" rows="3" placeholder="أدخل رأيك أو مقترحك هنا..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0 d-flex gap-2">
                    <button type="button" class="btn btn-light flex-grow-1 rounded-3 py-2 fw-bold" data-bs-dismiss="modal" onclick="resetFeedbackTimer()">لاحقاً</button>
                    <button type="button" onclick="submitSystemFeedback()" class="btn btn-primary flex-grow-1 rounded-3 py-2 fw-bold d-flex align-items-center justify-content-center gap-2">
                        <i class="fas fa-paper-plane"></i> إرسال التقييم
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
    /* ===== Hero Slider ===== */
    .hero-slider {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        height: 340px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.12);
    }
    .slider-track { position: relative; width: 100%; height: 100%; }
    .slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1), visibility 0.8s;
        z-index: 1;
    }
    .slide.active {
        opacity: 1;
        visibility: visible;
        z-index: 2;
    }
    .slide-bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
    .slide-bg-1 {
        background-image: linear-gradient(135deg, rgba(0, 70, 155, 0.9) 0%, rgba(0, 26, 53, 0.95) 60%, rgba(0, 40, 85, 1) 100%);
    }
    .slide-bg-2 {
        background-image: linear-gradient(135deg, rgba(13, 148, 136, 0.9) 0%, rgba(6, 78, 59, 0.95) 60%, rgba(6, 95, 70, 1) 100%);
    }
    .slide-bg-3 {
        background-image: linear-gradient(135deg, rgba(124, 58, 237, 0.9) 0%, rgba(49, 46, 129, 0.95) 60%, rgba(59, 7, 100, 1) 100%);
    }
    .slide-bg-4 {
        background-image: linear-gradient(135deg, rgba(180, 83, 9, 0.9) 0%, rgba(120, 53, 15, 0.95) 60%, rgba(69, 26, 3, 1) 100%);
    }
    /* Decorative shapes on each slide */
    .slide-bg::before, .slide-bg::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,0.04);
    }
    .slide-bg::before { width: 400px; height: 400px; top: -150px; right: -80px; }
    .slide-bg::after { width: 200px; height: 200px; bottom: -60px; left: -40px; background: rgba(255,255,255,0.06); }

    .slide-content {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        height: 100%;
        padding: 40px 45px;
        color: white;
    }
    .slide-text { max-width: 580px; }
    .slide-badge {
        display: inline-block;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 16px;
        border: 1px solid rgba(255,255,255,0.2);
    }
    .slide-title {
        font-size: 2rem;
        font-weight: 900;
        margin-bottom: 12px;
        line-height: 1.3;
        text-shadow: 0 2px 10px rgba(0,0,0,0.15);
    }
    .slide.active .slide-title {
        animation: slideUp 0.7s ease-out 0.1s both;
    }
    .slide.active .slide-badge {
        animation: slideUp 0.7s ease-out 0s both;
    }
    .slide.active .slide-desc {
        animation: slideUp 0.7s ease-out 0.2s both;
    }
    .slide.active .slide-btn {
        animation: slideUp 0.7s ease-out 0.3s both;
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(25px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .slide-desc {
        font-size: 0.95rem;
        opacity: 0.88;
        line-height: 1.8;
        margin-bottom: 22px;
        max-width: 480px;
    }
    .slide-btn {
        display: inline-flex;
        align-items: center;
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.3);
        color: white;
        padding: 12px 30px;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        backdrop-filter: blur(10px);
        transition: all 0.3s;
        font-size: 0.9rem;
    }
    .slide-btn:hover {
        background: white;
        color: #1e293b;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }

    /* Floating Icons */
    .slide-visual {
        position: relative;
        width: 200px;
        height: 200px;
        flex-shrink: 0;
    }
    .floating-icon {
        position: absolute;
        width: 60px;
        height: 60px;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: rgba(255,255,255,0.8);
    }
    .fi-1 { top: 10px; right: 10px; animation: float1 4s ease-in-out infinite; }
    .fi-2 { top: 80px; right: 90px; animation: float2 5s ease-in-out infinite; width: 50px; height: 50px; font-size: 20px; }
    .fi-3 { bottom: 20px; right: 30px; animation: float3 3.5s ease-in-out infinite; width: 45px; height: 45px; font-size: 18px; }
    @keyframes float1 { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }
    @keyframes float2 { 0%, 100% { transform: translateY(0) rotate(0); } 50% { transform: translateY(-8px) rotate(5deg); } }
    @keyframes float3 { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }

    /* Arrows */
    .slider-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: none;
        background: rgba(255,255,255,0.12);
        backdrop-filter: blur(10px);
        color: white;
        font-size: 14px;
        cursor: pointer;
        z-index: 10;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .slider-arrow:hover { background: rgba(255,255,255,0.3); transform: translateY(-50%) scale(1.1); }
    .arrow-next { right: 15px; }
    .arrow-prev { left: 15px; }

    /* Dots */
    .slider-controls {
        position: absolute;
        bottom: 18px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
    }
    .slider-dots { display: flex; gap: 8px; }
    .dot {
        width: 32px;
        height: 4px;
        border-radius: 4px;
        border: none;
        background: rgba(255,255,255,0.25);
        cursor: pointer;
        padding: 0;
        position: relative;
        overflow: hidden;
        transition: all 0.3s;
    }
    .dot.active { width: 48px; background: rgba(255,255,255,0.3); }
    .dot-progress {
        position: absolute;
        inset: 0;
        background: white;
        border-radius: 4px;
        transform: scaleX(0);
        transform-origin: right;
    }
    .dot.active .dot-progress {
        animation: dotFill 6s linear forwards;
    }
    @keyframes dotFill {
        from { transform: scaleX(0); }
        to { transform: scaleX(1); }
    }

    @media (max-width: 768px) {
        .hero-slider { height: 260px; }
        .slide-content { padding: 25px 20px; }
        .slide-title { font-size: 1.4rem; }
        .slide-desc { font-size: 0.82rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .slide-visual { display: none; }
        .slider-arrow { width: 34px; height: 34px; font-size: 12px; }
    }

    /* ===== Stat Cards ===== */
    .stat-card {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 22px 20px;
        border-radius: 16px;
        background: white;
        border: 1px solid #f1f5f9;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        transition: all 0.3s ease;
    }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.08); }
    .stat-icon {
        width: 55px; height: 55px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }
    .stat-books .stat-icon { background: #eff6ff; color: #3b82f6; }
    .stat-categories .stat-icon { background: #f0fdf4; color: #22c55e; }
    .stat-favorites .stat-icon { background: #fef2f2; color: #ef4444; }
    .stat-number { font-size: 1.8rem; font-weight: 800; color: #1e293b; margin-bottom: 0; line-height: 1; }
    .stat-label { font-size: 0.85rem; color: #94a3b8; font-weight: 500; }

    /* ===== Section Blocks ===== */
    .section-block {
        background: white;
        border-radius: 16px;
        padding: 25px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 2px 12px rgba(0,0,0,0.03);
    }
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .section-title { font-weight: 700; color: #1e293b; margin-bottom: 0; font-size: 1.05rem; }
    .section-link {
        font-size: 0.85rem;
        color: var(--primary-color, #00469b);
        text-decoration: none;
        font-weight: 600;
        transition: all 0.2s;
    }
    .section-link:hover { opacity: 0.7; }

    /* ===== Categories Grid ===== */
    .categories-grid { display: flex; flex-wrap: wrap; gap: 10px; }
    .category-chip {
        display: inline-flex;
        align-items: center;
        padding: 10px 18px;
        border-radius: 50px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.2s;
    }
    .category-chip:hover {
        background: var(--primary-color, #00469b);
        color: white;
        border-color: var(--primary-color, #00469b);
        transform: translateY(-2px);
    }
    .category-chip:hover .chip-count { background: rgba(255,255,255,0.2); color: white; }
    .chip-count {
        background: #e2e8f0;
        color: #64748b;
        padding: 2px 10px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        margin-right: 8px;
        transition: all 0.2s;
    }

    /* ===== Books Horizontal Scroll ===== */
    .books-scroll-container { overflow-x: auto; margin: 0 -10px; padding: 0 10px; scrollbar-width: thin; }
    .books-scroll-row { display: flex; gap: 18px; padding-bottom: 10px; }
    .book-card-home {
        flex: 0 0 170px;
        transition: all 0.3s;
    }
    .book-card-home:hover { transform: translateY(-5px); }
    .book-cover-wrapper {
        position: relative;
        width: 100%;
        height: 220px;
        border-radius: 12px;
        overflow: hidden;
        background: #f1f5f9;
    }
    .book-cover-img { width: 100%; height: 100%; object-fit: cover; }
    .book-cover-placeholder {
        width: 100%; height: 100%;
        display: flex; align-items: center; justify-content: center;
        color: #cbd5e1; background: #f8fafc;
    }
    .book-overlay {
        position: absolute; inset: 0;
        background: rgba(0,0,0,0.5);
        display: flex; align-items: center; justify-content: center;
        opacity: 0;
        transition: all 0.3s;
        pointer-events: none;
    }
    .book-card-home:hover .book-overlay { opacity: 1; }
    .overlay-btn {
        color: white;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(4px);
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        pointer-events: none;
    }
    .book-info-home { padding: 10px 2px; }
    .book-title-home {
        font-size: 0.85rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 3px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .book-author-home { font-size: 0.75rem; color: #94a3b8; margin-bottom: 5px; }
    .book-category-badge {
        font-size: 0.7rem;
        background: #eff6ff;
        color: #3b82f6;
        padding: 3px 10px;
        border-radius: 50px;
        font-weight: 600;
    }

    /* ===== Popular/Favorite Book Cards ===== */
    .popular-book-card {
        text-align: center;
        transition: all 0.3s;
        padding: 10px;
        border-radius: 12px;
    }
    .popular-book-card:hover { background: #f8fafc; transform: translateY(-3px); }
    .popular-cover {
        position: relative;
        width: 100%;
        height: 180px;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 10px;
        background: #f1f5f9;
    }
    .popular-cover img { width: 100%; height: 100%; object-fit: cover; }
    .popular-cover-placeholder {
        width: 100%; height: 100%;
        display: flex; align-items: center; justify-content: center;
        color: #cbd5e1;
    }
    .view-count-badge {
        position: absolute;
        bottom: 8px; right: 8px;
        background: rgba(0,0,0,0.7);
        color: white;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 600;
        backdrop-filter: blur(4px);
        pointer-events: none;
    }
    .favorite-badge {
        position: absolute;
        top: 8px; left: 8px;
        background: #ef4444;
        color: white;
        width: 28px; height: 28px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.7rem;
        pointer-events: none;
    }
    .popular-title {
        font-size: 0.82rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 2px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .popular-author { font-size: 0.72rem; color: #94a3b8; }

    /* ===== Quick Actions ===== */
    .quick-action-card {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px;
        border-radius: 14px;
        text-decoration: none;
        color: inherit;
        border: 1px solid #f1f5f9;
        transition: all 0.3s;
        background: #fafbfc;
    }
    .quick-action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        color: inherit;
    }
    .action-icon {
        width: 50px; height: 50px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .action-catalog .action-icon { background: #eff6ff; color: #3b82f6; }
    .action-upload .action-icon { background: #f0fdf4; color: #22c55e; }
    .action-profile .action-icon { background: #fdf4ff; color: #a855f7; }
    .action-info h6 { font-weight: 700; margin-bottom: 2px; font-size: 0.9rem; color: #1e293b; }
    .action-info small { color: #94a3b8; font-size: 0.78rem; }
    .action-arrow { color: #cbd5e1; margin-right: auto; font-size: 0.8rem; }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
        .welcome-card { padding: 25px 20px; }
        .welcome-title { font-size: 1.2rem; }
        .books-scroll-row { gap: 12px; }
        .book-card-home { flex: 0 0 140px; }
        .book-cover-wrapper { height: 180px; }
        .popular-cover { height: 140px; }
    }
</style>

<script>
(function() {
    let currentSlide = 0;
    const totalSlides = 4;
    const intervalTime = 6000;
    let autoPlayTimer = null;

    function goToSlide(index) {
        const slides = document.querySelectorAll('#heroSlider .slide');
        const dots = document.querySelectorAll('#heroSlider .dot');

        // Remove active from all
        slides.forEach(s => s.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));

        // Set new active
        currentSlide = (index + totalSlides) % totalSlides;
        slides[currentSlide].classList.add('active');
        dots[currentSlide].classList.add('active');
    }

    function startAutoPlay() {
        stopAutoPlay();
        autoPlayTimer = setInterval(() => {
            goToSlide(currentSlide + 1);
        }, intervalTime);
    }

    function stopAutoPlay() {
        if (autoPlayTimer) clearInterval(autoPlayTimer);
    }

    // Expose to global for onclick handlers
    window.heroSliderNav = function(dir) {
        goToSlide(currentSlide + dir);
        startAutoPlay(); // restart timer after manual nav
    };

    window.heroSliderGoTo = function(index) {
        goToSlide(index);
        startAutoPlay();
    };

    // Pause on hover
    const slider = document.getElementById('heroSlider');
    if (slider) {
        slider.addEventListener('mouseenter', stopAutoPlay);
        slider.addEventListener('mouseleave', startAutoPlay);
    }

    // Touch/Swipe support
    let touchStartX = 0;
    if (slider) {
        slider.addEventListener('touchstart', (e) => {
            touchStartX = e.touches[0].clientX;
            stopAutoPlay();
        }, { passive: true });

        slider.addEventListener('touchend', (e) => {
            const diff = touchStartX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 50) {
                // RTL: swipe directions are reversed
                goToSlide(currentSlide + (diff < 0 ? 1 : -1));
            }
            startAutoPlay();
        }, { passive: true });
    }

    // Start
    startAutoPlay();
})();
</script>

<script>
    let selectedSysRating = 0;

    function setSysRating(val) {
        selectedSysRating = val;
        // Highlight chosen option
        const buttons = document.querySelectorAll('.btn-feedback-opt');
        buttons.forEach(btn => {
            if (parseInt(btn.getAttribute('data-val')) === val) {
                btn.classList.remove('btn-outline-secondary');
                btn.classList.add('btn-primary', 'text-white');
            } else {
                btn.classList.add('btn-outline-secondary');
                btn.classList.remove('btn-primary', 'text-white');
            }
        });
    }

    function submitSystemFeedback() {
        if (selectedSysRating === 0) {
            Swal.fire('تنبيه', 'يرجى اختيار تقييمك العام للمنصة أولاً', 'warning');
            return;
        }

        const feedback = document.getElementById('sysFeedbackText').value;

        fetch('/system/feedback', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ rating: selectedSysRating, feedback: feedback })
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => { throw err; });
            }
            return response.json();
        })
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'تم الإرسال!',
                    text: data.message,
                    timer: 3000
                }).then(() => {
                    // Hide Bootstrap modal cleanly
                    const modalEl = document.getElementById('systemFeedbackModal');
                    if (modalEl) {
                        const modalInstance = bootstrap.Modal.getInstance(modalEl);
                        if (modalInstance) modalInstance.hide();
                    }
                    localStorage.removeItem('session_start_time'); // clear timer
                });
            } else {
                Swal.fire('خطأ', data.message || 'حدث خطأ أثناء إرسال تقييمك', 'error');
            }
        }).catch(err => {
            Swal.fire('خطأ', err.message || 'حدث خطأ أثناء إرسال التقييم', 'error');
        });
    }

    function resetFeedbackTimer() {
        // Postpone it by starting a fresh 5 minute session on reload or close
        localStorage.setItem('session_start_time', Date.now());
    }

    // Modal Trigger Logic
    document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('systemFeedbackModal');
        if (!modalEl) return;

        // Check if testing directly via URL parameter
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('test_feedback')) {
            const modal = new bootstrap.Modal(modalEl);
            modal.show();
            return;
        }

        // Persistent 5-minute timer logic across refreshes
        let startTime = localStorage.getItem('session_start_time');
        if (!startTime) {
            startTime = Date.now();
            localStorage.setItem('session_start_time', startTime);
        }

        const fiveMinutes = 1 * 60 * 1000; // 5 minutes exactly
        const elapsed = Date.now() - parseInt(startTime);

        if (elapsed >= fiveMinutes) {
            const modal = new bootstrap.Modal(modalEl);
            modal.show();
        } else {
            const remaining = fiveMinutes - elapsed;
            setTimeout(() => {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }, remaining);
        }
    });
</script>
@endsection
