@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-primary"><i class="fas fa-edit me-2"></i> {{ __('messages.edit_book') ?? 'تعديل الكتاب' }}</h3>
            <a href="{{ route('books.my_books') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right me-1"></i> {{ __('messages.back') ?? 'رجوع' }}
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-muted"><i class="fas fa-info-circle me-2"></i> {{ __('messages.book_details') }}</h5>
            </div>
            <div class="card-body p-4">
                
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        <!-- Column 1: Basic Info -->
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">{{ __('messages.book_title') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="title"
                                        class="form-control form-control-lg @error('title') is-invalid @enderror"
                                        placeholder="{{ __('messages.book_title_placeholder') }}" value="{{ old('title', $book->title) }}"
                                        required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold">{{ __('messages.isbn') }}</label>
                                    <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror"
                                        placeholder="ISBN-13 or ISBN-10" value="{{ old('isbn', $book->isbn) }}">
                                    @error('isbn')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('messages.author') }} <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                        <input type="text" name="author"
                                            class="form-control @error('author') is-invalid @enderror"
                                            value="{{ old('author', $book->author) }}" required>
                                        @error('author')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('messages.language') }} <span
                                            class="text-danger">*</span></label>
                                    <select name="language" class="form-select @error('language') is-invalid @enderror"
                                        required>
                                        <option value="ar" {{ old('language', $book->language) == 'ar' ? 'selected' : '' }}>
                                            {{ __('messages.arabic') }}</option>
                                        <option value="en" {{ old('language', $book->language) == 'en' ? 'selected' : '' }}>
                                            {{ __('messages.english') }}</option>
                                        <option value="ku" {{ old('language', $book->language) == 'ku' ? 'selected' : '' }}>
                                            {{ __('messages.kurdish') }}</option>
                                    </select>
                                    @error('language')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('messages.categories') }} <span
                                            class="text-danger">*</span></label>
                                    @php
                                        $selectedCategories = old('categories', $book->categories->pluck('id')->toArray());
                                        if(empty($selectedCategories) && $book->category_id) {
                                            $selectedCategories = [$book->category_id];
                                        }
                                    @endphp
                                    <select name="categories[]"
                                        class="form-select select2-multiple @error('categories') is-invalid @enderror" required multiple>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ in_array($cat->id, $selectedCategories) ? 'selected' : '' }}>
                                                {{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('categories')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('messages.total_pages') }}</label>
                                    <input type="number" name="total_pages"
                                        class="form-control @error('total_pages') is-invalid @enderror" placeholder="0"
                                        value="{{ old('total_pages', $book->total_pages) }}">
                                    <small class="text-muted">{{ __('messages.auto_extract_info') }}</small>
                                    @error('total_pages')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <div class="form-check form-switch p-3 bg-light rounded border">
                                        <input class="form-check-input ms-0 me-2" type="checkbox" role="switch"
                                            id="allowFullDownload" name="allow_full_download" value="1" {{ old('allow_full_download', $book->allow_full_download) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold"
                                            for="allowFullDownload">{{ __('messages.allow_full_download') }}</label>
                                        <div class="small text-muted mt-1 pe-4">
                                            {{ __('messages.allow_full_download_hint') }}</div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold">{{ __('messages.rights_owner') }}</label>
                                    <input type="text" name="rights_owner"
                                        class="form-control @error('rights_owner') is-invalid @enderror"
                                        placeholder="{{ __('messages.rights_owner_placeholder') }}"
                                        value="{{ old('rights_owner', $book->rights_owner) }}">
                                    @error('rights_owner')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold">{{ __('messages.keywords') }}</label>
                                    <input type="text" name="keywords"
                                        class="form-control @error('keywords') is-invalid @enderror"
                                        placeholder="{{ __('messages.keywords_placeholder') }}"
                                        value="{{ old('keywords', $book->keywords) }}">
                                    @error('keywords')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold">{{ __('messages.description') }}</label>
                                    <textarea name="description"
                                        class="form-control @error('description') is-invalid @enderror" rows="5"
                                        placeholder="{{ __('messages.description_placeholder') }}">{{ old('description', $book->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Column 2: Files & Media -->
                        <div class="col-md-4">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3"><i class="fas fa-file-upload me-2"></i>
                                        {{ __('messages.attachments') }}</h6>

                                    <div class="mb-4">
                                        <label class="form-label fw-bold">{{ __('messages.pdf_file') }}</label>
                                        <input type="file" name="pdf_file"
                                            class="form-control @error('pdf_file') is-invalid @enderror"
                                            accept=".pdf">
                                        <div class="form-text">{{ __('messages.pdf_constraints') }}</div>
                                        <div class="alert alert-info mt-2 p-2 small">
                                            <i class="fas fa-check-circle me-1"></i> {{ __('messages.file_exists') ?? 'ملف مرفوع حالياً' }}
                                        </div>
                                        @error('pdf_file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">{{ __('messages.cover_image') }}</label>
                                        @if($book->cover_storage_path)
                                            <div class="mb-2 text-center">
                                                <img src="{{ Storage::url($book->cover_storage_path) }}" alt="Cover" class="img-thumbnail" style="max-height: 150px;">
                                            </div>
                                        @endif
                                        <div class="upload-box p-3 border rounded text-center bg-white">
                                            <i class="fas fa-image fa-2x text-muted mb-2"></i>
                                            <input type="file" name="cover_file"
                                                class="form-control form-control-sm @error('cover_file') is-invalid @enderror"
                                                accept="image/*">
                                            @error('cover_file')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top text-end">
                        <button type="submit" class="btn btn-success btn-lg px-5">
                            <i class="fas fa-save me-2"></i> {{ __('messages.save_changes') ?? 'حفظ التغييرات' }}
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection
