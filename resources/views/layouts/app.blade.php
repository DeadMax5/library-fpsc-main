<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'المكتبة الالكترونية العامة')</title>
    <link href="{{ asset('css/dashbord.css') }}" rel="stylesheet">
    <link href="{{ asset('css/storage.css') }}" rel="stylesheet">
    <link href="{{ asset('css/detlis_purch.css') }}" rel="stylesheet">
    <link href="{{ asset('css/qr.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.rtl.min.css') }}" rel="stylesheet">



    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css') }}">
    <link href="{{ asset('vendor/select2/css/select2.min.css') }}" rel="stylesheet" />

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('font/font.css') }}" rel="stylesheet">
    <link href="{{ asset('css/system.css') }}" rel="stylesheet">
    @stack('styles')

    <!-- Bootstrap Bundle with Popper -->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/select2/js/select2.min.js') }}"></script>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-gov">
        <div class="container-fluid">
            <button class="navbar-toggler border-0 text-white" type="button" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="navbar-brand d-flex align-items-center text-white fw-bold">
                <div class="icon-circle-gov bg-white bg-opacity-20 me-3">
                    <img src="{{ asset('images/lg.jpg') }}" style="width: 65px; height: 65px; object-fit: cover;"
                        alt="Logo">
                </div>
                <div class="d-none d-md-block">
                    <div class="fs-5">مجلس الخدمة العامة الاتحادي </div>
                    <div class="fs-6 opacity-75">المكتبة الالكترونية العامة</div>
                </div>
            </div>
            <div class="navbar-nav ms-auto">
                <!-- Language Dropdown -->
                <div class="nav-item dropdown me-3">
                    <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
                        <i class="fas fa-globe me-1"></i> {{ strtoupper(app()->getLocale()) }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li><a class="dropdown-item" href="{{ route('lang.switch', 'ar') }}">العربية (AR)</a></li>
                        <li><a class="dropdown-item" href="{{ route('lang.switch', 'en') }}">English (EN)</a></li>
                    </ul>
                </div>

                <!-- Notification Bell -->
                @auth
                    <div class="nav-item dropdown me-3">
                        <a class="nav-link text-white position-relative" href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-bell fa-lg"></i>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ auth()->user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0"
                            style="width: 300px; max-height: 400px; overflow-y: auto;">
                            <li class="dropdown-header fw-bold">التنبيهات</li>
                            @forelse(auth()->user()->unreadNotifications as $notification)
                                <li>
                                    <a class="dropdown-item py-2 text-wrap"
                                        href="{{ route('notifications.read', $notification->id) }}">
                                        <div class="small fw-bold">{{ $notification->data['message'] ?? 'New Notification' }}
                                        </div>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                            @empty
                                <li class="p-3 text-center text-muted">لا توجد تنبيهات جديدة</li>
                            @endforelse
                            <li><a class="dropdown-item text-center small text-primary fw-bold"
                                    href="{{ route('requests.index') }}">عرض كل السجل</a></li>
                        </ul>
                    </div>
                @endauth

                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white d-flex align-items-center" href="#" role="button"
                        data-bs-toggle="dropdown">
                        <div class="user-icon bg-white bg-opacity-20 rounded-circle p-2 me-2 " style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 0 !important;">
                            @if(Auth::check() && Auth::user()->profile_photo_path && config('filesystems.disks.s3.bucket'))
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl(Auth::user()->profile_photo_path, now()->addMinutes(120)) }}" alt="User Image" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <i class="fas fa-user text"></i>
                            @endif
                        </div>
                        <div class="text-end d-none d-md-block">
                            <div class="fw-bold">{{ Auth::check() ? Auth::user()->full_name : 'Guest' }}</div>
                            <small class="opacity-75">
                                @if(Auth::check())
                                    {{ Auth::user()->roles->pluck('name')->first() ?? 'User' }}
                                @else
                                    Visitor
                                @endif
                            </small>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0">
                        <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i
                                    class="fas fa-user-circle me-2 text-primary"></i>الملف الشخصي</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i
                                    class="fas fa-cog me-2 text-secondary"></i>إعدادات النظام</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}#security"><i
                                    class="fas fa-shield-alt me-2 text-warning"></i>الأمان والخصوصية</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('about') }}"><i
                                    class="fas fa-info-circle me-2 text-info"></i>{{ __('messages.about_system') }}</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger border-0 bg-transparent">
                                    <i class="fas fa-sign-out-alt me-2"></i>تسجيل الخروج
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="container-fluid p-0">


        <div class="row g-0">
            <div class="col-lg-2 sidebar-wrapper">
                <div class="sidebar-gov" id="sidebarCollapse">
                    <div class="p-3">
                        <div class="d-flex justify-content-between align-items-center mb-3 d-lg-none">
                            <h5 class="mb-0 fw-bold text-primary">القائمة</h5>
                            <button class="btn btn-close" id="sidebarClose"></button>
                        </div>
                        <nav class="nav flex-column">
                            <div class="nav-item-gov">
                                <a class="nav-link-gov {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                    href="{{ route('dashboard') }}">
                                    <i class="fas fa-tachometer-alt me-3"></i>
                                    <span>{{ __('messages.dashboard') }}</span>
                                </a>
                            </div>
                            <!-- Admin & Librarian -->
                            @if(auth()->check() && (auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Library Admin')))
                                <div class="nav-item-gov">
                                    <a class="nav-link-gov {{ request()->routeIs('admin.books.*') ? 'active' : '' }}"
                                        href="{{ route('admin.books.index') }}">
                                        <i class="fas fa-book me-3"></i>
                                        <span>{{ __('messages.books') }}</span>
                                    </a>
                                </div>
                                <div class="nav-item-gov">
                                    <a class="nav-link-gov {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                                        href="{{ route('admin.categories.index') }}">
                                        <i class="fas fa-tags me-3"></i>
                                        <span>{{ __('messages.categories') }}</span>
                                    </a>
                                </div>
                                <div class="nav-item-gov">
                                    <a class="nav-link-gov {{ request()->routeIs('admin.feedbacks.*') || request()->routeIs('admin.feedbacks') ? 'active' : '' }}"
                                        href="{{ route('admin.feedbacks') }}">
                                        <i class="fas fa-magic me-3"></i>
                                        <span>التقييمات والاقتراحات</span>
                                    </a>
                                </div>
                            @endif
                            <!-- Super Admin Only -->
                            @if(auth()->check() && auth()->user()->hasRole('Super Admin'))
                                <div class="nav-item-gov">
                                    <a class="nav-link-gov {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                                        href="{{ route('admin.users.index') }}">
                                        <i class="fas fa-users-cog me-3"></i>
                                        <span>{{ __('messages.users') }}</span>
                                    </a>
                                </div>
                                <div class="nav-item-gov">
                                    <a class="nav-link-gov {{ request()->routeIs('admin.audit.*') ? 'active' : '' }}"
                                        href="{{ route('admin.audit.index') }}">
                                        <i class="fas fa-shield-alt me-3"></i>
                                        <span>{{ __('messages.audit_logs') }}</span>
                                    </a>
                                </div>
                            @endif
                            <div class="nav-item-gov">
                                <a class="nav-link-gov {{ request()->routeIs('catalog.*') ? 'active' : '' }}"
                                    href="{{ route('catalog.index') }}">
                                    <i class="fas fa-search me-3"></i>
                                    <span>{{ __('messages.catalog') }}</span>
                                </a>
                            </div>
                            <!-- Requests Link -->
                            <div class="nav-item-gov">
                                <a class="nav-link-gov {{ request()->routeIs('requests.*') ? 'active' : '' }}"
                                    href="{{ route('requests.index') }}">
                                    <i class="fas fa-inbox me-3"></i>
                                    <span>{{ __('messages.requests') }}</span>
                                </a>
                            </div>
                            
                            <!-- My Books Link -->
                            <div class="nav-item-gov">
                                <a class="nav-link-gov {{ request()->routeIs('books.my_books') || request()->routeIs('books.upload') || request()->routeIs('books.edit') ? 'active' : '' }}"
                                    href="{{ route('books.my_books') }}">
                                    <i class="fas fa-book-reader me-3"></i>
                                    <span>{{ __('messages.my_books') ?? 'كتبي المرفوعة' }}</span>
                                </a>
                            </div>

                            <div class="nav-item-gov">
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="nav-link-gov btn btn-link"
                                        style="text-decoration: none;">
                                        <i class="fas fa-sign-out-alt me-2"></i>
                                        <span>{{ __('messages.logout') }}</span>
                                    </button>
                                </form>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="col-lg-10 p-4 main-content">
                @yield('content')
            </div>


        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Sidebar Toggle Logic
            const sidebar = document.getElementById('sidebarCollapse');
            const toggleBtn = document.getElementById('sidebarToggle'); // Changed button ID
            const closeBtn = document.getElementById('sidebarClose');
            const backdrop = document.getElementById('sidebarBackdrop');

            function toggleSidebar() {
                sidebar.classList.toggle('show');
                backdrop.classList.toggle('show');
                document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
            }

            function closeSidebar() {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
                document.body.style.overflow = '';
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    toggleSidebar();
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', closeSidebar);
            }

            if (backdrop) {
                backdrop.addEventListener('click', closeSidebar);
            }

            // SweetAlert2 Toast Configuration
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            // Global Delete Confirmation
            document.addEventListener('submit', function (e) {
                if (e.target.classList.contains('delete-form')) {
                    e.preventDefault();
                    const form = e.target;

                    Swal.fire({
                        title: '{{ __("messages.confirm_delete") }}',
                        text: '{{ __("messages.confirm_delete_text") }}',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: '{{ __("messages.yes_delete") }}',
                        cancelButtonText: '{{ __("messages.cancel") }}'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                }
            });

            @if(session('success'))
                Toast.fire({
                    icon: 'success',
                    title: "{{ session('success') }}"
                });
            @endif

            @if(session('error'))
                Toast.fire({
                    icon: 'error',
                    title: "{{ session('error') }}"
                });
            @endif

            // Initialize Select2
            $('.select2-multiple').select2({
                dir: "rtl",
                width: '100%',
                placeholder: 'اختر تصنيف...',
                allowClear: true
            });

            // Show real upload progress and prevent duplicate book submissions.
            document.querySelectorAll('form[enctype="multipart/form-data"]').forEach(function (form) {
                if (!form.querySelector('input[type="file"][name="pdf_file"]')) {
                    return;
                }

                form.classList.add('book-upload-form');
                const submitButton = form.querySelector('button[type="submit"]');
                if (!submitButton) {
                    return;
                }

                const progressContainer = document.createElement('div');
                progressContainer.className = 'book-upload-progress alert alert-info mt-3 mb-0';
                progressContainer.setAttribute('role', 'status');
                progressContainer.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong class="book-upload-status">جاري رفع الملفات، يرجى الانتظار...</strong>
                        <span class="book-upload-percent fw-bold">0%</span>
                    </div>
                    <div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%"></div>
                    </div>
                `;
                submitButton.closest('.mt-4')?.before(progressContainer);

                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    if (form.dataset.uploading === 'true') {
                        return;
                    }

                    const formData = new FormData(form);
                    form.dataset.uploading = 'true';
                    form.classList.add('is-uploading');
                    submitButton.disabled = true;
                    form.querySelectorAll('input, select, textarea, button').forEach(function (field) {
                        field.disabled = true;
                    });
                    progressContainer.classList.add('is-visible');

                    const progressBar = progressContainer.querySelector('.progress-bar');
                    const percentLabel = progressContainer.querySelector('.book-upload-percent');
                    const statusLabel = progressContainer.querySelector('.book-upload-status');
                    const progress = progressContainer.querySelector('.progress');
                    const request = new XMLHttpRequest();

                    request.upload.addEventListener('progress', function (progressEvent) {
                        if (!progressEvent.lengthComputable) {
                            return;
                        }

                        const percent = Math.round((progressEvent.loaded / progressEvent.total) * 100);
                        progressBar.style.width = percent + '%';
                        percentLabel.textContent = percent + '%';
                        progress.setAttribute('aria-valuenow', percent);

                        if (percent === 100) {
                            statusLabel.textContent = 'اكتمل الرفع، جارٍ حفظ الكتاب ومعالجته...';
                            progressBar.classList.remove('progress-bar-animated');
                        }
                    });

                    request.addEventListener('load', function () {
                        if (request.status >= 200 && request.status < 400) {
                            window.location.assign(request.responseURL || form.action);
                            return;
                        }

                        window.location.reload();
                    });

                    request.addEventListener('error', function () {
                        form.dataset.uploading = 'false';
                        form.classList.remove('is-uploading');
                        submitButton.disabled = false;
                        form.querySelectorAll('input, select, textarea, button').forEach(function (field) {
                            field.disabled = false;
                        });
                        statusLabel.textContent = 'تعذر رفع الملف. تحقق من الاتصال وحاول مرة أخرى.';
                        progressContainer.classList.remove('alert-info');
                        progressContainer.classList.add('alert-danger');
                        progressBar.classList.remove('progress-bar-animated');
                    });

                    request.open(form.method || 'POST', form.action, true);
                    request.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                    request.send(formData);
                });
            });
        });
    </script>
</body>

</html>