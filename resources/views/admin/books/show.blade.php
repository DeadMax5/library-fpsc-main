@extends('layouts.app')

@push('styles')
<style>
.book-show-hero { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); color: #fff; padding: 2rem; border-radius: 1rem; margin-bottom: 1.5rem; }
.info-card { border: 0; border-radius: .75rem; box-shadow: 0 2px 12px rgba(0,0,0,.07); }
.info-label { font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; color: #6c757d; margin-bottom: .2rem; }
.info-value { font-size: .95rem; color: #212529; }
.status-badge { font-size: .8rem; padding: .4em .85em; border-radius: 2rem; font-weight: 600; }
.pdf-viewer-frame { width: 100%; height: 82vh; border: 0; border-radius: .5rem; background: #525659; }
.workflow-step { position: relative; padding-right: 2rem; }
.workflow-step::before { content: ''; position: absolute; right: .45rem; top: 1.8rem; bottom: -.5rem; width: 2px; background: #dee2e6; }
.workflow-step:last-child::before { display: none; }
.workflow-dot { width: 1rem; height: 1rem; border-radius: 50%; border: 2px solid #dee2e6; background: #fff; position: absolute; right: 0; top: .35rem; }
.workflow-dot.done { background: #198754; border-color: #198754; }
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- Hero --}}
    <div class="book-show-hero d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <div class="small opacity-75 mb-2"><i class="fas fa-layer-group me-1"></i>لوحة الإدارة / الكتب / عرض</div>
            <h2 class="mb-1 fw-bold"><i class="fas fa-book-open me-2"></i>{{ $book->title }}</h2>
            @if($book->author)
                <div class="opacity-75 mb-2">{{ $book->author }}</div>
            @endif
            <span class="badge status-badge
                @if($book->publish_status == 'PUBLISHED') bg-success
                @elseif($book->publish_status == 'IN_REVIEW') bg-warning text-dark
                @elseif($book->publish_status == 'DRAFT') bg-secondary
                @else bg-danger @endif">
                {{ __('messages.status_' . strtolower($book->publish_status)) ?? $book->publish_status }}
            </span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-warning btn-sm px-3">
                <i class="fas fa-edit me-1"></i>تعديل
            </a>
            <a href="{{ route('admin.books.index') }}" class="btn btn-light btn-sm px-3">
                <i class="fas fa-arrow-right me-1"></i>العودة للقائمة
            </a>
        </div>
    </div>

    <div class="row g-4">

        {{-- عمود المعلومات --}}
        <div class="col-xl-4">

            {{-- غلاف + معلومات أساسية --}}
            <div class="card info-card mb-4">
                <div class="card-body p-4">
                    @if($book->cover_storage_path)
                        <img src="{{ $book->cover_url_handled }}" alt="{{ $book->title }}"
                             class="img-fluid rounded mb-3 d-block mx-auto shadow-sm" style="max-height: 220px; object-fit: contain;">
                    @else
                        <div class="text-center p-4 bg-light rounded mb-3 text-muted">
                            <i class="fas fa-book fa-4x"></i>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-6">
                            <div class="info-label">الفئات</div>
                            <div class="info-value">
                                @forelse($book->categories as $cat)
                                    <span class="badge bg-primary-subtle text-primary me-1">{{ $cat->name }}</span>
                                @empty
                                    <span class="text-muted">—</span>
                                @endforelse
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-label">اللغة</div>
                            <div class="info-value">
                                @if($book->language == 'ar') العربية
                                @elseif($book->language == 'en') الإنجليزية
                                @elseif($book->language == 'ku') الكردية
                                @else {{ $book->language }}
                                @endif
                            </div>
                        </div>
                        @if($book->publish_year)
                        <div class="col-6">
                            <div class="info-label">سنة النشر</div>
                            <div class="info-value">{{ $book->publish_year }}</div>
                        </div>
                        @endif
                        @if($book->isbn)
                        <div class="col-6">
                            <div class="info-label">ISBN</div>
                            <div class="info-value">{{ $book->isbn }}</div>
                        </div>
                        @endif
                        @if($book->deposit_number)
                        <div class="col-6">
                            <div class="info-label">رقم الإيداع</div>
                            <div class="info-value">{{ $book->deposit_number }}</div>
                        </div>
                        @endif
                        @if($book->material_type)
                        <div class="col-6">
                            <div class="info-label">نوع المادة</div>
                            <div class="info-value">{{ $book->material_type }}</div>
                        </div>
                        @endif
                        <div class="col-6">
                            <div class="info-label">عدد الصفحات</div>
                            <div class="info-value">{{ $book->total_pages ?? '—' }}</div>
                        </div>
                        <div class="col-6">
                            <div class="info-label">حجم الملف</div>
                            <div class="info-value">
                                @if($book->file_size_bytes)
                                    {{ number_format($book->file_size_bytes / 1048576, 1) }} MB
                                @else —
                                @endif
                            </div>
                        </div>
                        @if($book->creator)
                        <div class="col-12">
                            <div class="info-label">رُفع بواسطة</div>
                            <div class="info-value">{{ $book->creator->display_name }}</div>
                        </div>
                        @endif
                        <div class="col-12">
                            <div class="info-label">تاريخ الإضافة</div>
                            <div class="info-value">{{ $book->created_at?->format('Y-m-d H:i') }}</div>
                        </div>
                        @if($book->description)
                        <div class="col-12">
                            <div class="info-label">الوصف</div>
                            <div class="info-value text-muted small">{{ $book->description }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Workflow --}}
            @if($book->workflowTransitions->isNotEmpty())
            <div class="card info-card mb-4">
                <div class="card-header bg-transparent fw-bold border-0 pb-0">
                    <i class="fas fa-timeline me-2 text-primary"></i>سجل سير العمل
                </div>
                <div class="card-body">
                    @foreach($book->workflowTransitions as $tr)
                    <div class="workflow-step mb-3">
                        <div class="workflow-dot done"></div>
                        <div class="small fw-bold">{{ $tr->action ?? $tr->to_status }}</div>
                        <div class="small text-muted">{{ $tr->actor_name ?? '—' }} &bull; {{ $tr->created_at?->format('Y-m-d H:i') }}</div>
                        @if($tr->comment)
                            <div class="small text-secondary mt-1">{{ $tr->comment }}</div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- إجراءات Workflow --}}
            <div class="card info-card">
                <div class="card-header bg-transparent fw-bold border-0 pb-0">
                    <i class="fas fa-cogs me-2 text-secondary"></i>إجراءات النشر
                </div>
                <div class="card-body d-flex flex-column gap-2">
                    @if($book->publish_status == 'DRAFT')
                        <form action="{{ route('admin.books.submit', $book) }}" method="POST">
                            @csrf
                            <button class="btn btn-primary w-100"><i class="fas fa-paper-plane me-1"></i>إرسال للمراجعة</button>
                        </form>
                    @elseif($book->publish_status == 'IN_REVIEW')
                        <form action="{{ route('admin.books.publish', $book) }}" method="POST">
                            @csrf
                            <button class="btn btn-success w-100"><i class="fas fa-check me-1"></i>نشر الكتاب</button>
                        </form>
                        <form action="{{ route('admin.books.unpublish', $book) }}" method="POST">
                            @csrf
                            <button class="btn btn-outline-secondary w-100"><i class="fas fa-times me-1"></i>إلغاء المراجعة</button>
                        </form>
                    @elseif($book->publish_status == 'PUBLISHED')
                        <form action="{{ route('admin.books.unpublish', $book) }}" method="POST">
                            @csrf
                            <button class="btn btn-outline-warning w-100"><i class="fas fa-undo me-1"></i>إلغاء النشر</button>
                        </form>
                    @endif
                    <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-edit me-1"></i>تعديل البيانات
                    </a>
                </div>
            </div>

        </div>

        {{-- عمود عارض PDF --}}
        <div class="col-xl-8">
            <div class="card info-card h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="fas fa-file-pdf me-2 text-danger"></i>عرض ملف الكتاب (كامل)</span>
                    <a href="{{ route('admin.books.view_file', $book) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                        <i class="fas fa-external-link-alt me-1"></i>فتح في نافذة جديدة
                    </a>
                </div>
                <div class="card-body p-2">
                    @if($book->pdf_storage_path)
                        <iframe
                            src="{{ route('admin.books.view_file', $book) }}"
                            class="pdf-viewer-frame"
                            title="عرض {{ $book->title }}">
                        </iframe>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-file-slash fa-4x mb-3"></i>
                            <p>لا يوجد ملف PDF مرتبط بهذا الكتاب.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
