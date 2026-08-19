@extends('layouts.app')

@push('styles')
<link href="{{ asset('css/public-catalog-3d.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid public-catalog">
    {{-- <section class="catalog-hero mb-5">
        <div class="catalog-hero-copy">
            <span class="catalog-eyebrow"><i class="fas fa-sparkles me-2"></i>المكتبة العامة الرقمية</span>
            <h1>اكتشف معرفة<br><span>تستحق القراءة</span></h1>
            <p>تصفح مجموعة الكتب المنشورة، وابحث عن المصدر المناسب لك من مساحة مصممة للقراءة والاستكشاف.</p>
            <div class="catalog-hero-stats">
                <div><strong>{{ number_format($books->total()) }}</strong><span>كتاب متاح</span></div>
                <div><strong>{{ number_format($categories->count()) }}</strong><span>تصنيف</span></div>
            </div>
        </div>
        @if(isset($recentBooks) && $recentBooks->count() > 0)
        <div class="hero-book-stage" aria-hidden="true">
            @foreach($recentBooks->take(3) as $heroBook)
                <div class="hero-book hero-book-{{ $loop->iteration }}">
                    @if($heroBook->cover_storage_path)
                        @if(config('filesystems.disks.s3.bucket'))
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($heroBook->cover_storage_path, now()->addMinutes(120)) }}" alt="">
                        @else
                            <img src="{{ asset('storage/' . $heroBook->cover_storage_path) }}" alt="">
                        @endif
                    @else
                        <span><i class="fas fa-book-open"></i></span>
                    @endif
                </div>
            @endforeach
            <div class="hero-orbit orbit-one"></div>
            <div class="hero-orbit orbit-two"></div>
        </div>
        @endif
    </section> --}}

    <!-- Recently Added Section -->
    @if(isset($recentBooks) && $recentBooks->count() > 0)
    <div class="catalog-section-block mb-5">
        <div class="catalog-section-heading"><div><span class="catalog-eyebrow">وصل حديثًا</span><h4 class="mb-0 fw-bold">{{ __('messages.recently_added') }}</h4></div><i class="fas fa-arrow-left"></i></div>
        <div class="catalog-recent-viewport">
        <div class="row flex-nowrap pb-3 catalog-recent-track">
            @foreach($recentBooks as $book)
            <div class="col-10 col-md-3">
                <div class="card h-100 shadow-sm border-0 catalog-mini-card">
                    <div class="position-relative">
                         @if($book->cover_storage_path)
                            @if(config('filesystems.disks.s3.bucket'))
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($book->cover_storage_path, now()->addMinutes(120)) }}" class="card-img-top catalog-cover" alt="{{ $book->title }}">
                            @else
                                <img src="{{ asset('storage/' . $book->cover_storage_path) }}" class="card-img-top catalog-cover" alt="{{ $book->title }}">
                            @endif
                        @else
                            <div class="card-img-top catalog-cover bg-light text-muted d-flex align-items-center justify-content-center">
                                <i class="fas fa-book-open fa-3x"></i>
                            </div>
                        @endif
                         @auth
                        <button class="btn btn-sm btn-light position-absolute top-0 end-0 m-2 rounded-circle shadow-sm favorite-btn" 
                                data-id="{{ $book->hashId() }}"
                                onclick="toggleFavorite(event, this, '{{ $book->hashId() }}')">
                            <i class="{{ in_array($book->id, $favoritedBookIds) ? 'fas text-danger' : 'far text-secondary' }} fa-heart"></i>
                        </button>
                        @endauth
                    </div>
                    <div class="card-body p-3" style="height: 200px">
                        <h6 class="card-title fw-bold text-truncate">{{ $book->title }}</h6>
                        <small class="text-muted d-block text-truncate">{{ $book->author }}</small>
                         <a href="{{ route('book.show', $book) }}" class="stretched-link"></a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        </div>
    </div>
    @endif

    <div class="catalog-toolbar d-flex justify-content-between align-items-center mb-4">
        <div><span class="catalog-eyebrow">المجموعة الكاملة</span><h2 class="mb-0">{{ __('messages.book_catalog') }}</h2></div>
        
        <!-- Sorting -->
        <form action="{{ route('catalog.index') }}" method="GET" class="d-inline-flex" id="sortForm">
            <!-- Persist Filters -->
            @foreach(request()->except(['sort', 'page']) as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            
            <select name="sort" class="form-select form-select-sm" onchange="document.getElementById('sortForm').submit()">
                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>{{ __('messages.sort_latest') }}</option>
                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>{{ __('messages.sort_oldest') }}</option>
                <option value="az" {{ request('sort') == 'az' ? 'selected' : '' }}>{{ __('messages.sort_az') }}</option>
                <option value="za" {{ request('sort') == 'za' ? 'selected' : '' }}>{{ __('messages.sort_za') }}</option>
            </select>
        </form>
    </div>
    
    <div class="row">
        <!-- Sidebar Filter -->
        <div class="col-md-3 catalog-filters-column">
             <form action="{{ route('catalog.index') }}" method="GET" id="filterForm">
                @if(request()->except(['page']) )
                    <div class="d-grid mb-3">
                        <a href="{{ route('catalog.index') }}" class="btn btn-outline-danger">
                            <i class="fas fa-filter-circle-xmark me-1"></i>
                            {{ __('messages.clear_filter') }}
                        </a>
                    </div>
                @endif
                <!-- Persist other filters -->
                @foreach(request()->except(['search', 'institution', 'year', 'keyword', 'page']) as $key => $value)
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endforeach

                <!-- Search Input Mobile -->
                <div class="mb-3 d-md-none">
                    <input type="text" name="search" class="form-control" placeholder="{{ __('messages.search_for_books') }}" value="{{ request('search') }}">
                </div>

                @auth
                <div class="card shadow-sm mb-3 catalog-filter-card">
                    <a href="{{ request('favorites') ? route('catalog.index', request()->except('favorites')) : route('catalog.index', array_merge(request()->all(), ['favorites' => 1])) }}" 
                       class="card-body d-flex justify-content-between align-items-center text-decoration-none {{ request('favorites') ? 'bg-primary text-white rounded' : 'text-dark' }}">
                        <span><i class="fas fa-heart me-2 {{ request('favorites') ? 'text-white' : 'text-danger' }}"></i> {{ __('messages.my_favorites') }}</span>
                         @if(request('favorites')) <i class="fas fa-check"></i> @endif
                    </a>
                </div>
                @endauth

                <!-- Categories -->
                <div class="card shadow-sm mb-3 catalog-filter-card">
                    <div class="card-header bg-white fw-bold">
                        {{ __('messages.source_type') }}
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="{{ route('catalog.index', request()->except(['category', 'page'])) }}" 
                           class="list-group-item list-group-item-action {{ !request('category') ? 'active' : '' }}">
                            {{ __('messages.all') }}
                        </a>
                        @foreach($categories as $category)
                        <a href="{{ route('catalog.index', array_merge(request()->except(['category', 'page']), ['category' => $category->id])) }}" 
                           class="list-group-item list-group-item-action {{ request('category') == $category->id ? 'active' : '' }} d-flex justify-content-between align-items-center">
                            {{ $category->name }}
                            <span class="badge bg-secondary rounded-pill">{{ $category->books_count }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Institutions -->
                @if(isset($institutions) && count($institutions) > 0)
                <div class="card shadow-sm mb-3 catalog-filter-card">
                    <div class="card-header bg-white fw-bold">
                        {{ __('messages.institution') }}
                    </div>
                    <div class="card-body p-2" style="max-height: 200px; overflow-y: auto;">
                        @foreach($institutions as $inst)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="institution" value="{{ $inst }}" id="inst-{{ Str::slug($inst) }}" {{ request('institution') == $inst ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="form-check-label text-truncate w-100" for="inst-{{ Str::slug($inst) }}" title="{{ $inst }}">
                                {{ $inst }}
                            </label>
                        </div>
                        @endforeach
                         @if(request('institution'))
                            <a href="{{ route('catalog.index', request()->except(['institution', 'page'])) }}" class="text-danger small mt-2 d-block text-decoration-none"><i class="fas fa-times"></i> {{ __('messages.clear_filter') }}</a>
                        @endif
                    </div>
                </div>
                @endif
                
                <!-- Publishing Year -->
                 @if(isset($years) && count($years) > 0)
                <div class="card shadow-sm mb-3 catalog-filter-card">
                    <div class="card-header bg-white fw-bold">
                        {{ __('messages.publish_year') }}
                    </div>
                    <div class="card-body p-2">
                        <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">{{ __('messages.select_year') }}</option>
                            @foreach($years as $yr)
                            <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @endif

                 <!-- Keywords (Simple Text Filter for now) -->
                <div class="card shadow-sm mb-3 catalog-filter-card">
                     <div class="card-header bg-white fw-bold">
                        {{ __('messages.keywords') }}
                    </div>
                    <div class="card-body p-2">
                        <div class="input-group input-group-sm">
                            <input type="text" name="keyword" class="form-control" placeholder="HR, IT..." value="{{ request('keyword') }}">
                            <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Books Grid -->
        <div class="col-md-9 catalog-results-column">
             <div class="mb-3 d-none d-md-block">
                 <form action="{{ route('catalog.index') }}" method="GET">
                    @foreach(request()->except(['search', 'page']) as $k => $v) <input type="hidden" name="{{ $k }}" value="{{ $v }}"> @endforeach
                    <div class="input-group catalog-search-box">
                        <input type="text" name="search" class="form-control" placeholder="{{ __('messages.search_for_books') }}" value="{{ request('search') }}">
                        <button class="btn btn-primary">{{ __('messages.search') }}</button>
                    </div>
                 </form>
             </div>

            <div class="row">
                @forelse($books as $book)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 catalog-book-card">

                        {{-- Title header --}}
                        <div class="catalog-card-header">
                            <h5 class="catalog-card-title">{{ $book->title }}</h5>
                        </div>

                        {{-- Cover image --}}
                        <div class="position-relative">
                            @if($book->cover_storage_path)
                                @if(config('filesystems.disks.s3.bucket'))
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($book->cover_storage_path, now()->addMinutes(120)) }}" class="catalog-cover w-100" alt="{{ $book->title }}">
                                @else
                                    <img src="{{ asset('storage/' . $book->cover_storage_path) }}" class="catalog-cover w-100" alt="{{ $book->title }}">
                                @endif
                            @else
                                <div class="catalog-cover w-100 bg-light text-muted d-flex align-items-center justify-content-center">
                                    <i class="fas fa-book-open fa-3x"></i>
                                </div>
                            @endif
                            @auth
                            <button class="btn btn-sm btn-light position-absolute top-0 end-0 m-2 rounded-circle shadow-sm favorite-btn"
                                    data-id="{{ $book->hashId() }}"
                                    onclick="toggleFavorite(event, this, '{{ $book->hashId() }}')">
                                <i class="{{ in_array($book->id, $favoritedBookIds) ? 'fas text-danger' : 'far text-secondary' }} fa-heart"></i>
                            </button>
                            @endauth
                        </div>

                        {{-- Body: description + link --}}
                        <div class="card-body d-flex flex-column px-3 py-3">
                            <p class="catalog-card-desc">
                                @if($book->description)
                                    {{ Str::limit($book->description, 110) }}
                                @else
                                    <span class="text-muted fst-italic">{{ $book->author }}{{ $book->publish_year ? ' · ' . $book->publish_year : '' }}</span>
                                @endif
                            </p>
                            <div class="d-flex gap-1 flex-wrap mb-2">
                                <span class="catalog-card-badge"><i class="fas fa-star me-1 text-warning"></i>{{ number_format($book->averageRating(), 1) }}</span>
                                @if($book->categories && $book->categories->isNotEmpty())
                                    <span class="catalog-card-badge">{{ $book->categories->first()->name }}</span>
                                @elseif($book->category)
                                    <span class="catalog-card-badge">{{ $book->category->name }}</span>
                                @endif
                            </div>
                            <button type="button" class="catalog-card-link mt-auto" data-bs-toggle="modal" data-bs-target="#bookPreviewModal-{{ $book->hashId() }}">
                                {{ __('messages.preview') }} <i class="fas fa-arrow-left ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal fade catalog-book-modal" id="bookPreviewModal-{{ $book->hashId() }}" tabindex="-1" aria-labelledby="bookPreviewLabel-{{ $book->hashId() }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div class="modal-heading-mark"><i class="fas fa-book-open"></i></div>
                                <div class="modal-heading-copy">
                                    <span>معلومات الكتاب</span>
                                    <h5 class="modal-title" id="bookPreviewLabel-{{ $book->hashId() }}">{{ $book->title }}</h5>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-4 align-items-start">
                                    <div class="col-md-4">
                                        <div class="modal-cover-frame">
                                            @if($book->cover_storage_path)
                                                @if(config('filesystems.disks.s3.bucket'))
                                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($book->cover_storage_path, now()->addMinutes(120)) }}" alt="{{ $book->title }}">
                                                @else
                                                    <img src="{{ asset('storage/' . $book->cover_storage_path) }}" alt="{{ $book->title }}">
                                                @endif
                                            @else
                                                <div class="modal-cover-placeholder"><i class="fas fa-book-open"></i></div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="modal-book-status"><i class="fas fa-circle-check me-1"></i> كتاب منشور ومتاح للمعاينة</div>
                                        <h3 class="modal-book-title">{{ $book->title }}</h3>
                                        <p class="modal-book-author"><i class="fas fa-user-pen me-2"></i>{{ $book->author }}</p>
                                        <div class="modal-book-rating mb-3">
                                            <span><i class="fas fa-star"></i> {{ number_format($book->averageRating(), 1) }}</span>
                                            <span><i class="fas fa-eye"></i> {{ number_format($book->view_count) }}</span>
                                        </div>
                                        <div class="modal-book-meta">
                                            <div><small>سنة النشر</small><strong>{{ $book->publish_year ?: 'غير محدد' }}</strong></div>
                                            <div><small>عدد الصفحات</small><strong>{{ $book->total_pages ?: 'غير محدد' }}</strong></div>
                                            <div><small>ISBN</small><strong>{{ $book->isbn ?: 'غير محدد' }}</strong></div>
                                        </div>
                                        <div class="modal-book-categories mt-3">
                                            @if($book->categories && $book->categories->isNotEmpty())
                                                @foreach($book->categories as $category)
                                                    <span>{{ $category->name }}</span>
                                                @endforeach
                                            @elseif($book->category)
                                                <span>{{ $book->category->name }}</span>
                                            @endif
                                        </div>
                                        <div class="modal-book-description mt-3">
                                            <h6><i class="fas fa-align-right me-2"></i>{{ __('messages.description') }}</h6>
                                            <p>{{ $book->description ?: __('messages.no_description') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light modal-cancel-btn" data-bs-dismiss="modal">إغلاق</button>
                                <a href="{{ route('book.show', $book) }}" class="btn btn-primary modal-details-btn"><i class="fas fa-arrow-up-right-from-square me-1"></i> التفاصيل الكاملة</a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        {{ __('messages.no_books_found') }}
                    </div>
                </div>
                @endforelse
            </div>
            {{ $books->appends(request()->query())->links() }}
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const recentViewport = document.querySelector('.catalog-recent-viewport');
        const recentTrack = recentViewport?.querySelector('.catalog-recent-track');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (recentViewport && recentTrack && !reduceMotion && recentTrack.children.length > 1) {
            Array.from(recentTrack.children).forEach(function (card) {
                const duplicate = card.cloneNode(true);
                duplicate.setAttribute('aria-hidden', 'true');
                duplicate.querySelectorAll('a, button').forEach(function (control) {
                    control.setAttribute('tabindex', '-1');
                });
                recentTrack.appendChild(duplicate);
            });
            recentTrack.classList.add('is-animated');
        }
    });

    function toggleFavorite(e, btn, bookId) {
        // Prevent default button action or link
        e.preventDefault();

        // Optimistic UI Update
        const icon = btn.querySelector('i');
        const isCurrentlyFavorite = icon.classList.contains('fas');
        
        // Use Fetch API
        fetch(`/book/${bookId}/favorite`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => {
            if (response.status === 401) {
                // If unauthenticated, redirect to login or show alert
                window.location.href = "{{ route('login') }}";
                return;
            }
            return response.json();
        })
        .then(data => {
            if (data.status === 'success') {
                if (data.is_favorited) {
                    icon.classList.remove('far', 'text-secondary');
                    icon.classList.add('fas', 'text-danger');
                } else {
                    icon.classList.remove('fas', 'text-danger');
                    icon.classList.add('far', 'text-secondary');
                }
                // Optional: Show toast message data.message
                if(typeof Toast !== 'undefined'){
                    Toast.fire({
                        icon: 'success',
                        title: data.message
                    });
                }
            }
        })
        .catch(error => console.error('Error:', error));
    }
</script>
@endsection
