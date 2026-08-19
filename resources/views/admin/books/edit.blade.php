@extends('layouts.app')

@push('styles')
<link href="{{ asset('css/admin-book-edit.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid admin-book-edit">
    <div class="edit-hero d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="edit-breadcrumb"><i class="fas fa-layer-group"></i> إدارة الكتب / تعديل السجل</div>
            <h2 class="mb-2"><i class="fas fa-pen-to-square me-2"></i>{{ __('messages.update_book') }}</h2>
            <p class="mb-0 edit-book-name">{{ $book->title }}</p>
        </div>
        <a href="{{ route('admin.books.index') }}" class="btn btn-light edit-back-btn">
            <i class="fas fa-arrow-right me-1"></i> {{ __('messages.view_all') }}
        </a>
    </div>

    <div class="card edit-shell border-0">
        <div class="card-header edit-shell-header">
            <div>
                <span class="edit-kicker">البيانات الأساسية</span>
                <h5 class="mb-0"><i class="fas fa-circle-info me-2"></i>{{ __('messages.book_details') }}</h5>
            </div>
            <span class="edit-status"><i class="fas fa-pen me-1"></i> قيد التعديل</span>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row g-4">
                    <!-- Column 1: Basic Info -->
                    <div class="col-md-8 edit-fields-column">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">{{ __('messages.book_title') }} <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control form-control-lg" value="{{ $book->title }}" required>
                            </div>

                            <!-- Secondary Titles Dynamic Fields -->
                            <div class="col-md-12">
                                <label class="form-label fw-bold">عناوين ثانوية (Secondary Titles)</label>
                                <div id="secondary-titles-container">
                                    @if(is_array($book->secondary_titles) && count($book->secondary_titles) > 0)
                                        @foreach($book->secondary_titles as $index => $stitle)
                                        <div class="input-group mb-2 secondary-title-row">
                                            <input type="text" name="secondary_titles[]" class="form-control" placeholder="عنوان ثانوي" value="{{ $stitle }}">
                                            @if($index == 0)
                                            <button type="button" class="btn btn-outline-success add-secondary-title"><i class="fas fa-plus"></i></button>
                                            @else
                                            <button type="button" class="btn btn-outline-danger remove-row"><i class="fas fa-trash"></i></button>
                                            @endif
                                        </div>
                                        @endforeach
                                    @else
                                        <div class="input-group mb-2 secondary-title-row">
                                            <input type="text" name="secondary_titles[]" class="form-control" placeholder="عنوان ثانوي">
                                            <button type="button" class="btn btn-outline-success add-secondary-title"><i class="fas fa-plus"></i></button>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('messages.isbn') }}</label>
                                <input type="text" name="isbn" class="form-control" value="{{ $book->isbn }}" placeholder="ISBN">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">رقم الإيداع (Deposit Number)</label>
                                <input type="text" name="deposit_number" class="form-control" value="{{ $book->deposit_number }}" placeholder="رقم الإيداع القانوني">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('messages.author') }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                    <input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
                                </div>
                            </div>

                            <!-- Other Authors Dynamic Fields -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold">مؤلفين آخرين (Other Authors)</label>
                                <div id="other-authors-container">
                                    @if(is_array($book->other_authors) && count($book->other_authors) > 0)
                                        @foreach($book->other_authors as $index => $oauthor)
                                        <div class="input-group mb-2 other-author-row">
                                            <span class="input-group-text bg-light"><i class="fas fa-user-friends"></i></span>
                                            <input type="text" name="other_authors[]" class="form-control" placeholder="مؤلف آخر" value="{{ $oauthor }}">
                                            @if($index == 0)
                                            <button type="button" class="btn btn-outline-success add-other-author"><i class="fas fa-plus"></i></button>
                                            @else
                                            <button type="button" class="btn btn-outline-danger remove-row"><i class="fas fa-trash"></i></button>
                                            @endif
                                        </div>
                                        @endforeach
                                    @else
                                        <div class="input-group mb-2 other-author-row">
                                            <span class="input-group-text bg-light"><i class="fas fa-user-friends"></i></span>
                                            <input type="text" name="other_authors[]" class="form-control" placeholder="مؤلف آخر">
                                            <button type="button" class="btn btn-outline-success add-other-author"><i class="fas fa-plus"></i></button>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Other Contributors Dynamic Fields -->
                            <div class="col-md-12">
                                <label class="form-label fw-bold">المساهمون الآخرون (مترجم/محرر/مشرف...)</label>
                                <div id="other-contributors-container">
                                    @if(is_array($book->other_contributors) && count($book->other_contributors) > 0)
                                        @foreach($book->other_contributors as $index => $ocontributor)
                                        <div class="input-group mb-2 other-contributor-row">
                                            <span class="input-group-text bg-light"><i class="fas fa-user-tie"></i></span>
                                            <input type="text" name="other_contributors[]" class="form-control" placeholder="مثال: ترجمة أحمد مجدي" value="{{ $ocontributor }}">
                                            @if($index == 0)
                                            <button type="button" class="btn btn-outline-success add-other-contributor"><i class="fas fa-plus"></i></button>
                                            @else
                                            <button type="button" class="btn btn-outline-danger remove-row"><i class="fas fa-trash"></i></button>
                                            @endif
                                        </div>
                                        @endforeach
                                    @else
                                        <div class="input-group mb-2 other-contributor-row">
                                            <span class="input-group-text bg-light"><i class="fas fa-user-tie"></i></span>
                                            <input type="text" name="other_contributors[]" class="form-control" placeholder="مثال: ترجمة أحمد مجدي">
                                            <button type="button" class="btn btn-outline-success add-other-contributor"><i class="fas fa-plus"></i></button>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('messages.language') }} <span class="text-danger">*</span></label>
                                <select name="language" class="form-select" required>
                                    <option value="ar" {{ $book->language == 'ar' ? 'selected' : '' }}>{{ __('messages.arabic') }}</option>
                                    <option value="en" {{ $book->language == 'en' ? 'selected' : '' }}>{{ __('messages.english') }}</option>
                                    <option value="ku" {{ $book->language == 'ku' ? 'selected' : '' }}>{{ __('messages.kurdish') }}</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('messages.categories') }} <span class="text-danger">*</span></label>
                                @php
                                    $selectedCategories = old('categories', $book->categories->pluck('id')->toArray());
                                    if(empty($selectedCategories) && $book->category_id) {
                                        $selectedCategories = [$book->category_id];
                                    }
                                @endphp
                                <select name="categories[]" class="form-select select2-multiple @error('categories') is-invalid @enderror" required multiple>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ in_array($cat->id, $selectedCategories) ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('categories')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">نوع المادة (Material Type)</label>
                                <input type="text" name="material_type" class="form-control" value="{{ $book->material_type }}" placeholder="مثال: بحث، دراسة، كتاب">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('messages.total_pages') }}</label>
                                <input type="number" name="total_pages" class="form-control" value="{{ $book->total_pages }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">سنة النشر (Publish Year)</label>
                                <input type="number" name="publish_year" min="1800" max="{{ date('Y') + 1 }}" class="form-control" value="{{ $book->publish_year }}" placeholder="YYYY">
                            </div>

                            <div class="col-md-12">
                                <div class="form-check form-switch p-3 bg-light rounded border">
                                    <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" id="allowFullDownload" name="allow_full_download" value="1" {{ $book->allow_full_download ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="allowFullDownload">{{ __('messages.allow_full_download') }}</label>
                                    <div class="small text-muted mt-1 pe-4">{{ __('messages.allow_full_download_hint') }}</div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">{{ __('messages.rights_owner') }}</label>
                                <input type="text" name="rights_owner" class="form-control" value="{{ $book->rights_owner }}">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">{{ __('messages.keywords') }}</label>
                                <input type="text" name="keywords" class="form-control" value="{{ $book->keywords }}" placeholder="{{ __('messages.keywords_placeholder') }}">
                            </div>
                            
                            <div class="col-md-12">
                                <label class="form-label fw-bold">{{ __('messages.description') }}</label>
                                <textarea name="description" class="form-control" rows="3">{{ $book->description }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Column 2: Files & Media -->
                    <div class="col-md-4">
                        <div class="card edit-media-card border-0 h-100">
                            <div class="card-body">
                                <div class="media-heading mb-3">
                                    <span class="media-icon"><i class="fas fa-images"></i></span>
                                    <div><span class="edit-kicker">الملفات والصور</span><h6 class="fw-bold mb-0">{{ __('messages.attachments') }}</h6></div>
                                </div>
                                
                                <div class="mb-4 text-center">
                                    <label class="form-label fw-bold d-block">{{ __('messages.current_cover') }}</label>
                                    @if($book->cover_storage_path)
                                        @if(config('filesystems.disks.s3.bucket'))
                                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($book->cover_storage_path, now()->addMinutes(60)) }}" class="edit-cover-preview shadow-sm mb-2">
                                        @else
                                            <img src="{{ asset('storage/' . $book->cover_storage_path) }}" class="edit-cover-preview shadow-sm mb-2">
                                        @endif
                                    @else
                                        <div class="edit-empty-cover text-muted">
                                            <i class="fas fa-image fa-3x mb-2"></i><br>{{ __('messages.no_cover') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">{{ __('messages.change_cover') }}</label>
                                    <input type="file" name="cover_file" class="form-control" accept="image/*">
                                    <small class="text-muted d-block mt-1">{{ __('messages.leave_empty_to_keep') }}</small>
                                </div>

                                <hr class="edit-divider">

                                <div class="mb-3">
                                    <label class="form-label fw-bold">{{ __('messages.book_file_pdf') }}</label>
                                    
                                    @if($book->pdf_storage_path)
                                        <div class="alert alert-success d-flex align-items-center p-2 mb-2">
                                            <i class="fas fa-check-circle fa-2x me-2"></i>
                                            <div>
                                                <small class="d-block fw-bold">{{ __('messages.file_exists') }}</small>
                                                <a href="{{ route('book.download', $book) }}" class="btn btn-sm btn-outline-success mt-1">
                                                    <i class="fas fa-download me-1"></i> {{ __('messages.download_file') }}
                                                </a>
                                            </div>
                                        </div>
                                    @else
                                        <div class="alert alert-warning p-2 mb-2">
                                            <small><i class="fas fa-exclamation-triangle me-1"></i> {{ __('messages.no_file_uploaded') }}</small>
                                        </div>
                                    @endif

                                    <input type="file" name="pdf_file" class="form-control" accept=".pdf">
                                    <small class="text-warning d-block mt-1"><i class="fas fa-exclamation-triangle"></i> {{ __('messages.upload_new_replaces_old') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="edit-actions mt-4 pt-3 text-end">
                    <button type="submit" class="btn btn-warning btn-lg px-5 text-white edit-save-btn">
                        <i class="fas fa-save me-2"></i> {{ __('messages.update_book') }}
                    </button>
                    <a href="{{ route('admin.books.index') }}" class="btn btn-light btn-lg border ms-2">{{ __('messages.cancel') }}</a>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- Scripts for dynamic fields -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Secondary Titles
        const addSecondaryTitleBtn = document.querySelector('.add-secondary-title');
        if (addSecondaryTitleBtn) {
            addSecondaryTitleBtn.addEventListener('click', function() {
                let container = document.getElementById('secondary-titles-container');
                let div = document.createElement('div');
                div.className = 'input-group mb-2 secondary-title-row';
                div.innerHTML = `
                    <input type="text" name="secondary_titles[]" class="form-control" placeholder="عنوان ثانوي">
                    <button type="button" class="btn btn-outline-danger remove-row"><i class="fas fa-trash"></i></button>
                `;
                container.appendChild(div);
            });
        }

        // Other Authors
        const addOtherAuthorBtn = document.querySelector('.add-other-author');
        if (addOtherAuthorBtn) {
            addOtherAuthorBtn.addEventListener('click', function() {
                let container = document.getElementById('other-authors-container');
                let div = document.createElement('div');
                div.className = 'input-group mb-2 other-author-row';
                div.innerHTML = `
                    <span class="input-group-text bg-light"><i class="fas fa-user-friends"></i></span>
                    <input type="text" name="other_authors[]" class="form-control" placeholder="مؤلف آخر">
                    <button type="button" class="btn btn-outline-danger remove-row"><i class="fas fa-trash"></i></button>
                `;
                container.appendChild(div);
            });
        }

        // Other Contributors
        const addOtherContributorBtn = document.querySelector('.add-other-contributor');
        if (addOtherContributorBtn) {
            addOtherContributorBtn.addEventListener('click', function() {
                let container = document.getElementById('other-contributors-container');
                let div = document.createElement('div');
                div.className = 'input-group mb-2 other-contributor-row';
                div.innerHTML = `
                    <span class="input-group-text bg-light"><i class="fas fa-user-tie"></i></span>
                    <input type="text" name="other_contributors[]" class="form-control" placeholder="مثال: ترجمة أحمد مجدي">
                    <button type="button" class="btn btn-outline-danger remove-row"><i class="fas fa-trash"></i></button>
                `;
                container.appendChild(div);
            });
        }

        // Event delegation for remove buttons
        document.addEventListener('click', function(e) {
            if (e.target && (e.target.matches('.remove-row') || e.target.closest('.remove-row'))) {
                let btn = e.target.closest('.remove-row');
                btn.closest('.input-group').remove();
            }
        });
    });
</script>
@endsection
