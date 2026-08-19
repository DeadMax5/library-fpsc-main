@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4">
            @if($book->cover_storage_path)
                @if(config('filesystems.disks.s3.bucket'))
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($book->cover_storage_path, now()->addMinutes(120)) }}" 
                         class="img-fluid rounded shadow"
                         alt="{{ $book->title }}">
                @else
                    <img src="{{ asset('storage/' . $book->cover_storage_path) }}" 
                         class="img-fluid rounded shadow"
                         alt="{{ $book->title }}">
                @endif
            @else
                <div class="bg-secondary text-white p-5 rounded text-center">{{ __('messages.no_cover_available') }}</div>
            @endif
        </div>
        <div class="col-md-8">
            <h2>{{ $book->title }}</h2>
            <h4 class="text-muted">{{ $book->author }}</h4>
            <div class="d-flex align-items-center mb-3">
                <span class="text-warning fs-5 me-2">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fa{{ $i <= round($book->averageRating()) ? 's' : 'r' }} fa-star"></i>
                    @endfor
                </span>
                <span class="text-secondary fw-bold" id="avgRatingDisplay">({{ number_format($book->averageRating(), 1) }}/5)</span>
            </div>
            <hr>
            <p><strong>{{ __('messages.isbn') }}:</strong> {{ $book->isbn ?? 'N/A' }}</p>
            <p><strong>{{ __('messages.publisher') }}:</strong> {{ $book->publisher ?? 'N/A' }}</p>
            <p><strong>{{ __('messages.total_pages') }}:</strong> {{ $book->total_pages }}</p>
            <p><strong>{{ __('messages.view_count') }}:</strong> {{ $book->view_count }}</p>
            <p><strong>{{ __('messages.rights') }}:</strong> {{ $book->rights_owner ?? 'Unknown' }}</p>
            <p><strong>{{ __('messages.license') }}:</strong> {{ $book->license_type ?? 'Standard' }}</p>
            
            <div class="mt-4">
                <h4>{{ __('messages.description') }}</h4>
                <p>{{ $book->description ?? __('messages.no_description') }}</p>
            </div>

            @if($book->toc->count() > 0)
            <div class="mt-4">
                <h4 class="mb-3">{{ __('messages.table_of_contents') }}</h4>
                <div class="card shadow-sm">
                    <ul class="list-group list-group-flush">
                        @foreach($book->toc as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center" style="padding-right: {{ ($item->level - 1) * 20 + 15 }}px;">
                            <span>
                                @if($item->level > 1) <i class="fas fa-caret-left text-muted me-1"></i> @endif
                                {{ $item->title }}
                            </span>
                            <span class="badge bg-light text-dark">{{ $item->page_number }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            <!-- PREVIEW / DOWNLOAD ACTION -->
            <div class="card bg-light mt-4">
                <div class="card-body">
                    
                    @php
                        $user = auth()->user();
                        $isStaff = $user && ($user->hasRole('Super Admin') || $user->hasRole('Library Admin'));
                        
                        $approvedRequest = false;
                        if ($user && !$isStaff) {
                             $approvedRequest = \App\Models\BookRequest::where('user_id', $user->id)
                                ->where('book_id', $book->id)
                                ->where('type', 'DOWNLOAD')
                                ->where('status', 'APPROVED')
                                ->exists();
                        }
                        
                        $canDownload = $isStaff || $book->allow_full_download || $approvedRequest;
                    @endphp

                    @if($canDownload)
                        <!-- FULL DOWNLOAD ACCESS -->
                        <h5 class="card-title">{{ __('messages.download_full_book') }}</h5>
                        <div class="alert alert-success mt-2">
                             <i class="fas fa-unlock me-2"></i> {{ __('messages.authorized_access') }}
                        </div>
                        @if(auth()->check())
                        <a href="{{ route('book.download', $book) }}" class="btn btn-success w-100">
                            <i class="fas fa-file-pdf me-2"></i> {{ __('messages.download_full_book') }}
                        </a>
                        @else
                        <a href="{{ route('login') }}" class="btn btn-success w-100">
                            <i class="fas fa-sign-in-alt me-2"></i> يجب تسجيل الدخول للتحميل
                        </a>
                        @endif
                    @else
                        <!-- RESTRICTED: PREVIEW ONLY + REQUEST -->
                        <h5 class="card-title">{{ __('messages.book_preview') }}</h5>
                        <p class="card-text">{{ __('messages.preview_notice') }}</p>
                        
                        @if(auth()->check())
                        <form action="{{ route('book.preview.start', $book) }}" method="POST" class="mb-3">
                            @csrf
                            <button class="btn btn-warning btn-lg w-100">
                                <i class="fas fa-eye me-2"></i> {{ __('messages.start_safe_preview') }}
                            </button>
                        </form>
                        @else
                        <a href="{{ route('login') }}" class="btn btn-warning btn-lg w-100 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i> يجب تسجيل الدخول للاطلاع
                        </a>
                        @endif

                        <hr>
                        
                        <!-- Request Access Logic -->
                        @php
                            $pendingRequest = $user ? \App\Models\BookRequest::where('user_id', $user->id)
                                ->where('book_id', $book->id)
                                ->where('status', 'PENDING')
                                ->first() : null;
                                
                             $isDone = $user ? \App\Models\BookRequest::where('user_id', $user->id)
                                ->where('book_id', $book->id)
                                ->where('status', 'DONE')
                                ->exists() : false;
                        @endphp

                        @if($pendingRequest)
                            <div class="alert alert-warning mt-3">
                                <i class="fas fa-clock me-2"></i> {{ __('messages.pending_request') }} ({{ $pendingRequest->type == 'DOWNLOAD' ? __('messages.type_download') : __('messages.type_print') }})
                                <br>
                                <small>{{ $pendingRequest->created_at->diffForHumans() }}</small>
                            </div>
                        @elseif($isDone)
                            <div class="alert alert-secondary mt-3">
                                <i class="fas fa-check-circle me-2"></i> {{ __('messages.request_completed') }} ({{ __('messages.status_done') }})
                            </div>
                        @else
                            <div class="alert alert-info mt-3">
                                <i class="fas fa-lock me-2"></i> {{ __('messages.download_restricted_msg') }}
                            </div>
                            @if(auth()->check())
                                <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#requestModal">
                                    <i class="fas fa-paper-plane me-2"></i> {{ __('messages.request_access') }}
                                </button>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">
                                    {{ __('messages.login_to_request') }}
                                </a>
                            @endif
                        @endif
                    @endif

                </div>
            </div>

            <!-- Request Modal -->
            <div class="modal fade" id="requestModal" tabindex="-1">
                <div class="modal-dialog">
                    <form action="{{ route('book.requests.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{ __('messages.request_sub_title') }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">{{ __('messages.request_type') }}</label>
                                    <select name="type" class="form-select" required>
                                        <option value="DOWNLOAD">{{ __('messages.type_download') }}</option>
                                        <option value="PRINT">{{ __('messages.type_print') }}</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">{{ __('messages.note_to_librarian') }}</label>
                                    <textarea name="user_note" class="form-control" rows="3" placeholder="{{ __('messages.explain_reason') }}"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>
                                <button type="submit" class="btn btn-primary">{{ __('messages.send_request') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- BOOK RATING BOX (NEW) -->
            @if(auth()->check())
            <div class="card bg-white mt-4 shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3 d-flex align-items-center">
                        <i class="fas fa-magic text-primary me-2"></i> تقييمك لهذا الكتاب
                    </h5>
                    <div class="rating-stars-input d-flex gap-2 fs-3 text-warning mb-3" style="cursor: pointer;">
                        @php
                            $userRating = $book->ratings()->where('user_id', auth()->id())->value('rating') ?: 0;
                        @endphp
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fa{{ $i <= $userRating ? 's' : 'r' }} fa-star" data-value="{{ $i }}" onclick="setRating({{ $i }})"></i>
                        @endfor
                    </div>
                    <textarea id="reviewText" class="form-control mb-3" rows="3" placeholder="اكتب مراجعتك حول الكتاب هنا... (اختياري)">{{ $book->ratings()->where('user_id', auth()->id())->value('review') }}</textarea>
                    <button onclick="submitRating('{{ $book->getRouteKey() }}')" class="btn btn-primary w-100">
                        <i class="fas fa-check-circle me-1"></i> حفظ التقييم
                    </button>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

<!-- Include SweetAlert2 just in case -->
<script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script>
    let selectedRating = {{ $book->ratings()->where('user_id', auth()->id())->value('rating') ?: 0 }};

    function setRating(val) {
        selectedRating = val;
        const stars = document.querySelectorAll('.rating-stars-input i');
        stars.forEach((s, idx) => {
            if (idx < val) {
                s.classList.remove('far');
                s.classList.add('fas');
            } else {
                s.classList.remove('fas');
                s.classList.add('far');
            }
        });
    }

    function submitRating(bookId) {
        if (selectedRating === 0) {
            Swal.fire('تنبيه', 'يرجى اختيار عدد النجوم أولاً', 'warning');
            return;
        }

        const review = document.getElementById('reviewText').value;

        fetch(`/books/${bookId}/rate`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ rating: selectedRating, review: review })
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
                    title: 'شكراً لك!',
                    text: data.message,
                    timer: 2000
                }).then(() => {
                    if (data.average) {
                        document.getElementById('avgRatingDisplay').innerText = `(${data.average}/5)`;
                    }
                });
            } else {
                Swal.fire('خطأ', data.message || 'حدث خطأ أثناء حفظ تقييمك', 'error');
            }
        }).catch(err => {
            Swal.fire('خطأ', err.message || 'حدث خطأ غير متوقع أثناء حفظ تقييمك', 'error');
        });
    }
</script>
@endsection
