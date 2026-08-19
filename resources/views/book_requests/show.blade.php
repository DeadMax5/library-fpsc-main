@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Request Details Sidebar -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">{{ __('messages.request_details') }}</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $bookRequest->book->title }}</h5>
                    <p class="text-muted mb-1">{{ __('messages.user_label') }}: {{ $bookRequest->user->full_name }}</p>
                    <p class="text-muted mb-1">{{ __('messages.type') }}: <span class="badge bg-secondary">{{ $bookRequest->type }}</span></p>
                    <p class="text-muted mb-3">{{ __('messages.date') }}: {{ $bookRequest->created_at->isoFormat('Y-MM-DD HH:mm') }}</p>
                    
                    <hr>
                    <h6>{{ __('messages.current_status') }}:</h6>
                    @if($bookRequest->status == 'PENDING')
                        <span class="badge bg-warning text-dark">{{ __('messages.pending') }}</span>
                    @elseif(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Library Admin'))
                        @if($bookRequest->status == 'APPROVED')
                             <span class="badge bg-success">{{ __('messages.approved') }}</span>
                        @elseif($bookRequest->status == 'REJECTED')
                             <span class="badge bg-danger">{{ __('messages.rejected') }}</span>
                        @elseif($bookRequest->status == 'DONE')
                             <span class="badge bg-secondary">{{ __('messages.status_done') }}</span>
                        @endif
                    @else
                        @if($bookRequest->status == 'APPROVED')
                             <span class="badge bg-success">{{ __('messages.approved') }}</span>
                        @elseif($bookRequest->status == 'REJECTED')
                             <span class="badge bg-danger">{{ __('messages.rejected') }}</span>
                        @elseif($bookRequest->status == 'DONE')
                             <span class="badge bg-secondary">{{ __('messages.status_done') }}</span>
                        @endif
                    @endif

                    @if($bookRequest->user_note)
                        <div class="alert alert-light mt-3 border">
                            <strong>{{ __('messages.student_note') }}:</strong><br>
                            {{ $bookRequest->user_note }}
                        </div>
                    @endif

                    <!-- Admin Actions (Only for Admin) -->
                    @if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Library Admin'))
                        <hr>
                        <h6>{{ __('messages.update_status') }}:</h6>
                        <form action="{{ route('requests.update', $bookRequest->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-2">
                                <button name="status" value="APPROVED" class="btn btn-success w-100 mb-2">{{ __('messages.approve_download') }}</button>
                                <button name="status" value="REJECTED" class="btn btn-danger w-100 mb-2">{{ __('messages.reject_download') }}</button>
                                <button name="status" value="DONE" class="btn btn-secondary w-100">{{ __('messages.mark_done') }}</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="col-md-8">
            <div class="card shadow-sm" style="height: 600px;">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ __('messages.conversation') }}</h5>
                    <span class="text-muted small">{{ __('messages.user_label') }}: {{ $bookRequest->user->full_name }}</span>
                </div>
                
                <!-- Messages List -->
                <div class="card-body overflow-auto" style="flex: 1; background-color: #f8f9fa;">
                    @foreach($bookRequest->messages as $msg)
                        @php
                            $isMe = $msg->user_id == auth()->id();
                        @endphp
                        <div class="d-flex {{ $isMe ? 'justify-content-end' : 'justify-content-start' }} mb-3">
                            <div class="card border-0 shadow-sm {{ $isMe ? 'bg-primary text-white' : 'bg-white' }}" style="max-width: 75%;">
                                <div class="card-body p-2 px-3">
                                    <p class="mb-1">{{ $msg->message }}</p>
                                    
                                    @if($msg->attachment_path)
                                        <div class="mt-2 pt-2 border-top {{ $isMe ? 'border-white-50' : '' }}">
                                            <a href="{{ Storage::url($msg->attachment_path) }}" target="_blank" class="text-decoration-none {{ $isMe ? 'text-white' : 'text-primary' }}">
                                                <i class="fas fa-paperclip"></i> {{ __('messages.attachment_link') }}
                                            </a>
                                        </div>
                                    @endif

                                    <small class="{{ $isMe ? 'text-white-50' : 'text-muted' }}" style="font-size: 0.75rem;">
                                        {{ $msg->sender->full_name }} • {{ $msg->created_at->format('H:i') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    
                    @if($bookRequest->messages->isEmpty())
                        <div class="text-center text-muted mt-5">
                            <i class="fas fa-comments fa-2x mb-2"></i>
                            <p>{{ __('messages.no_messages_start') }}</p>
                        </div>
                    @endif
                </div>

                <!-- Message Input -->
                <div class="card-footer bg-white">
                    <form action="{{ route('requests.message', $bookRequest->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="input-group mb-2">
                            <input type="text" name="message" class="form-control" placeholder="{{ __('messages.write_message_placeholder') }}" required autocomplete="off">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                        
                        @if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Library Admin'))
                        <div class="input-group input-group-sm">
                            <label class="input-group-text bg-light border-0" for="attachment"><i class="fas fa-paperclip"></i></label>
                            <input type="file" class="form-control form-control-sm border-0 bg-light" id="attachment" name="attachment">
                        </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
