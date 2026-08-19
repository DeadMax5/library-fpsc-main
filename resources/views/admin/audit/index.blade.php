@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Reusing Sidebar from Dashboard (Ideally this should be a component) -->
        <div class="col-md-12 p-4 bg-light">
            <h3 class="mb-4">{{ __('messages.system_audit_logs') }}</h3>
            
            <form action="" method="GET" class="row g-3 mb-4">
                <div class="col-md-3">
                    <input type="text" name="user_name" class="form-control" placeholder="{{ __('messages.search_user') }}" value="{{ request('user_name') }}">
                </div>
                <div class="col-md-3">
                    <input type="text" name="book_title" class="form-control" placeholder="{{ __('messages.search_book') }}" value="{{ request('book_title') }}">
                </div>
                <div class="col-md-2">
                    <select name="action" class="form-select">
                        <option value="">{{ __('messages.filter_by_action') }}</option>
                        <option value="LOGIN" {{ request('action') == 'LOGIN' ? 'selected' : '' }}>{{ __('messages.audit_action_LOGIN') }}</option>
                        <option value="LOGOUT" {{ request('action') == 'LOGOUT' ? 'selected' : '' }}>{{ __('messages.audit_action_LOGOUT') }}</option>
                        <option value="CREATE_BOOK" {{ request('action') == 'CREATE_BOOK' ? 'selected' : '' }}>{{ __('messages.audit_action_CREATE_BOOK') }}</option>
                        <option value="UPDATE_BOOK" {{ request('action') == 'UPDATE_BOOK' ? 'selected' : '' }}>{{ __('messages.audit_action_UPDATE_BOOK') }}</option>
                        <option value="DELETE_BOOK" {{ request('action') == 'DELETE_BOOK' ? 'selected' : '' }}>{{ __('messages.audit_action_DELETE_BOOK') }}</option>
                        <option value="CHANGE_STATUS_PUBLISHED" {{ request('action') == 'CHANGE_STATUS_PUBLISHED' ? 'selected' : '' }}>{{ __('messages.audit_action_CHANGE_STATUS_PUBLISHED') }}</option>
                        <option value="CHANGE_STATUS_IN_REVIEW" {{ request('action') == 'CHANGE_STATUS_IN_REVIEW' ? 'selected' : '' }}>{{ __('messages.audit_action_CHANGE_STATUS_IN_REVIEW') }}</option>
                        <option value="CHANGE_STATUS_REJECTED" {{ request('action') == 'CHANGE_STATUS_REJECTED' ? 'selected' : '' }}>{{ __('messages.audit_action_CHANGE_STATUS_REJECTED') }}</option>
                        <option value="CHANGE_STATUS_DRAFT" {{ request('action') == 'CHANGE_STATUS_DRAFT' ? 'selected' : '' }}>{{ __('messages.audit_action_CHANGE_STATUS_DRAFT') }}</option>
                        <option value="CREATE_USER" {{ request('action') == 'CREATE_USER' ? 'selected' : '' }}>{{ __('messages.audit_action_CREATE_USER') }}</option>
                        <option value="UPDATE_USER" {{ request('action') == 'UPDATE_USER' ? 'selected' : '' }}>{{ __('messages.audit_action_UPDATE_USER') }}</option>
                        <option value="DELETE_USER" {{ request('action') == 'DELETE_USER' ? 'selected' : '' }}>{{ __('messages.audit_action_DELETE_USER') }}</option>
                        <option value="CREATE_CATEGORY" {{ request('action') == 'CREATE_CATEGORY' ? 'selected' : '' }}>{{ __('messages.audit_action_CREATE_CATEGORY') }}</option>
                        <option value="UPDATE_CATEGORY" {{ request('action') == 'UPDATE_CATEGORY' ? 'selected' : '' }}>{{ __('messages.audit_action_UPDATE_CATEGORY') }}</option>
                        <option value="DELETE_CATEGORY" {{ request('action') == 'DELETE_CATEGORY' ? 'selected' : '' }}>{{ __('messages.audit_action_DELETE_CATEGORY') }}</option>
                        <option value="APPROVE_REQUEST" {{ request('action') == 'APPROVE_REQUEST' ? 'selected' : '' }}>{{ __('messages.audit_action_APPROVE_REQUEST') }}</option>
                        <option value="REJECT_REQUEST" {{ request('action') == 'REJECT_REQUEST' ? 'selected' : '' }}>{{ __('messages.audit_action_REJECT_REQUEST') }}</option>
                        <option value="UPDATE_REQUEST" {{ request('action') == 'UPDATE_REQUEST' ? 'selected' : '' }}>{{ __('messages.audit_action_UPDATE_REQUEST') }}</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_from" class="form-control" placeholder="{{ __('messages.date_from') }}" value="{{ request('date_from') }}" title="{{ __('messages.date_from') }}">
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_to" class="form-control" placeholder="{{ __('messages.date_to') }}" value="{{ request('date_to') }}" title="{{ __('messages.date_to') }}">
                </div>
                <div class="col-md-12 text-end">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> {{ __('messages.search_catalog') }}</button>
                    <a href="{{ route('admin.audit.index') }}" class="btn btn-secondary"><i class="bi bi-x-circle"></i> {{ __('messages.reset') }}</a>
                </div>
            </form>

            <div class="card shadow-sm">
                <div class="card-body">
                    <table class="table table-hover table-sm text-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>{{ __('messages.timestamp') }}</th>
                                <th>{{ __('messages.user_label') }}</th>
                                <th>{{ __('messages.actions') }}</th>
                                <th>{{ __('messages.target_book') }}</th>
                                <th>{{ __('messages.details') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $log)
                            <tr>
                                <td>{{ $log->created_at }}</td>
                                <td>
                                    @if($log->user)
                                        <span class="badge bg-info text-dark">{{ $log->user->full_name ?? $log->user->username }}</span>
                                    @elseif($log->user_name)
                                        <span class="badge bg-warning text-dark">{{ $log->user_name }} (Deleted)</span>
                                    @else
                                        <span class="badge bg-secondary">System/Guest</span>
                                    @endif
                                </td>
                                <td><code class="text-primary">{{ __('messages.audit_action_' . $log->action) }}</code></td>
                                <td>{{ $log->book->title ?? '-' }}</td>
                                <td style="max-width: 300px; word-wrap: break-word;">
                                    @if(!empty($log->metadata_json))

                                        <ul class="list-unstyled mb-0 small">
                                            @if(isset($log->metadata_json['old']) || isset($log->metadata_json['new']))
                                                <!-- Detailed Diff View -->
                                                @php 
                                                    $old = $log->metadata_json['old'] ?? [];
                                                    $new = $log->metadata_json['new'] ?? [];
                                                    // If 'new' is set but not 'old', it's likely a CREATE
                                                    // If 'old' is set but not 'new', it's likely a DELETE
                                                    // If both, it's UPDATE
                                                @endphp
                                                @if($log->action == 'CREATE_USER' || $log->action == 'CREATE_BOOK' || $log->action == 'CREATE_CATEGORY')
                                                    <li><strong class="text-success">{{ __('messages.created_with_values') }}:</strong></li>
                                                    @foreach($new as $k => $v)
                                                        @if(!is_array($v))
                                                            @php
                                                                // Smart Translation Logic
                                                                $k = trim($k);
                                                                $keyTrans = $k;
                                                                $candidates = [
                                                                    'messages.audit_key_' . $k,
                                                                    'messages.audit_key_' . strtolower($k),
                                                                    'messages.' . $k,
                                                                    'messages.' . strtolower($k),
                                                                ];
                                                                foreach ($candidates as $candidate) {
                                                                    $trans = __($candidate);
                                                                    if ($trans !== $candidate) {
                                                                        $keyTrans = $trans;
                                                                        break;
                                                                    }
                                                                }

                                                                // Format Date
                                                                $valDisplay = $v;
                                                                if (is_string($v) && (strpos($v, '-') !== false || strpos($v, ':') !== false)) {
                                                                    try {
                                                                        $date = \Carbon\Carbon::parse($v);
                                                                        if ($date->year > 1900) {
                                                                            $valDisplay = $date->format('Y-m-d H:i');
                                                                        }
                                                                    } catch (\Exception $e) {}
                                                                }
                                                            @endphp
                                                            <li><span class="text-secondary">{{ $keyTrans }}:</span> <span class="text-dark">{{ $valDisplay }}</span></li>
                                                        @endif
                                                    @endforeach
                                                @elseif($log->action == 'DELETE_USER' || $log->action == 'DELETE_BOOK' || $log->action == 'DELETE_CATEGORY')
                                                    <li><strong class="text-danger">{{ __('messages.deleted_values') }}:</strong></li>
                                                    @foreach($old as $k => $v)
                                                        @if(!is_array($v))
                                                             @php
                                                                // Smart Translation Logic
                                                                $k = trim($k);
                                                                $keyTrans = $k;
                                                                $candidates = [
                                                                    'messages.audit_key_' . $k,
                                                                    'messages.audit_key_' . strtolower($k),
                                                                    'messages.' . $k,
                                                                    'messages.' . strtolower($k),
                                                                ];
                                                                foreach ($candidates as $candidate) {
                                                                    $trans = __($candidate);
                                                                    if ($trans !== $candidate) {
                                                                        $keyTrans = $trans;
                                                                        break;
                                                                    }
                                                                }

                                                                // Format Date
                                                                $valDisplay = $v;
                                                                if (is_string($v) && (strpos($v, '-') !== false || strpos($v, ':') !== false)) {
                                                                    try {
                                                                        $date = \Carbon\Carbon::parse($v);
                                                                        if ($date->year > 1900) {
                                                                            $valDisplay = $date->format('Y-m-d H:i');
                                                                        }
                                                                    } catch (\Exception $e) {}
                                                                }
                                                            @endphp
                                                            <li><span class="text-secondary">{{ $keyTrans }}:</span> <span class="text-muted text-decoration-line-through">{{ $valDisplay }}</span></li>
                                                        @endif
                                                    @endforeach
                                                @else
                                                   <!-- Update -->
                                                   <li><strong class="text-primary">{{ __('messages.changes') }}:</strong></li>
                                                   @foreach($new as $k => $v)
                                                       @php
                                                            $oldVal = $old[$k] ?? '-';

                                                            // Smart Translation Logic
                                                            $k = trim($k); // Remove potential whitespace
                                                            $keyTrans = $k;
                                                            
                                                            // Construct candidate keys
                                                            $candidates = [
                                                                'messages.audit_key_' . $k,
                                                                'messages.audit_key_' . strtolower($k),
                                                                'messages.' . $k,
                                                                'messages.' . strtolower($k),
                                                            ];
                                                            
                                                            foreach ($candidates as $candidate) {
                                                                $trans = __($candidate);
                                                                if ($trans !== $candidate) {
                                                                    $keyTrans = $trans;
                                                                    break;
                                                                }
                                                            }

                                                            // Format New Value
                                                            $newValDisplay = is_array($v) ? 'Array' : $v;
                                                            if (is_string($newValDisplay) && (strpos($newValDisplay, '-') !== false || strpos($newValDisplay, ':') !== false)) {
                                                                try {
                                                                    $d = \Carbon\Carbon::parse($newValDisplay);
                                                                    if ($d->year > 1900) $newValDisplay = $d->format('Y-m-d H:i');
                                                                } catch (\Exception $e) {}
                                                            }

                                                            // Format Old Value
                                                            $oldValDisplay = is_array($oldVal) ? 'Array' : $oldVal;
                                                            if (is_string($oldValDisplay) && (strpos($oldValDisplay, '-') !== false || strpos($oldValDisplay, ':') !== false)) {
                                                                try {
                                                                    $d = \Carbon\Carbon::parse($oldValDisplay);
                                                                    if ($d->year > 1900) $oldValDisplay = $d->format('Y-m-d H:i');
                                                                } catch (\Exception $e) {}
                                                            }
                                                       @endphp
                                                       <li>
                                                           <span class="text-secondary">{{ $keyTrans }}:</span> 
                                                           <span class="text-danger">{{ $oldValDisplay }}</span> 
                                                           <i class="fas fa-arrow-right text-muted mx-1" style="font-size: 0.8em;"></i> 
                                                           <span class="text-success">{{ $newValDisplay }}</span>
                                                       </li>
                                                   @endforeach
                                                @endif

                                                <!-- Show other metadata keys if any -->
                                                @foreach($log->metadata_json as $key => $value)
                                                    @if($key !== 'old' && $key !== 'new')
                                                        <li><strong class="text-secondary">{{ $key }}:</strong> {{ is_array($value) ? json_encode($value) : $value }}</li>
                                                    @endif
                                                @endforeach

                                            @else
                                                <!-- Fallback for legacy generic metadata -->
                                                @foreach($log->metadata_json as $key => $value)
                                                    <li>
                                                        <strong class="text-secondary">{{ __('messages.audit_key_' . $key) }}:</strong>
                                                        <span class="text-dark">
                                                            @if($key === 'old_status')
                                                                {{ __('messages.audit_val_' . $value) }}
                                                            @elseif($key === 'comment')
                                                                {{ __('messages.audit_cmt_' . str_replace(' ', '_', $value)) !== 'messages.audit_cmt_' . str_replace(' ', '_', $value) ? __('messages.audit_cmt_' . str_replace(' ', '_', $value)) : $value }}
                                                            @elseif(in_array($key, ['user_id', 'target_user_id', 'created_by', 'updated_by']))
                                                                @php $u = \App\Models\User::find($value); @endphp
                                                                {{ $u ? $u->full_name : 'User #'.$value }}
                                                            @elseif(in_array($key, ['book_id', 'target_book_id']))
                                                                @php $b = \App\Models\Book::find($value); @endphp
                                                                {{ $b ? $b->title : 'Book #'.$value }}
                                                            @elseif(is_array($value))
                                                                {{ json_encode($value, JSON_UNESCAPED_UNICODE) }}
                                                            @else
                                                                {{ $value }}
                                                            @endif
                                                        </span>
                                                    </li>
                                                @endforeach
                                            @endif
                                        </ul>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
