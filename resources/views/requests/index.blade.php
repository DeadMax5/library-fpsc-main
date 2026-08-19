@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="mb-3">{{ __('messages.requests_center') }}</h3>
        </div>
    </div>

    <div class="row">
        <!-- Requests List Column -->
        <div class="col-12">
            <!-- Filter Form -->
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-body bg-light">
                    <form action="{{ route('requests.index') }}" method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label text-muted small">{{ __('messages.search') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                                <input type="text" name="search" class="form-control" placeholder="{{ __('messages.search_requests') }}" value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-muted small">{{ __('messages.status') }}</label>
                            <select name="status" class="form-select">
                                <option value="">{{ __('messages.all') }}</option>
                                <option value="PENDING" {{ request('status') == 'PENDING' ? 'selected' : '' }}>{{ __('messages.pending') }}</option>
                                <option value="APPROVED" {{ request('status') == 'APPROVED' ? 'selected' : '' }}>{{ __('messages.approved') }}</option>
                                <option value="REJECTED" {{ request('status') == 'REJECTED' ? 'selected' : '' }}>{{ __('messages.rejected') }}</option>
                                <option value="DONE" {{ request('status') == 'DONE' ? 'selected' : '' }}>{{ __('messages.status_done') }}</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-muted small">{{ __('messages.type') }}</label>
                            <select name="type" class="form-select">
                                <option value="">{{ __('messages.all') }}</option>
                                <option value="DOWNLOAD" {{ request('type') == 'DOWNLOAD' ? 'selected' : '' }}>DOWNLOAD</option>
                                <option value="PRINT" {{ request('type') == 'PRINT' ? 'selected' : '' }}>PRINT</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-muted small">{{ __('messages.date_from') }}</label>
                            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-muted small">{{ __('messages.date_to') }}</label>
                            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i> {{ __('messages.requests_log') }}</h5>
                    <div>
                        <a href="{{ route('requests.index') }}" class="btn btn-sm btn-outline-secondary me-2"><i class="fas fa-undo"></i> {{ __('messages.reset') }}</a>
                        @if(auth()->user()->hasRole('Student'))
                            <span class="badge bg-primary">{{ __('messages.my_requests') }}</span>
                        @else
                            <span class="badge bg-danger">{{ __('messages.all_student_requests') }}</span>
                        @endif
                    </div>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>{{ __('messages.book') }}</th>
                                <th>{{ __('messages.type') }}</th>
                                <th>{{ __('messages.status') }}</th>
                                <th>{{ __('messages.date') }}</th>
                                <th class="text-end">{{ __('messages.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($requests as $req)
                            <tr>
                                <td class="align-middle">
                                    <div class="fw-bold">{{ $req->book->title }}</div>
                                    @if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Library Admin'))
                                        <small class="text-muted"><i class="fas fa-user"></i> {{ $req->user->full_name }}</small>
                                    @endif
                                </td>
                                <td class="align-middle"><span class="badge bg-secondary">{{ $req->type }}</span></td>
                                <td class="align-middle">
                                    @if($req->status == 'PENDING')
                                        <span class="badge bg-warning text-dark">{{ __('messages.pending') }}</span>
                                    @elseif($req->status == 'APPROVED')
                                        <span class="badge bg-success">{{ __('messages.approved') }}</span>
                                    @elseif($req->status == 'REJECTED')
                                        <span class="badge bg-danger">{{ __('messages.rejected') }}</span>
                                    @elseif($req->status == 'DONE')
                                        <span class="badge bg-secondary">{{ __('messages.status_done') }}</span>
                                    @endif
                                </td>
                                <td class="align-middle">{{ $req->created_at->format('Y-m-d') }}</td>
                                <td class="text-end align-middle">
                                    <a href="{{ route('requests.show', $req->id) }}" class="btn btn-sm btn-primary" title="التفاصيل/المحادثة">
                                        <i class="fas fa-comments"></i> 
                                    </a>
                                    @if($req->status == 'APPROVED' && $req->type == 'DOWNLOAD')
                                        <a href="{{ route('book.download', $req->book->hashId()) }}" class="btn btn-sm btn-success ms-1" title="تحميل المرفق">
                                            <i class="fas fa-download"></i> تحميل
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">{{ __('messages.no_requests') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white">
                    {{ $requests->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
