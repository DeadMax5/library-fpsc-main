@extends('layouts.app')

@section('title', __('messages.dashboard_title'))

@section('content')
    <div class="col-lg-12 col-md-12">
        <div class="p-4">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">{{ __('messages.dashboard_title') }}</h1>
                    <p class="text-muted mb-0">{{ __('messages.main_dashboard') }}</p>
                </div>
                <div class="text-end text-muted small">
                    <i class="fas fa-calendar-alt me-1"></i> {{ now()->locale(app()->getLocale())->isoFormat('dddd، D MMMM YYYY') }}
                </div>
            </div>

            <!-- Stats Row -->
            <div class="row g-4 mb-5">
                <div class="col-xl-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid var(--primary-color);">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">{{ __('messages.total_books') }}</h6>
                                    <h2 class="fw-bold mb-0 text-primary">{{ number_format($stats['total_books']) }}</h2>
                                </div>
                                <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                                    <i class="fas fa-book fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid var(--success-color);">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">{{ __('messages.available_categories') }}</h6>
                                    <h2 class="fw-bold mb-0 text-success">{{ number_format($stats['categories']) }}</h2>
                                </div>
                                <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                                    <i class="fas fa-tags fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-12">
                    <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid var(--warning-color);">
                        <div class="card-body p-4">
                            <h6 class="text-muted mb-3">{{ __('messages.quick_actions') }}</h6>
                            <div class="d-grid gap-2 d-md-flex">
                                <a href="{{ route('catalog.index') }}" class="btn btn-primary flex-grow-1">
                                    <i class="fas fa-search me-2"></i> {{ __('messages.browse_library') }}
                                </a>
                                @if(Auth::user()->hasRole('Super Admin') || Auth::user()->hasRole('Library Admin'))
                                <a href="{{ route('admin.books.create') }}" class="btn btn-outline-success flex-grow-1">
                                    <i class="fas fa-upload me-2"></i> {{ __('messages.upload_book') }}
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Newest Books -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-star text-warning me-2"></i> {{ __('messages.newest_books') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse($stats['new_books'] as $book)
                        <div class="col-6 col-md-3 col-lg-2 mb-3 text-center">
                            <a href="{{ route('book.show', $book) }}" class="text-decoration-none">
                                @if($book->cover_storage_path)
                                    @if(config('filesystems.disks.s3.bucket'))
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($book->cover_storage_path, now()->addMinutes(60)) }}" class="img-fluid rounded shadow-sm mb-2" style="height: 150px; object-fit: cover;">
                                    @else
                                        <img src="{{ asset('storage/' . $book->cover_storage_path) }}" class="img-fluid rounded shadow-sm mb-2" style="height: 150px; object-fit: cover;">
                                    @endif
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center mx-auto mb-2" style="height: 150px; width: 100px;">
                                        <i class="fas fa-book fa-2x text-muted"></i>
                                    </div>
                                @endif
                                <h6 class="text-dark small fw-bold mb-1 text-truncate">{{ $book->title }}</h6>
                                <small class="text-muted">{{ $book->category->name ?? '' }}</small>
                            </a>
                        </div>
                        @empty
                        <div class="col-12 text-center text-muted py-5">
                            {{ __('messages.no_new_books') }}
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
