@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <h3 class="mb-4">{{ __('messages.profile_management') }}</h3>

        <div class="row">
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center"
                                style="width: 100px; height: 100px; overflow: hidden; padding: 0 !important;">
                                @if($user->profile_photo_path)
                                    @if(config('filesystems.disks.s3.bucket'))
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($user->profile_photo_path, now()->addMinutes(60)) }}" class="rounded-circle" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <i class="fas fa-user fa-3x text-primary"></i>
                                    @endif
                                @else
                                    <i class="fas fa-user fa-3x text-primary"></i>
                                @endif
                            </div>
                        </div>
                        <h5 class="fw-bold">{{ $user->full_name }}</h5>
                        <p class="text-muted small">{{ $user->email }}</p>
                        <span class="badge bg-info text-dark">{{ $user->roles->first()->name ?? 'User' }}</span>
                    </div>
                </div>
            </div>

            <div class="col-md-9">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white">
                        <ul class="nav nav-tabs card-header-tabs" id="profileTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info"
                                    type="button" role="tab" aria-selected="true">
                                    <i class="fas fa-user-edit me-2"></i> {{ __('messages.basic_info') }}
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="details-tab" data-bs-toggle="tab" data-bs-target="#details"
                                    type="button" role="tab" aria-selected="false">
                                    <i class="fas fa-briefcase me-2"></i> {{ __('messages.cv_details') }}
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="articles-tab" data-bs-toggle="tab" data-bs-target="#articles"
                                    type="button" role="tab" aria-selected="false">
                                    <i class="fas fa-newspaper me-2"></i> {{ __('messages.my_articles') }}
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security"
                                    type="button" role="tab" aria-selected="false">
                                    <i class="fas fa-lock me-2"></i> {{ __('messages.security_password') }}
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="tab-content" id="profileTabsContent">
                            <!-- General Info Tab -->
                            <div class="tab-pane fade show active" id="info" role="tabpanel" aria-labelledby="info-tab">
                                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    
                                    <!-- Profile Photo -->
                                    <div class="mb-4 text-center">
                                        <div class="position-relative d-inline-block">
                                            @if($user->profile_photo_path)
                                                @if(config('filesystems.disks.s3.bucket'))
                                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($user->profile_photo_path, now()->addMinutes(60)) }}" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                                                        <i class="fas fa-user fa-3x text-secondary"></i>
                                                    </div>
                                                @endif
                                            @else
                                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                                                    <i class="fas fa-user fa-3x text-secondary"></i>
                                                </div>
                                            @endif
                                            <label for="profile_photo" class="position-absolute bottom-0 end-0 bg-primary text-white p-2 rounded-circle cursor-pointer" style="cursor: pointer;">
                                                <i class="fas fa-camera"></i>
                                                <input type="file" name="profile_photo" id="profile_photo" class="d-none" accept="image/*">
                                            </label>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">{{ __('messages.full_name') }}</label>
                                            <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $user->full_name) }}" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">{{ __('messages.email_address') }}</label>
                                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('messages.bio') }}</label>
                                        <textarea name="bio" class="form-control" rows="3" placeholder="Brief summary about yourself...">{{ old('bio', $user->bio) }}</textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('messages.specialization') }}</label>
                                        <input type="text" name="specialization" class="form-control" value="{{ old('specialization', $user->specialization) }}" placeholder="{{ __('messages.specialization_placeholder') }}">
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">{{ __('messages.phone_number') }}</label>
                                            <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $user->phone_number) }}">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">{{ __('messages.education_level') }}</label>
                                            <select name="education_level" class="form-select">
                                                <option value="">{{ __('messages.select_education_level') }}</option>
                                                <option value="Diploma" {{ $user->education_level == 'Diploma' ? 'selected' : '' }}>{{ __('messages.edu_diploma') }}</option>
                                                <option value="Bachelor" {{ $user->education_level == 'Bachelor' ? 'selected' : '' }}>{{ __('messages.edu_bachelor') }}</option>
                                                <option value="Higher Diploma" {{ $user->education_level == 'Higher Diploma' ? 'selected' : '' }}>{{ __('messages.edu_higher_diploma') }}</option>
                                                <option value="Master" {{ $user->education_level == 'Master' ? 'selected' : '' }}>{{ __('messages.edu_master') }}</option>
                                                <option value="PhD" {{ $user->education_level == 'PhD' ? 'selected' : '' }}>{{ __('messages.edu_phd') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">{{ __('messages.age_group') }}</label>
                                            <select name="age_group" class="form-select">
                                                <option value="">{{ __('messages.select_age_group') }}</option>
                                                <option value="18-25" {{ $user->age_group == '18-25' ? 'selected' : '' }}>18-25</option>
                                                <option value="26-35" {{ $user->age_group == '26-35' ? 'selected' : '' }}>26-35</option>
                                                <option value="36-45" {{ $user->age_group == '36-45' ? 'selected' : '' }}>36-45</option>
                                                <option value="46-60" {{ $user->age_group == '46-60' ? 'selected' : '' }}>46-60</option>
                                                <option value="60+" {{ $user->age_group == '60+' ? 'selected' : '' }}>60+</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('messages.identity_type') }}</label>
                                        <select name="identity_type" id="identity_type_select" class="form-select">
                                            <option value="">{{ __('messages.select_identity_type') }}</option>
                                            <option value="student" {{ $user->identity_type == 'student' ? 'selected' : '' }}>{{ __('messages.type_student') }}</option>
                                            <option value="researcher" {{ $user->identity_type == 'researcher' ? 'selected' : '' }}>{{ __('messages.type_researcher') }}</option>
                                            <option value="employee" {{ $user->identity_type == 'employee' ? 'selected' : '' }}>{{ __('messages.type_employee') }}</option>
                                        </select>
                                    </div>
                                    
                                    <!-- Student Fields -->
                                    <div id="type_student" class="identity-section {{ $user->identity_type == 'student' ? '' : 'd-none' }}">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">{{ __('messages.university_college') }}</label>
                                                <input type="text" name="college" class="form-control" value="{{ old('college', $user->college) }}">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">{{ __('messages.department') }}</label>
                                                <input type="text" name="department" class="form-control" value="{{ old('department', $user->department) }}">
                                            </div>
                                             <div class="col-md-6 mb-3">
                                                <label class="form-label">{{ __('messages.study_major') }}</label>
                                                <input type="text" name="study_major" class="form-control" value="{{ old('study_major', $user->study_major) }}">
                                            </div>
                                             <div class="col-md-6 mb-3">
                                                <label class="form-label">{{ __('messages.study_stage') }}</label>
                                                <input type="text" name="study_stage" class="form-control" value="{{ old('study_stage', $user->study_stage) }}">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Researcher Fields -->
                                    <div id="type_researcher" class="identity-section {{ $user->identity_type == 'researcher' ? '' : 'd-none' }}">
                                         <div class="row">
                                             <div class="col-md-6 mb-3">
                                                <label class="form-label">{{ __('messages.institution_name') }}</label>
                                                <input type="text" name="institution_name" class="form-control" value="{{ old('institution_name', $user->institution_name) }}">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">{{ __('messages.institution_orientation') }}</label>
                                                <input type="text" name="institution_orientation" class="form-control" value="{{ old('institution_orientation', $user->institution_orientation) }}">
                                            </div>
                                         </div>
                                    </div>

                                    <!-- Employee Fields -->
                                    <div id="type_employee" class="identity-section {{ $user->identity_type == 'employee' ? '' : 'd-none' }}">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">{{ __('messages.gov_institution_name') }}</label>
                                                <input type="text" name="institution_name" class="form-control" value="{{ old('institution_name', $user->institution_name) }}">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">{{ __('messages.department_section') }}</label>
                                                <input type="text" name="department" class="form-control" value="{{ old('department', $user->department) }}">
                                            </div>
                                             <div class="col-md-12 mb-3">
                                                <label class="form-label">{{ __('messages.position_title') }}</label>
                                                <input type="text" name="position" class="form-control" value="{{ old('position', $user->position) }}">
                                            </div>
                                        </div>
                                    </div>

                                    <script>
                                        document.getElementById('identity_type_select').addEventListener('change', function() {
                                            // Hide all sections
                                            document.querySelectorAll('.identity-section').forEach(el => el.classList.add('d-none'));
                                            // Show selected
                                            const selected = this.value;
                                            if(selected) {
                                                const target = document.getElementById('type_' + selected);
                                                if(target) target.classList.remove('d-none');
                                            }
                                        });
                                    </script>

                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">{{ __('messages.save_changes') }}</button>
                                    </div>
                                </form>
                            </div>

                            <!-- Details Tab (New) -->
                             <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                                <!-- Experience Section -->
                                <div class="mb-5">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="fw-bold">{{ __('messages.experiences') }}</h5>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addExperienceModal"><i class="fas fa-plus"></i> {{ __('messages.add') }}</button>
                                    </div>
                                    
                                    @if($user->experiences->count() > 0)
                                        <div class="list-group">
                                            @foreach($user->experiences as $exp)
                                            <div class="list-group-item d-flex justify-content-between align-items-start">
                                                <div>
                                                    <div class="fw-bold">{{ $exp->position }}</div>
                                                    <div>{{ $exp->institution }}</div>
                                                    <small class="text-muted">{{ $exp->start_date ? $exp->start_date->format('Y') : '' }} - {{ $exp->end_date ? $exp->end_date->format('Y') : 'Present' }}</small>
                                                    @if($exp->attachment_path)
                                                    <div class="mt-1">
                                                        @if(config('filesystems.disks.s3.bucket'))
                                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($exp->attachment_path, now()->addMinutes(30)) }}" target="_blank" class="badge bg-secondary text-decoration-none"><i class="fas fa-paperclip"></i> {{ __('messages.attachment') }}</a>
                                                        @else
                                                            <a href="{{ asset('storage/' . $exp->attachment_path) }}" target="_blank" class="badge bg-secondary text-decoration-none"><i class="fas fa-paperclip"></i> {{ __('messages.attachment') }}</a>
                                                        @endif
                                                    </div>
                                                    @endif
                                                </div>
                                                <div class="d-flex gap-2">
                                                    <button type="button" class="btn btn-sm text-primary" data-bs-toggle="modal" data-bs-target="#editExperienceModal{{ $exp->id }}"><i class="fas fa-edit"></i></button>
                                                    <form action="{{ route('profile.experience.destroy', $exp->id) }}" method="POST" class="delete-form">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm text-danger"><i class="fas fa-trash"></i></button>
                                                    </form>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-muted text-center">{{ __('messages.no_data') }}</p>
                                    @endif
                                </div>

                                <!-- Education Section -->
                                <div class="mb-5">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="fw-bold">{{ __('messages.education') }}</h5>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addEducationModal"><i class="fas fa-plus"></i> {{ __('messages.add') }}</button>
                                    </div>
                                     @if($user->educations->count() > 0)
                                        <div class="list-group">
                                            @foreach($user->educations as $edu)
                                            <div class="list-group-item d-flex justify-content-between align-items-start">
                                                <div>
                                                    <div class="fw-bold">{{ $edu->degree_level }} in {{ $edu->department }}</div>
                                                    <div>
                                                        {{ $edu->university }} - {{ $edu->college }}
                                                        @if($edu->country) <span class="text-muted">({{ $edu->country }})</span> @endif
                                                    </div>
                                                    @if($edu->attachment_path)
                                                    <div class="mt-1">
                                                        @if(config('filesystems.disks.s3.bucket'))
                                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($edu->attachment_path, now()->addMinutes(30)) }}" target="_blank" class="badge bg-secondary text-decoration-none"><i class="fas fa-paperclip"></i> {{ __('messages.attachment') }}</a>
                                                        @else
                                                            <a href="{{ asset('storage/' . $edu->attachment_path) }}" target="_blank" class="badge bg-secondary text-decoration-none"><i class="fas fa-paperclip"></i> {{ __('messages.attachment') }}</a>
                                                        @endif
                                                    </div>
                                                    @endif
                                                </div>
                                                <div class="d-flex gap-2">
                                                    <button type="button" class="btn btn-sm text-primary" data-bs-toggle="modal" data-bs-target="#editEducationModal{{ $edu->id }}"><i class="fas fa-edit"></i></button>
                                                    <form action="{{ route('profile.education.destroy', $edu->id) }}" method="POST" class="delete-form">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm text-danger"><i class="fas fa-trash"></i></button>
                                                    </form>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-muted text-center">{{ __('messages.no_data') }}</p>
                                    @endif
                                </div>
                                
                                <!-- Certificates Section -->
                                <div class="mb-5">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="fw-bold">{{ __('messages.certificates_courses') }}</h5>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addCertificateModal"><i class="fas fa-plus"></i> {{ __('messages.add') }}</button>
                                    </div>
                                     @if($user->certificates && $user->certificates->count() > 0)
                                        <div class="list-group">
                                            @foreach($user->certificates as $cert)
                                            <div class="list-group-item d-flex justify-content-between align-items-start">
                                                <div>
                                                    <div class="fw-bold">{{ $cert->name }}</div>
                                                    <div>
                                                        {{ $cert->center_name }} 
                                                        @if($cert->country) <span class="text-muted">({{ $cert->country }})</span> @endif
                                                    </div>
                                                    @if($cert->attachment_path)
                                                    <div class="mt-1">
                                                        @if(config('filesystems.disks.s3.bucket'))
                                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($cert->attachment_path, now()->addMinutes(30)) }}" target="_blank" class="badge bg-secondary text-decoration-none"><i class="fas fa-paperclip"></i> {{ __('messages.attachment') }}</a>
                                                        @else
                                                            <a href="{{ asset('storage/' . $cert->attachment_path) }}" target="_blank" class="badge bg-secondary text-decoration-none"><i class="fas fa-paperclip"></i> {{ __('messages.attachment') }}</a>
                                                        @endif
                                                    </div>
                                                    @endif
                                                </div>
                                                <div class="d-flex gap-2">
                                                    <button type="button" class="btn btn-sm text-primary" data-bs-toggle="modal" data-bs-target="#editCertificateModal{{ $cert->id }}"><i class="fas fa-edit"></i></button>
                                                    <form action="{{ route('profile.certificate.destroy', $cert->id) }}" method="POST" class="delete-form">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm text-danger"><i class="fas fa-trash"></i></button>
                                                    </form>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-muted text-center">{{ __('messages.no_data') }}</p>
                                    @endif
                                </div>

                                <!-- Skills Section -->
                                <div class="mb-5">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="fw-bold">{{ __('messages.skills') }}</h5>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addSkillModal"><i class="fas fa-plus"></i> {{ __('messages.add') }}</button>
                                    </div>
                                    @if($user->skills->count() > 0)
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($user->skills as $skill)
                                        <span class="badge bg-light text-dark border p-2 d-flex align-items-center">
                                            {{ $skill->name }}
                                            @if($skill->attachment_path)
                                                @if(config('filesystems.disks.s3.bucket'))
                                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($skill->attachment_path, now()->addMinutes(30)) }}" target="_blank" class="ms-1 text-secondary"><i class="fas fa-paperclip"></i></a>
                                                @else
                                                    <a href="{{ asset('storage/' . $skill->attachment_path) }}" target="_blank" class="ms-1 text-secondary"><i class="fas fa-paperclip"></i></a>
                                                @endif
                                            @endif
                                            <button type="button" class="btn btn-sm p-0 text-primary border-0 ms-2" data-bs-toggle="modal" data-bs-target="#editSkillModal{{ $skill->id }}"><i class="fas fa-edit"></i></button>
                                            <form action="{{ route('profile.skill.destroy', $skill->id) }}" method="POST" class="delete-form ms-2">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm p-0 text-danger border-0"><i class="fas fa-times"></i></button>
                                            </form>
                                        </span>
                                        @endforeach
                                    </div>
                                     @else
                                        <p class="text-muted text-center">{{ __('messages.no_data') }}</p>
                                    @endif
                                </div>
                             </div>

                             <!-- Articles Tab -->
                             <div class="tab-pane fade" id="articles" role="tabpanel" aria-labelledby="articles-tab">
                                <h5 class="fw-bold mb-4">{{ __('messages.my_articles_research') }}</h5>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Title</th>
                                                <th>Views</th>
                                                <th>Status</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($user->books as $book)
                                            <tr>
                                                <td>{{ $book->title }}</td>
                                                <td><span class="badge bg-info">{{ $book->view_count ?? 0 }}</span></td>
                                                <td><span class="badge bg-secondary">{{ $book->publish_status }}</span></td>
                                                <td>{{ $book->created_at->format('Y-m-d') }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">{{ __('messages.no_articles') }}</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                             </div>

                            <!-- Security Tab -->
                            <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="security-tab">
                                <form action="{{ route('profile.password') }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('messages.current_password') }}</label>
                                        <input type="password" name="current_password" class="form-control" required>
                                    </div>
                                    <hr>
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('messages.new_password') }}</label>
                                        <input type="password" name="password" class="form-control" required>
                                        <small class="text-muted" style="font-size: 0.8rem;">
                                            يجب أن تكون 8 أحرف على الأقل وتحتوي على (A-z, 0-9, @$!%*#?&)
                                        </small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('messages.confirm_new_password') }}</label>
                                        <input type="password" name="password_confirmation" class="form-control" required>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit"
                                            class="btn btn-danger">{{ __('messages.change_password') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

    <!-- Modals (Add Experience, Education, Skills) - Placed outside card -->
    <!-- Add Experience Modal -->
    <div class="modal fade" id="addExperienceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('profile.experience.store') }}" method="POST" class="modal-content" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('messages.add_experience') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><label>{{ __('messages.institution') }}</label><input type="text" name="institution" class="form-control" required></div>
                    <div class="mb-3"><label>{{ __('messages.position') }}</label><input type="text" name="position" class="form-control"></div>
                    <div class="row">
                        <div class="col-6 mb-3"><label>{{ __('messages.start_date') }}</label><input type="date" name="start_date" class="form-control"></div>
                        <div class="col-6 mb-3"><label>{{ __('messages.end_date') }}</label><input type="date" name="end_date" class="form-control"></div>
                    </div>
                    <div class="mb-3"><label>{{ __('messages.attachment') }}</label><input type="file" name="attachment" class="form-control"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Education Modal -->
    <div class="modal fade" id="addEducationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('profile.education.store') }}" method="POST" class="modal-content" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('messages.add_education') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>{{ __('messages.degree_level') }}</label>
                        <select name="degree_level" class="form-select" required>
                            <option value="Diploma">{{ __('messages.edu_diploma') }}</option>
                            <option value="Bachelor">{{ __('messages.edu_bachelor') }}</option>
                            <option value="Higher Diploma">{{ __('messages.edu_higher_diploma') }}</option>
                            <option value="Master">{{ __('messages.edu_master') }}</option>
                            <option value="PhD">{{ __('messages.edu_phd') }}</option>
                        </select>
                    </div>
                    <div class="mb-3"><label>{{ __('messages.university') }}</label><input type="text" name="university" class="form-control" required></div>
                    <div class="mb-3"><label>{{ __('messages.college') }}</label><input type="text" name="college" class="form-control"></div>
                    <div class="mb-3"><label>{{ __('messages.department') }}</label><input type="text" name="department" class="form-control"></div>
                    <div class="mb-3"><label>{{ __('messages.country') }}</label><input type="text" name="country" class="form-control"></div>
                    <div class="mb-3"><label>{{ __('messages.attachment') }}</label><input type="file" name="attachment" class="form-control"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
                </div>
            </form>
        </div>
    </div>

     <!-- Add Skill Modal -->
    <div class="modal fade" id="addSkillModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('profile.skill.store') }}" method="POST" class="modal-content" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('messages.add_skill') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><label>{{ __('messages.skill_name') }}</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-3"><label>{{ __('messages.attachment') }}</label><input type="file" name="attachment" class="form-control"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Certificate Modal -->
    <div class="modal fade" id="addCertificateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('profile.certificate.store') }}" method="POST" class="modal-content" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('messages.add_certificate') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><label>{{ __('messages.certificate_name') }}</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-3"><label>{{ __('messages.country') }}</label><input type="text" name="country" class="form-control"></div>
                    <div class="mb-3"><label>{{ __('messages.center_name') }}</label><input type="text" name="center_name" class="form-control"></div>
                    <div class="mb-3"><label>{{ __('messages.attachment') }}</label><input type="file" name="attachment" class="form-control"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
                </div>
            </form>
        </div>
    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Edit Experience Modals -->
    @foreach($user->experiences as $exp)
    <div class="modal fade" id="editExperienceModal{{ $exp->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('profile.experience.update', $exp->id) }}" method="POST" class="modal-content" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">تعديل الخبرة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><label>{{ __('messages.institution') }}</label><input type="text" name="institution" class="form-control" value="{{ $exp->institution }}" required></div>
                    <div class="mb-3"><label>{{ __('messages.position') }}</label><input type="text" name="position" class="form-control" value="{{ $exp->position }}"></div>
                    <div class="row">
                        <div class="col-6 mb-3"><label>{{ __('messages.start_date') }}</label><input type="date" name="start_date" class="form-control" value="{{ $exp->start_date ? $exp->start_date->format('Y-m-d') : '' }}"></div>
                        <div class="col-6 mb-3"><label>{{ __('messages.end_date') }}</label><input type="date" name="end_date" class="form-control" value="{{ $exp->end_date ? $exp->end_date->format('Y-m-d') : '' }}"></div>
                    </div>
                    <div class="mb-3">
                        <label>{{ __('messages.attachment') }}</label>
                        @if($exp->attachment_path) <small class="text-success d-block mb-1">يوجد مرفق حالي، ارفع ملف جديد لاستبداله</small> @endif
                        <input type="file" name="attachment" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
                </div>
            </form>
        </div>
    </div>
    @endforeach

    <!-- Edit Education Modals -->
    @foreach($user->educations as $edu)
    <div class="modal fade" id="editEducationModal{{ $edu->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('profile.education.update', $edu->id) }}" method="POST" class="modal-content" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">تعديل التعليم</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>{{ __('messages.degree_level') }}</label>
                        <select name="degree_level" class="form-select" required>
                            <option value="Diploma" {{ $edu->degree_level == 'Diploma' ? 'selected' : '' }}>{{ __('messages.edu_diploma') }}</option>
                            <option value="Bachelor" {{ $edu->degree_level == 'Bachelor' ? 'selected' : '' }}>{{ __('messages.edu_bachelor') }}</option>
                            <option value="Higher Diploma" {{ $edu->degree_level == 'Higher Diploma' ? 'selected' : '' }}>{{ __('messages.edu_higher_diploma') }}</option>
                            <option value="Master" {{ $edu->degree_level == 'Master' ? 'selected' : '' }}>{{ __('messages.edu_master') }}</option>
                            <option value="PhD" {{ $edu->degree_level == 'PhD' ? 'selected' : '' }}>{{ __('messages.edu_phd') }}</option>
                        </select>
                    </div>
                    <div class="mb-3"><label>{{ __('messages.university') }}</label><input type="text" name="university" class="form-control" value="{{ $edu->university }}" required></div>
                    <div class="mb-3"><label>{{ __('messages.college') }}</label><input type="text" name="college" class="form-control" value="{{ $edu->college }}"></div>
                    <div class="mb-3"><label>{{ __('messages.department') }}</label><input type="text" name="department" class="form-control" value="{{ $edu->department }}"></div>
                    <div class="mb-3"><label>{{ __('messages.country') }}</label><input type="text" name="country" class="form-control" value="{{ $edu->country }}"></div>
                    <div class="mb-3">
                        <label>{{ __('messages.attachment') }}</label>
                        @if($edu->attachment_path) <small class="text-success d-block mb-1">يوجد مرفق حالي، ارفع ملف جديد لاستبداله</small> @endif
                        <input type="file" name="attachment" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
                </div>
            </form>
        </div>
    </div>
    @endforeach

    <!-- Edit Skill Modals -->
    @foreach($user->skills as $skill)
    <div class="modal fade" id="editSkillModal{{ $skill->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('profile.skill.update', $skill->id) }}" method="POST" class="modal-content" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">تعديل المهارة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><label>{{ __('messages.skill_name') }}</label><input type="text" name="name" class="form-control" value="{{ $skill->name }}" required></div>
                    <div class="mb-3">
                        <label>{{ __('messages.attachment') }}</label>
                        @if($skill->attachment_path) <small class="text-success d-block mb-1">يوجد مرفق حالي، ارفع ملف جديد لاستبداله</small> @endif
                        <input type="file" name="attachment" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
                </div>
            </form>
        </div>
    </div>
    @endforeach

    <!-- Edit Certificate Modals -->
    @foreach($user->certificates as $cert)
    <div class="modal fade" id="editCertificateModal{{ $cert->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('profile.certificate.update', $cert->id) }}" method="POST" class="modal-content" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">تعديل الشهادة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><label>{{ __('messages.certificate_name') }}</label><input type="text" name="name" class="form-control" value="{{ $cert->name }}" required></div>
                    <div class="mb-3"><label>{{ __('messages.country') }}</label><input type="text" name="country" class="form-control" value="{{ $cert->country }}"></div>
                    <div class="mb-3"><label>{{ __('messages.center_name') }}</label><input type="text" name="center_name" class="form-control" value="{{ $cert->center_name }}"></div>
                    <div class="mb-3">
                        <label>{{ __('messages.attachment') }}</label>
                        @if($cert->attachment_path) <small class="text-success d-block mb-1">يوجد مرفق حالي، ارفع ملف جديد لاستبداله</small> @endif
                        <input type="file" name="attachment" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
                </div>
            </form>
        </div>
    </div>
    @endforeach

@endsection