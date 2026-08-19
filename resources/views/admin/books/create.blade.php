@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-primary"><i class="fas fa-plus-circle me-2"></i> {{ __('messages.add_new_book') }}</h3>
            <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right me-1"></i> {{ __('messages.view_all') }}
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-muted"><i class="fas fa-info-circle me-2"></i> {{ __('messages.book_details') }}</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">
                        <!-- Column 1: Basic Info -->
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">{{ __('messages.book_title') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="title"
                                        class="form-control form-control-lg @error('title') is-invalid @enderror"
                                        placeholder="{{ __('messages.book_title_placeholder') }}" value="{{ old('title') }}"
                                        required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Secondary Titles Dynamic Fields -->
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">عناوين ثانوية (Secondary Titles)</label>
                                    <div id="secondary-titles-container">
                                        <div class="input-group mb-2 secondary-title-row">
                                            <input type="text" name="secondary_titles[]" class="form-control" placeholder="عنوان ثانوي">
                                            <button type="button" class="btn btn-outline-success add-secondary-title"><i class="fas fa-plus"></i></button>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('messages.isbn') }}</label>
                                    <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror"
                                        placeholder="ISBN-13 or ISBN-10" value="{{ old('isbn') }}">
                                    @error('isbn')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">رقم الإيداع (Deposit Number)</label>
                                    <input type="text" name="deposit_number" class="form-control @error('deposit_number') is-invalid @enderror"
                                        placeholder="رقم الإيداع القانوني" value="{{ old('deposit_number') }}">
                                    @error('deposit_number')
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
                                            value="{{ old('author') }}" required>
                                        @error('author')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Other Authors Dynamic Fields -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">مؤلفين آخرين (Other Authors)</label>
                                    <div id="other-authors-container">
                                        <div class="input-group mb-2 other-author-row">
                                            <span class="input-group-text bg-light"><i class="fas fa-user-friends"></i></span>
                                            <input type="text" name="other_authors[]" class="form-control" placeholder="مؤلف آخر">
                                            <button type="button" class="btn btn-outline-success add-other-author"><i class="fas fa-plus"></i></button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Other Contributors Dynamic Fields -->
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">المساهمون الآخرون (مترجم/محرر/مشرف...)</label>
                                    <div id="other-contributors-container">
                                        <div class="input-group mb-2 other-contributor-row">
                                            <span class="input-group-text bg-light"><i class="fas fa-user-tie"></i></span>
                                            <input type="text" name="other_contributors[]" class="form-control" placeholder="مثال: ترجمة أحمد مجدي">
                                            <button type="button" class="btn btn-outline-success add-other-contributor"><i class="fas fa-plus"></i></button>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('messages.language') }} <span
                                            class="text-danger">*</span></label>
                                    <select name="language" class="form-select @error('language') is-invalid @enderror"
                                        required>
                                        <option value="ar" {{ old('language') == 'ar' ? 'selected' : '' }}>
                                            {{ __('messages.arabic') }}</option>
                                        <option value="en" {{ old('language') == 'en' ? 'selected' : '' }}>
                                            {{ __('messages.english') }}</option>
                                        <option value="ku" {{ old('language') == 'ku' ? 'selected' : '' }}>
                                            {{ __('messages.kurdish') }}</option>
                                    </select>
                                    @error('language')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('messages.categories') }} <span
                                            class="text-danger">*</span></label>
                                    <select name="categories[]"
                                        class="form-select select2-multiple @error('categories') is-invalid @enderror" required multiple>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ in_array($cat->id, old('categories', [])) ? 'selected' : '' }}>
                                                {{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('categories')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">نوع المادة (Material Type)</label>
                                    <input type="text" name="material_type"
                                        class="form-control @error('material_type') is-invalid @enderror" placeholder="مثال: بحث، دراسة، كتاب"
                                        value="{{ old('material_type') }}">
                                    @error('material_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('messages.total_pages') }}</label>
                                    <input type="number" name="total_pages"
                                        class="form-control @error('total_pages') is-invalid @enderror" placeholder="0"
                                        value="{{ old('total_pages') }}">
                                    <small class="text-muted">{{ __('messages.auto_extract_info') }}</small>
                                    @error('total_pages')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">سنة النشر (Publish Year)</label>
                                    <input type="number" name="publish_year" min="1800" max="{{ date('Y') + 1 }}"
                                        class="form-control @error('publish_year') is-invalid @enderror" placeholder="YYYY"
                                        value="{{ old('publish_year') }}">
                                    @error('publish_year')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <div class="form-check form-switch p-3 bg-light rounded border">
                                        <input class="form-check-input ms-0 me-2" type="checkbox" role="switch"
                                            id="allowFullDownload" name="allow_full_download" value="1" {{ old('allow_full_download') ? 'checked' : '' }}>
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
                                        value="{{ old('rights_owner') }}">
                                    @error('rights_owner')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold">{{ __('messages.keywords') }}</label>
                                    <input type="text" name="keywords"
                                        class="form-control @error('keywords') is-invalid @enderror"
                                        placeholder="{{ __('messages.keywords_placeholder') }}"
                                        value="{{ old('keywords') }}">
                                    @error('keywords')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold">{{ __('messages.description') }}</label>
                                    <textarea name="description"
                                        class="form-control @error('description') is-invalid @enderror" rows="3"
                                        placeholder="{{ __('messages.description_placeholder') }}">{{ old('description') }}</textarea>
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
                                        <label class="form-label fw-bold">{{ __('messages.book_file_pdf') }} <span
                                                class="text-danger">*</span></label>
                                        <input type="file" name="pdf_file"
                                            class="form-control @error('pdf_file') is-invalid @enderror" required
                                            accept=".pdf">
                                        <div class="form-text">{{ __('messages.pdf_constraints') }}</div>
                                        @error('pdf_file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">{{ __('messages.cover_image') }}</label>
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
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="fas fa-save me-2"></i> {{ __('messages.save_book') }}
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- Scripts for dynamic fields -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Secondary Titles
            document.querySelector('.add-secondary-title').addEventListener('click', function() {
                let container = document.getElementById('secondary-titles-container');
                let div = document.createElement('div');
                div.className = 'input-group mb-2 secondary-title-row';
                div.innerHTML = `
                    <input type="text" name="secondary_titles[]" class="form-control" placeholder="عنوان ثانوي">
                    <button type="button" class="btn btn-outline-danger remove-row"><i class="fas fa-trash"></i></button>
                `;
                container.appendChild(div);
            });

            // Other Authors
            document.querySelector('.add-other-author').addEventListener('click', function() {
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

            // Other Contributors
            document.querySelector('.add-other-contributor').addEventListener('click', function() {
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