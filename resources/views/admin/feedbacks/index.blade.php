@extends('layouts.app')

@section('content')
<style>
    .feedbacks-page {
        --feedback-primary: #0f172a;
        --feedback-secondary: #1e293b;
        --feedback-accent: #d4a64a;
        --feedback-border: #e2e8f0;
        --feedback-muted: #64748b;
    }

    .feedbacks-page .feedbacks-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px solid var(--feedback-border);
    }

    .feedbacks-page .feedbacks-title {
        display: flex;
        align-items: center;
        gap: .75rem;
        color: var(--feedback-primary);
        font-size: 1.45rem;
        font-weight: 800;
        margin-bottom: .35rem;
    }

    .feedbacks-page .feedbacks-title-icon {
        width: 42px;
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: #fff;
        background: linear-gradient(135deg, var(--feedback-primary), var(--feedback-secondary));
        box-shadow: 0 8px 18px rgba(15, 23, 42, .15);
    }

    .feedbacks-page .feedbacks-subtitle {
        color: var(--feedback-muted);
        margin: 0;
        font-size: .9rem;
    }

    .feedbacks-page .print-button {
        border: 0;
        border-radius: 10px;
        background: var(--feedback-primary);
        color: #fff;
        font-weight: 700;
        padding: .7rem 1rem;
        transition: background .2s ease, transform .2s ease;
    }

    .feedbacks-page .print-button:hover {
        background: var(--feedback-secondary);
        color: #fff;
        transform: translateY(-1px);
    }

    .feedbacks-page .feedbacks-tabs {
        border: 1px solid var(--feedback-border);
        border-radius: 14px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 8px 22px rgba(15, 23, 42, .06);
    }

    .feedbacks-page .feedbacks-tabs .nav-link {
        position: relative;
        color: var(--feedback-muted) !important;
        border: 0 !important;
        background: #fff !important;
        padding: 1rem;
        font-size: .92rem;
        transition: color .2s ease, background .2s ease;
    }

    .feedbacks-page .feedbacks-tabs .nav-link:hover {
        color: var(--feedback-primary) !important;
        background: #f8fafc !important;
    }

    .feedbacks-page .feedbacks-tabs .nav-link.active {
        color: var(--feedback-primary) !important;
        background: #f8fafc !important;
    }

    .feedbacks-page .feedbacks-tabs .nav-link.active::after {
        content: '';
        position: absolute;
        right: 20%;
        bottom: 0;
        left: 20%;
        height: 3px;
        border-radius: 3px 3px 0 0;
        background: var(--feedback-accent);
    }

    .feedbacks-page .feedbacks-card {
        overflow: hidden;
        border: 1px solid var(--feedback-border) !important;
        border-radius: 14px !important;
        box-shadow: 0 10px 25px rgba(15, 23, 42, .06) !important;
    }

    .feedbacks-page .feedbacks-card-header {
        display: flex;
        align-items: center;
        gap: .7rem;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--feedback-border) !important;
        background: #fff;
        color: var(--feedback-primary);
    }

    .feedbacks-page .feedbacks-card-header i {
        color: var(--feedback-accent) !important;
    }

    .feedbacks-page .feedbacks-table thead th {
        padding: .9rem 1.25rem;
        border-bottom: 1px solid var(--feedback-border);
        background: #f8fafc;
        color: var(--feedback-muted);
        font-size: .78rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .feedbacks-page .feedbacks-table tbody td {
        padding: 1rem 1.25rem;
        color: #334155;
        border-color: #f1f5f9;
        vertical-align: middle;
    }

    .feedbacks-page .feedbacks-table tbody tr {
        transition: background .2s ease;
    }

    .feedbacks-page .feedbacks-table tbody tr:hover {
        background: #fbfdff;
    }

    .feedbacks-page .feedback-user {
        color: var(--feedback-primary);
        font-weight: 800;
    }

    .feedbacks-page .feedback-book {
        color: #2563eb !important;
        font-weight: 800;
    }

    .feedbacks-page .feedback-stars {
        display: inline-flex;
        gap: .2rem;
        color: var(--feedback-accent);
        direction: ltr;
    }

    .feedbacks-page .feedback-date {
        color: var(--feedback-muted) !important;
        font-size: .82rem;
        white-space: nowrap;
    }

    .feedbacks-page .feedback-empty {
        padding: 3rem 1rem !important;
        color: var(--feedback-muted);
    }

    .feedbacks-page .feedbacks-card-footer {
        padding: .9rem 1.25rem;
        border-top: 1px solid var(--feedback-border) !important;
        background: #fff;
    }

    .print-only {
        display: none;
    }
    @media print {
        body, html, .container-fluid, .main-content, .col-lg-10 {
            background: #ffffff !important;
            color: #000000 !important;
            width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 100% !important;
            padding: 0 !important;
            margin: 0 !important;
            display: block !important;
        }
        .sidebar-wrapper, .sidebar-backdrop, .navbar, .navbar-gov, #sidebarCollapse, .d-print-none, .nav-tabs, .pagination, button, footer {
            display: none !important;
        }
        .tab-content > .tab-pane {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
        }
        .print-only {
            display: block !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
            margin-bottom: 2rem !important;
            background: #ffffff !important;
        }
        .table {
            width: 100% !important;
            border-collapse: collapse !important;
        }
        .table th, .table td {
            border: 1px solid #000000 !important;
            padding: 8px !important;
            color: #000000 !important;
            background: #ffffff !important;
        }
    }

    @media (max-width: 767.98px) {
        .feedbacks-page .feedbacks-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .feedbacks-page .print-button {
            width: 100%;
            justify-content: center;
        }

        .feedbacks-page .feedbacks-table {
            min-width: 720px;
        }
    }
</style>

<div class="container-fluid py-4 feedbacks-page">
    
    <!-- Printable Header (Only visible on printing) -->
    <div class="print-only mb-5 text-center">
        <h2 class="fw-bold mb-2">مجلس الخدمة العامة الاتحادي</h2>
        <h4 class="text-muted">المكتبة الالكترونية العامة - تقرير التقييمات والمقترحات</h4>
        <hr style="border-top: 2px solid #000;">
    </div>

    <!-- Screen-only Header -->
    <div class="feedbacks-header d-print-none">
        <div>
            <h3 class="feedbacks-title"><span class="feedbacks-title-icon"><i class="fas fa-comments"></i></span>التقييمات والاقتراحات</h3>
            <p class="feedbacks-subtitle">مراجعة آراء المستفيدين حول المنصة والكتب والمحتوى.</p>
        </div>
        <button onclick="window.print()" class="print-button d-flex align-items-center gap-2">
            <i class="fas fa-print"></i> طباعة التقرير
        </button>
    </div>

    <!-- Navigation Tabs -->
    <div class="feedbacks-tabs d-print-none mb-4">
        <div class="card-body p-0">
            <ul class="nav nav-tabs nav-justified border-bottom-0" id="ratingsTab" role="tablist" style="border-top-left-radius: 1rem; border-top-right-radius: 1rem; overflow: hidden; background: #f8fafc;">
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 fw-bold fs-6 text-dark d-flex align-items-center justify-content-center gap-2 {{ !request()->has('book_page') ? 'active bg-white border-bottom-0' : 'border-0 bg-transparent' }}" 
                            id="system-tab" data-bs-toggle="tab" data-bs-target="#system" type="button" role="tab" aria-controls="system" aria-selected="true">
                        <i class="fas fa-desktop text-primary"></i> تقييمات المكتبة والمنصة
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 fw-bold fs-6 text-dark d-flex align-items-center justify-content-center gap-2 {{ request()->has('book_page') ? 'active bg-white border-bottom-0' : 'border-0 bg-transparent' }}" 
                            id="books-tab" data-bs-toggle="tab" data-bs-target="#books" type="button" role="tab" aria-controls="books" aria-selected="false">
                        <i class="fas fa-book text-success"></i> تقييمات الكتب والمحتوى
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <!-- Tab Contents -->
    <div class="tab-content" id="ratingsTabContent">
        
        <!-- Tab 1: System Feedbacks -->
        <div class="tab-pane fade {{ !request()->has('book_page') ? 'show active' : '' }}" id="system" role="tabpanel" aria-labelledby="system-tab">
            <div class="card feedbacks-card mb-4">
                <div class="feedbacks-card-header d-print-none">
                    <i class="fas fa-desktop"></i><h5 class="mb-0 fw-bold">تقييمات المنصة والمقترحات</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 feedbacks-table">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 20%;" class="py-3">اسم المستخدم</th>
                                    <th style="width: 15%;" class="py-3">التقييم</th>
                                    <th style="width: 45%;" class="py-3">الرأي والاقتراح</th>
                                    <th style="width: 20%;" class="py-3">تاريخ التقييم</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($systemFeedbacks as $fb)
                                <tr>
                                    <td class="feedback-user">{{ $fb->user->display_name ?? 'مستخدم مجهول' }}</td>
                                    <td>
                                        <span class="feedback-stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fa{{ $i <= $fb->rating ? 's' : 'r' }} fa-star"></i>
                                            @endfor
                                        </span>
                                    </td>
                                    <td>
                                        @if($fb->feedback)
                                            <span class="text-secondary">{{ $fb->feedback }}</span>
                                        @else
                                            <span class="text-muted fst-italic">بدون نص مراجعة</span>
                                        @endif
                                    </td>
                                    <td class="feedback-date">{{ $fb->created_at->format('Y/m/d H:i') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center feedback-empty">لا توجد تقييمات للمنصة بعد</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($systemFeedbacks->hasPages())
                <div class="feedbacks-card-footer d-print-none">
                    {{ $systemFeedbacks->appends(request()->except('sys_page'))->links() }}
                </div>
                @endif
            </div>
        </div>

        <!-- Tab 2: Book Ratings -->
        <div class="tab-pane fade {{ request()->has('book_page') ? 'show active' : '' }}" id="books" role="tabpanel" aria-labelledby="books-tab">
            <div class="card feedbacks-card mb-4">
                <div class="feedbacks-card-header d-print-none">
                    <i class="fas fa-book"></i><h5 class="mb-0 fw-bold">تقييمات الكتب والمحتوى</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 feedbacks-table">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 20%;" class="py-3">اسم المستخدم</th>
                                    <th style="width: 25%;" class="py-3">الكتاب</th>
                                    <th style="width: 15%;" class="py-3">التقييم</th>
                                    <th style="width: 25%;" class="py-3">المراجعة</th>
                                    <th style="width: 15%;" class="py-3">التاريخ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookRatings as $rating)
                                <tr>
                                    <td class="feedback-user">{{ $rating->user->display_name ?? 'مستخدم مجهول' }}</td>
                                    <td class="feedback-book">{{ $rating->book->title ?? 'كتاب محذوف' }}</td>
                                    <td>
                                        <span class="feedback-stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fa{{ $i <= $rating->rating ? 's' : 'r' }} fa-star"></i>
                                            @endfor
                                        </span>
                                    </td>
                                    <td>
                                        @if($rating->review)
                                            <span class="text-secondary">{{ $rating->review }}</span>
                                        @else
                                            <span class="text-muted fst-italic">بدون مراجعة مكتوبة</span>
                                        @endif
                                    </td>
                                    <td class="feedback-date">{{ $rating->created_at->format('Y/m/d H:i') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center feedback-empty">لا توجد تقييمات للكتب بعد</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($bookRatings->hasPages())
                <div class="feedbacks-card-footer d-print-none">
                    {{ $bookRatings->appends(request()->except('book_page'))->links() }}
                </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
