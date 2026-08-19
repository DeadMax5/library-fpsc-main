@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">التنبيهات</h3>

    <!-- Search & Filter Form -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-body bg-light">
            <form action="{{ route('notifications.index') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label text-muted small">{{ __('messages.search') }}</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="{{ __('messages.search_notifications') }}" value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-muted small">{{ __('messages.status') }}</label>
                    <select name="status" class="form-select">
                        <option value="">{{ __('messages.all') }}</option>
                        <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>{{ __('messages.read') }}</option>
                        <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}>{{ __('messages.unread') }}</option>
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
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 me-2"><i class="fas fa-filter"></i> {{ __('messages.filter') }}</button>
                    <a href="{{ route('notifications.index') }}" class="btn btn-secondary" title="{{ __('messages.reset') }}"><i class="fas fa-undo"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="list-group shadow-sm mb-4">
        @forelse($notifications as $notification)
            <div class="list-group-item list-group-item-action py-3 {{ $notification->read_at ? '' : 'bg-light border-start border-4 border-primary' }}">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">
                        @if(isset($notification->data['status']))
                            @if($notification->data['status'] == 'APPROVED')
                                <i class="fas fa-check-circle text-success me-2"></i>
                            @else
                                <i class="fas fa-times-circle text-danger me-2"></i>
                            @endif
                        @else
                            <i class="fas fa-info-circle text-primary me-2"></i>
                        @endif
                        {{ $notification->data['message'] ?? 'New Notification' }}
                    </h5>
                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                </div>
                
                @if(isset($notification->data['admin_note']))
                    <p class="mb-1 mt-2 text-muted fst-italic border-start border-3 ps-3">
                        "{{ $notification->data['admin_note'] }}"
                    </p>
                @endif

                @if(isset($notification->data['type']) && $notification->data['type'] == 'DOWNLOAD')
                   <small>Book: {{ $notification->data['book_title'] ?? '' }}</small>
                @endif
                
                <div class="mt-2 text-end">
                     <a href="{{ route('requests.show', $notification->data['request_id']) }}" class="btn btn-sm btn-outline-primary stretched-link">عرض الطلب</a>
                </div>
            </div>
        @empty
            <div class="list-group-item text-center py-5 text-muted">
                <i class="fas fa-bell-slash fa-2x mb-3 d-block"></i>
                {{ __('messages.no_notifications_found') }}
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
