@extends('layouts.app')

@section('content')
@push('styles')
<link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
@endpush

<div class="dash-container">
    
    <!-- Header Welcome Bar -->
    <div class="dash-welcome d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold mb-1">لوحة التحكم والمتابعة</h2>
            <p class="mb-0 opacity-75">مرحباً بك مجدداً في نظام إدارة المكتبة. إليك آخر الإحصائيات والبيانات العامة اليوم.</p>
        </div>
        <div>
            <span class="dashboard-date-badge px-3 py-2 rounded-pill fs-6 d-flex align-items-center gap-2">
                <i class="far fa-calendar-alt"></i> {{ now()->translatedFormat('l, d F Y') }}
            </span>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="row g-4 mb-4">
        <!-- 1. Total Books -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="stat-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon" style="color: #4f46e5; background-color: #eef2ff;">
                        <i class="fas fa-book"></i>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1 rounded-pill small">الكتب</span>
                </div>
                <h3 class="fw-bold mb-1" style="color: #1e293b;">{{ $stats['total_books'] }}</h3>
                <h6 class="text-muted mb-0 small">{{ __('messages.published') }}: {{ $stats['published_books'] }}</h6>
            </div>
        </div>

        <!-- 2. Pending Reviews -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="stat-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon" style="color: #ea580c; background-color: #fff7ed;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1 rounded-pill small">قيد المراجعة</span>
                </div>
                <h3 class="fw-bold mb-1" style="color: #1e293b;">{{ $stats['pending_reviews'] }}</h3>
                <h6 class="text-muted mb-0 small">{{ __('messages.requires_action') }}</h6>
            </div>
        </div>

        <!-- 3. System Users -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="stat-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon" style="color: #16a34a; background-color: #f0fdf4;">
                        <i class="fas fa-users"></i>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill small">المستخدمين</span>
                </div>
                <h3 class="fw-bold mb-1" style="color: #1e293b;">{{ $stats['total_users'] }}</h3>
                <h6 class="text-muted mb-0 small">{{ __('messages.active_users') }}</h6>
            </div>
        </div>

        <!-- 4. Global Previews -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="stat-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon" style="color: #0284c7; background-color: #f0f9ff;">
                        <i class="fas fa-eye"></i>
                    </div>
                    <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded-pill small">جلسات القراءة</span>
                </div>
                <h3 class="fw-bold mb-1" style="color: #1e293b;">{{ $stats['total_previews'] }}</h3>
                <h6 class="text-muted mb-0 small">{{ __('messages.active') }}: {{ $stats['active_previews'] }}</h6>
            </div>
        </div>

        <!-- 5. Book Ratings -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="stat-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon" style="color: #dc2626; background-color: #fef2f2;">
                        <i class="fas fa-star"></i>
                    </div>
                    <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill small">تقييمات الكتب</span>
                </div>
                <h3 class="fw-bold mb-1" style="color: #1e293b;">{{ $stats['total_book_ratings'] ?? 0 }}</h3>
                <h6 class="text-muted mb-0 small">المعدل العام: {{ $stats['avg_book_rating'] ?? 0 }}/5</h6>
            </div>
        </div>

        <!-- 6. Platform Feedbacks -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="stat-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon" style="color: #6366f1; background-color: #eef2ff;">
                        <i class="fas fa-magic"></i>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1 rounded-pill small">تقييمات المنصة</span>
                </div>
                <h3 class="fw-bold mb-1" style="color: #1e293b;">{{ $stats['total_system_feedbacks'] ?? 0 }}</h3>
                <h6 class="text-muted mb-0 small">معدل انطباع المنصة: {{ $stats['avg_system_rating'] ?? 0 }}/5</h6>
            </div>
        </div>
    </div>

    <!-- Middle Content: Charts & Analytics -->
    <div class="row">
        <!-- Wide Column (Charts & Visuals) -->
        <div class="col-lg-8 mb-4">
            
            <!-- Quick Link Buttons Card -->
            <div class="custom-card mb-4">
                <div class="card-header bg-white">
                   <h5 class="mb-0 text-dark fw-bold"><i class="fas fa-th me-2 text-primary"></i> {{ __('messages.quick_access') }}</h5>
                </div>
                <div class="card-body d-flex gap-3 flex-wrap">
                    @if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Library Admin'))
                    <a href="{{ route('admin.books.create') }}" class="btn btn-primary d-flex align-items-center gap-2 px-4 py-2 flex-grow-1 shadow-sm">
                        <i class="fas fa-plus-circle"></i> {{ __('messages.upload_new_book') }}
                    </a>
                    <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-2 px-4 py-2 flex-grow-1">
                        <i class="fas fa-tasks"></i> {{ __('messages.manage_workflow') }}
                    </a>
                    @endif
                    <a href="{{ route('catalog.index') }}" class="btn btn-outline-info d-flex align-items-center gap-2 px-4 py-2 flex-grow-1">
                        <i class="fas fa-search"></i> {{ __('messages.search_catalog') }}
                    </a>
                </div>
            </div>

            <!-- Charts Analytics Card -->
            <div class="custom-card analytics-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0 text-dark fw-bold"><i class="fas fa-chart-pie me-2 text-success"></i> {{ __('messages.analytics') }}</h5>
                    <span class="small text-muted"><i class="fas fa-arrows-rotate me-1"></i> بيانات مباشرة من النظام</span>
                </div>
                <div class="card-body">
                    <div class="row g-3 analytics-grid">
                        <div class="col-md-6">
                            <div class="chart-panel"><div class="chart-title"><i class="fas fa-list me-1 text-primary"></i> {{ __('messages.books_per_category') }}</div><canvas id="categoryChart"></canvas></div>
                        </div>
                        <div class="col-md-6">
                            <div class="chart-panel"><div class="chart-title"><i class="fas fa-chart-line me-1 text-info"></i> {{ __('messages.preview_usage') }}</div><canvas id="previewChart"></canvas></div>
                        </div>
                        <div class="col-md-6">
                            <div class="chart-panel"><div class="chart-title"><i class="fas fa-users-cog me-1 text-success"></i> {{ __('messages.users_distribution') }}</div><canvas id="usersChart"></canvas></div>
                        </div>
                        <div class="col-md-6">
                            <div class="chart-panel"><div class="chart-title"><i class="fas fa-plus-square me-1 text-warning"></i> {{ __('messages.book_growth') }}</div><canvas id="booksChart"></canvas></div>
                        </div>
                        <div class="col-md-6">
                            <div class="chart-panel"><div class="chart-title"><i class="fas fa-graduation-cap me-1 text-secondary"></i> {{ __('messages.users_education_stats') }}</div><canvas id="educationChart"></canvas></div>
                        </div>
                        <div class="col-md-6">
                            <div class="chart-panel"><div class="chart-title"><i class="fas fa-birthday-cake me-1 text-danger"></i> {{ __('messages.users_age_stats') }}</div><canvas id="ageChart"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Narrow Column (Real-time Insights) -->
        <div class="col-lg-4 mb-4">
            
            <!-- Most Viewed Books -->
            <div class="custom-card mb-4 h-auto">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 text-dark fw-bold">
                        <i class="fas fa-fire me-2 text-danger"></i> {{ __('messages.most_viewed_books') }}
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($topBooks as $book)
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3 px-4 top-book-item border-0">
                            <div class="d-flex align-items-center gap-3">
                                @if($book->cover_url_handled)
                                    <img src="{{ $book->cover_url_handled }}" class="rounded shadow-sm" style="width: 45px; height: 58px; object-fit: cover;">
                                @else
                                    <div class="rounded d-flex align-items-center justify-content-center bg-light text-muted shadow-sm" style="width: 45px; height: 58px;">
                                        <i class="fas fa-book-open"></i>
                                    </div>
                                @endif
                                <div>
                                    <span class="text-dark fw-bold d-block small">{{ Str::limit($book->title, 25) }}</span>
                                    <small class="text-muted small">{{ $book->author }}</small>
                                </div>
                            </div>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1">
                                <i class="fas fa-eye me-1"></i> {{ $book->view_count }}
                            </span>
                        </div>
                        @empty
                        <div class="text-center text-muted py-4">
                            {{ __('messages.no_view_data') }}
                        </div>
                        @endforelse
                    </div>
                </div>
                <div class="card-footer bg-white text-center border-0 py-3">
                    <a href="{{ route('catalog.index') }}" class="btn btn-sm btn-outline-primary px-3 rounded-pill">{{ __('messages.browse_books') }}</a>
                </div>
            </div>

            <!-- Recent System Feedbacks Section -->
            <div class="custom-card h-auto">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 text-dark fw-bold">
                        <i class="fas fa-magic me-2 text-primary"></i> أحدث تقييمات المنصة
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recentFeedbacks as $feedback)
                        <div class="list-group-item d-flex flex-column gap-1 py-3 px-4 border-0 top-book-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-dark d-block">
                                    {{ $feedback->user->name ?? 'مستخدم مجهول' }}
                                </span>
                                <span class="text-warning small d-flex gap-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa{{ $i <= $feedback->rating ? 's' : 'r' }} fa-star"></i>
                                    @endfor
                                </span>
                            </div>
                            @if($feedback->feedback)
                                <p class="mb-0 text-muted small bg-light bg-opacity-50 p-2 rounded border-0 mt-1">
                                    {{ Str::limit($feedback->feedback, 100) }}
                                </p>
                            @else
                                <small class="text-muted fst-italic">بدون نص مراجعة</small>
                            @endif
                            <small class="text-secondary opacity-75 mt-1" style="font-size: 0.75rem;">
                                {{ $feedback->created_at->diffForHumans() }}
                            </small>
                        </div>
                        @empty
                        <div class="list-group-item text-center text-muted py-4 border-0">
                            لا توجد تقييمات للمنصة بعد
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="chartDetailsModal" tabindex="-1" aria-labelledby="chartDetailsTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="chartDetailsTitle">تفاصيل التحليل</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body pt-0">
                <div class="chart-detail-list" id="chartDetailsList"></div>
            </div>
        </div>
    </div>
