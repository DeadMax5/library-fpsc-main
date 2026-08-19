@extends('layouts.app')

@push('styles')
<link href="{{ asset('css/admin-books.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid books-page">
        <div class="books-hero d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div><div class="small opacity-75 mb-2">لوحة الإدارة / المحتوى</div><h2 class="mb-1 fw-bold"><i class="fas fa-book-open me-2"></i>{{ __('messages.library_management') }}</h2><p class="mb-0 opacity-75">إدارة المحتوى ومتابعة دورة نشر الكتب من مكان واحد.</p></div>
            <a href="{{ route('admin.books.create') }}" class="btn btn-light px-4">
                <i class="fas fa-plus me-1"></i> {{ __('messages.add_new_book') }}
            </a>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-3"><div class="stat-card d-flex align-items-center gap-3"><div class="stat-icon bg-primary-subtle text-primary"><i class="fas fa-layer-group"></i></div><div><div class="text-muted small">إجمالي الكتب</div><strong class="fs-4">{{ number_format($bookStats['total']) }}</strong></div></div></div>
            <div class="col-6 col-xl-3"><div class="stat-card d-flex align-items-center gap-3"><div class="stat-icon bg-success-subtle text-success"><i class="fas fa-circle-check"></i></div><div><div class="text-muted small">منشورة</div><strong class="fs-4">{{ number_format($bookStats['published']) }}</strong></div></div></div>
            <div class="col-6 col-xl-3"><div class="stat-card d-flex align-items-center gap-3"><div class="stat-icon bg-warning-subtle text-warning"><i class="fas fa-hourglass-half"></i></div><div><div class="text-muted small">قيد المراجعة</div><strong class="fs-4">{{ number_format($bookStats['in_review']) }}</strong></div></div></div>
            <div class="col-6 col-xl-3"><div class="stat-card d-flex align-items-center gap-3"><div class="stat-icon bg-secondary-subtle text-secondary"><i class="fas fa-file-pen"></i></div><div><div class="text-muted small">مسودات</div><strong class="fs-4">{{ number_format($bookStats['drafts']) }}</strong></div></div></div>
        </div>

        <!-- Search & Filter Card -->
        <div class="card shadow-sm border-0 mb-4 filter-panel">
            <div class="card-body bg-light">
                <form action="{{ route('admin.books.index') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-muted">{{ __('messages.search') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i
                                        class="fas fa-search text-muted"></i></span>
                                <input type="text" name="search" class="form-control border-start-0"
                                    placeholder="{{ __('messages.search_placeholder') }}" value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-muted">{{ __('messages.categories') }}</label>
                            <select name="category_id" class="form-select">
                                <option value="">{{ __('messages.all') }}</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small text-muted">{{ __('messages.language') }}</label>
                            <select name="language" class="form-select">
                                <option value="">{{ __('messages.all') }}</option>
                                <option value="ar" {{ request('language') == 'ar' ? 'selected' : '' }}>{{ __('messages.arabic') }}</option>
                                <option value="en" {{ request('language') == 'en' ? 'selected' : '' }}>{{ __('messages.english') }}</option>
                                <option value="ku" {{ request('language') == 'ku' ? 'selected' : '' }}>{{ __('messages.kurdish') }}</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small text-muted">{{ __('messages.status') }}</label>
                            <select name="publish_status" class="form-select">
                                <option value="">{{ __('messages.all') }}</option>
                                <option value="DRAFT" {{ request('publish_status') == 'DRAFT' ? 'selected' : '' }}>{{ __('messages.status_draft') }}</option>
                                <option value="IN_REVIEW" {{ request('publish_status') == 'IN_REVIEW' ? 'selected' : '' }}>{{ __('messages.status_in_review') }}</option>
                                <option value="PUBLISHED" {{ request('publish_status') == 'PUBLISHED' ? 'selected' : '' }}>{{ __('messages.status_published') }}</option>
                                <option value="REJECTED" {{ request('publish_status') == 'REJECTED' ? 'selected' : '' }}>{{ __('messages.status_rejected') }}</option>
                                <option value="ARCHIVED" {{ request('publish_status') == 'ARCHIVED' ? 'selected' : '' }}>{{ __('messages.status_archived') }}</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small text-muted">سنة النشر</label>
                            <select name="year" class="form-select">
                                <option value="">{{ __('messages.all') }}</option>
                                @foreach($years as $yr)
                                    <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if($materialTypes->isNotEmpty())
                        <div class="col-md-2">
                            <label class="form-label fw-bold small text-muted">نوع المادة</label>
                            <select name="material_type" class="form-select">
                                <option value="">{{ __('messages.all') }}</option>
                                @foreach($materialTypes as $mt)
                                    <option value="{{ $mt }}" {{ request('material_type') == $mt ? 'selected' : '' }}>{{ $mt }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="d-grid gap-2 w-100">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-filter me-1"></i>{{ __('messages.filter') }}</button>
                                @if(request()->anyFilled(['search', 'category_id', 'language', 'publish_status', 'year', 'material_type']))
                                    <a href="{{ route('admin.books.index') }}" class="btn btn-sm btn-link text-decoration-none text-danger">
                                        <i class="fas fa-times me-1"></i> {{ __('messages.clear') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>



        <div class="books-table-wrap">
        <table class="table books-table">
            <thead>
                <tr>
                    <th>{{ __('messages.cover') }}</th>
                    <th>{{ __('messages.title') }}</th>
                    <th>{{ __('messages.author') }}</th>
                    <th>{{ __('messages.category') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.upload_date') }}</th>
                    <th>{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                    <tr>
                        <td style="width: 76px;">
                            @if($book->cover_storage_path)
                                <img src="{{ $book->cover_url_handled }}" class="book-cover-admin" alt="{{ $book->title }}">
                            @else
                                <div class="book-cover-admin d-grid place-items-center text-muted"><i class="fas fa-book"></i></div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold">{{ $book->title }}</div>
                            <small class="text-muted">{{ $book->isbn }}</small>
                        </td>
                        <td>{{ $book->author }}</td>
                        <td>
                            @if($book->categories && $book->categories->isNotEmpty())
                                @foreach($book->categories as $category)
                                    <span class="badge bg-secondary me-1 mb-1">{{ $category->name }}</span>
                                @endforeach
                            @elseif($book->category)
                                <span class="badge bg-secondary">{{ $book->category->name }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge status-pill @if($book->publish_status == 'PUBLISHED') bg-success-subtle text-success @elseif($book->publish_status == 'IN_REVIEW') bg-warning-subtle text-warning-emphasis @else bg-secondary-subtle text-secondary @endif">
                                {{ $book->publish_status }}
                            </span>
                        </td>
                        <td>{{ $book->created_at ? $book->created_at->format('Y-m-d') : '-' }}</td>
                        <td>
                            <!-- CRUD Actions -->
                            <div class="action-stack">
                                <div class="action-primary">
                                    <a href="{{ route('admin.books.show', $book) }}" class="btn btn-sm action-view" title="عرض الكتاب"><i class="fas fa-eye me-1"></i>عرض</a>
                                    <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm action-edit" title="تعديل الكتاب"><i class="fas fa-edit me-1"></i>تعديل</a>
                                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm action-delete" title="حذف الكتاب"><i class="fas fa-trash me-1"></i>حذف</button>
                                    </form>
                                </div>
                                <div class="action-workflow">
                            @if($book->publish_status == 'DRAFT')
                                <form action="{{ route('admin.books.submit', $book) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm action-submit" title="{{ __('messages.submit') }}"><i class="fas fa-paper-plane"></i>{{ __('messages.submit') }}</button>
                                </form>
                            @elseif($book->publish_status == 'IN_REVIEW')
                                <form action="{{ route('admin.books.publish', $book) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm action-publish" title="{{ __('messages.publish') }}"><i class="fas fa-check"></i>{{ __('messages.publish') }}</button>
                                </form>
                                <form action="{{ route('admin.books.unpublish', $book) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm action-cancel" title="{{ __('messages.cancel_review') }}"><i class="fas fa-times"></i>{{ __('messages.cancel_review') }}</button>
                                </form>
                            @elseif($book->publish_status == 'PUBLISHED')
                                <form action="{{ route('admin.books.unpublish', $book) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm action-unpublish" title="{{ __('messages.unpublish') }}"><i class="fas fa-undo"></i>{{ __('messages.unpublish') }}</button>
                                </form>
                            @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        {{ $books->links() }}
    </div>
@endsection