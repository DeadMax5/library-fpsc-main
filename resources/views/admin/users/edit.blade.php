@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0"><i class="fas fa-user-edit me-2 text-warning"></i> {{ __('messages.edit_user') }}</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.full_name') }} <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control" required value="{{ old('full_name', $user->full_name) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.username') }} <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control" required value="{{ old('username', $user->username) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.email_address') }} <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required value="{{ old('email', $user->email) }}">
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.phone_number') }}</label>
                            <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $user->phone_number) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.status') ?? 'Status' }} <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>{{ __('messages.active') ?? 'Active' }}</option>
                                <option value="pending" {{ $user->status == 'pending' ? 'selected' : '' }}>{{ __('messages.pending') ?? 'Pending' }}</option>
                                <option value="blocked" {{ $user->status == 'blocked' ? 'selected' : '' }}>{{ __('messages.blocked') ?? 'Blocked' }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.education_level') }}</label>
                            <select name="education_level" class="form-select">
                                <option value="">{{ __('messages.select_education_level') }}</option>
                                <option value="Diploma" {{ old('education_level', $user->education_level) == 'Diploma' ? 'selected' : '' }}>{{ __('messages.edu_diploma') }}</option>
                                <option value="Bachelor" {{ old('education_level', $user->education_level) == 'Bachelor' ? 'selected' : '' }}>{{ __('messages.edu_bachelor') }}</option>
                                <option value="Higher Diploma" {{ old('education_level', $user->education_level) == 'Higher Diploma' ? 'selected' : '' }}>{{ __('messages.edu_higher_diploma') }}</option>
                                <option value="Master" {{ old('education_level', $user->education_level) == 'Master' ? 'selected' : '' }}>{{ __('messages.edu_master') }}</option>
                                <option value="PhD" {{ old('education_level', $user->education_level) == 'PhD' ? 'selected' : '' }}>{{ __('messages.edu_phd') }}</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.age_group') }}</label>
                            <select name="age_group" class="form-select">
                                <option value="">{{ __('messages.select_age_group') }}</option>
                                <option value="20-29" {{ old('age_group', $user->age_group) == '20-29' ? 'selected' : '' }}>20-29</option>
                                <option value="30-39" {{ old('age_group', $user->age_group) == '30-39' ? 'selected' : '' }}>30-39</option>
                                <option value="40-49" {{ old('age_group', $user->age_group) == '40-49' ? 'selected' : '' }}>40-49</option>
                                <option value="50-59" {{ old('age_group', $user->age_group) == '50-59' ? 'selected' : '' }}>50-59</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.password') }} ({{ __('messages.password_leave_blank') }})</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('messages.confirm_password') }}</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('messages.role') }} <span class="text-danger">*</span></label>
                        <select name="role_id" class="form-select" required>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ $user->roles->contains($role->id) ? 'selected' : '' }}>{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_admin" name="is_admin" value="1" {{ $user->is_admin ? 'checked' : '' }}>
                        <label class="form-check-label text-danger" for="is_admin">{{ __('messages.grant_super_admin') }}</label>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning btn-lg">{{ __('messages.save_user') }}</button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
