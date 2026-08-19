@extends('layouts.app')

@section('content')
    <div class="row mb-4">
        <div class="col-md-6">
            <h2><i class="fas fa-users-cog me-2"></i> {{ __('messages.user_management') }}</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle me-1"></i> {{ __('messages.add_new_user') }}
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <!-- Search -->
            <form action="{{ route('admin.users.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control"
                        placeholder="{{ __('messages.search_users_placeholder') }}" value="{{ request('search') }}">
                    <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>

                            <th>{{ __('messages.full_name') }}</th>
                            <th>{{ __('messages.username') }}</th>
                            <th>{{ __('messages.email_address') }}</th>
                            <th>{{ __('messages.role') }}</th>
                            <th>{{ __('messages.status') }}</th>
                            <th>{{ __('messages.registered_at') }}</th>
                            <th class="text-center">{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2"
                                            style="width: 35px; height: 35px; overflow: hidden; padding: 0 !important;">
                                            @if($user->profile_photo_path)
                                                @if(config('filesystems.disks.s3.bucket'))
                                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($user->profile_photo_path, now()->addMinutes(60)) }}" alt="User Image" style="width: 100%; height: 100%; object-fit: cover;">
                                                @else
                                                    <i class="fas fa-user text-secondary"></i>
                                                @endif
                                            @else
                                                <i class="fas fa-user text-secondary"></i>
                                            @endif
                                        </div>
                                        <strong>{{ $user->full_name }}</strong>
                                    </div>
                                </td>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @foreach($user->roles as $role)
                                        @if(strtolower($role->name) !== 'user')
                                            @php
                                                $roleName = $role->name;
                                                if ($roleName == 'Student')
                                                    $roleName = 'طالب';
                                                elseif ($roleName == 'Admin')
                                                    $roleName = 'مدير';
                                                elseif ($roleName == 'Library Admin')
                                                    $roleName = 'مدير المكتبة';
                                            @endphp
                                            <span class="badge bg-info text-dark">{{ $roleName }}</span>
                                        @endif
                                    @endforeach
                                    @if($user->is_admin)
                                        <span class="badge bg-danger">Super Admin</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->status == 'active')
                                        <span class="badge bg-success">{{ __('messages.active') ?? 'Active' }}</span>
                                    @elseif($user->status == 'pending')
                                        <span class="badge bg-warning text-dark">{{ __('messages.pending') ?? 'Pending' }}</span>
                                    @elseif($user->status == 'blocked')
                                        <span class="badge bg-danger">{{ __('messages.blocked') ?? 'Blocked' }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $user->status }}</span>
                                    @endif
                                </td>
                                <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                <td class="text-center">
                                    @if($user->id !== 1)
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-warning"
                                                title="{{ __('messages.edit_user') }}">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                                class="d-inline delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger"
                                                    title="{{ __('messages.delete') }}">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-muted"><small>{{ __('messages.system_user') }}</small></span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>
@endsection