</div>

@php
    $dashboardData = [
    'booksPerCategory' => $booksPerCategory,
    'previewsLast7Days' => $previewsLast7Days,
    'usersByRole' => $usersByRole,
    'booksGrowth' => $booksGrowth,
    'usersByEducation' => $usersByEducation,
    'usersByAge' => $usersByAge,
    'translations' => [
        'previewsGenerated' => __('messages.previews_generated'),
        'newBooks' => __('messages.new_books_stat'),
        'users' => __('messages.users'),
        'booksPerCategory' => __('messages.books_per_category'),
        'previewUsage' => __('messages.preview_usage'),
        'usersDistribution' => __('messages.users_distribution'),
        'bookGrowth' => __('messages.book_growth'),
        'educationStats' => __('messages.users_education_stats'),
        'ageStats' => __('messages.users_age_stats'),
        'roles' => ['Student' => 'طالب', 'Admin' => 'مدير', 'Library Admin' => 'مدير المكتبة', 'Super Admin' => 'مدير النظام', 'User' => 'مستخدم'],
        'education' => ['Diploma' => 'دبلوم', 'Bachelor' => 'بكالوريوس', 'Higher Diploma' => 'دبلوم عالي', 'Master' => 'ماجستير', 'PhD' => 'دكتوراه']
    ]
    ];
@endphp
<script type="application/json" id="dashboard-data">@json($dashboardData)</script>
<script src="{{ asset('vendor/chartjs/chart.umd.js') }}"></script>
<script src="{{ asset('js/dashboard.js') }}"></script>
@endsection
