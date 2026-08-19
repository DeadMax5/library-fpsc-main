@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-danger"><i class="fas fa-microscope me-2"></i> {{ __('System Diagnostics') }}</h3>
        <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-right me-1"></i> Back to Library
        </a>
    </div>

    @if(isset($s3Error))
        <div class="alert alert-danger shadow-sm mb-4">
            <h5 class="fw-bold"><i class="fas fa-exclamation-triangle me-2"></i> Critical Storage Error</h5>
            <p class="mb-0">The system was unable to connect to AWS S3. This usually means your S3 credentials in <code>.env</code> are incorrect or the bucket is inaccessible.</p>
            <div class="mt-2 py-2 px-3 bg-white text-dark rounded border small font-monospace">
                Error Message: {{ $s3Error }}
            </div>
        </div>
    @endif

    <!-- System Configuration (Always Visible) -->
    <div class="card shadow-sm mb-4 border-primary">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-server me-2"></i> {{ __('System Configuration') }}</h5>
        </div>
        <div class="card-body bg-light">
            <div class="row">
                @foreach($configSnapshot as $key => $value)
                    <div class="col-md-3 mb-3">
                        <label class="fw-bold small text-muted text-uppercase">{{ str_replace('_', ' ', $key) }}</label>
                        <div class="p-2 bg-white border rounded text-break font-monospace fw-bold text-primary">
                            {{ $value }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- DB Integrity Issues -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-danger shadow-sm h-100">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-database me-2"></i> Data Integrity Check (Value "0" Issues)</h5>
                </div>
                <div class="card-body">
                    <h6>Audit Logs with Name "0"</h6>
                    @if($auditLogs->isEmpty())
                        <div class="alert alert-success">No Audit Logs found with name "0".</div>
                    @else
                        <ul class="list-group mb-3">
                            @foreach($auditLogs as $log)
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>ID: {{ $log->id }} | Action: {{ $log->action }}</span>
                                    <span class="badge bg-danger">User ID: {{ $log->user_id }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <h6>Books with Title/Author "0"</h6>
                    @if($problematicBooks->isEmpty())
                        <div class="alert alert-success">No Books found with Title or Author "0".</div>
                    @else
                        <ul class="list-group">
                            @foreach($problematicBooks as $b)
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>ID: {{ $b->id }} | Title: {{ $b->title }}</span>
                                    <span class="badge bg-danger">Author: {{ $b->author }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-info shadow-sm h-100">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> Explanation & Solution</h5>
                </div>
                <div class="card-body">
                    <p class="fw-bold">Why am I seeing "0"?</p>
                    <p>This usually happens when a database column expects a string but receives an empty value or a mismatching key (like <code>name</code> instead of <code>full_name</code>). Some DB drivers convert these to "0".</p>
                    <hr>
                    <p class="fw-bold">Fix Checklist:</p>
                    <ul>
                        <li>Ensure <code>full_name</code> is used in all user-related functions.</li>
                        <li>Update <code>DatabaseSeeder</code> (I have already corrected this in the code).</li>
                        <li>Avoid passing null values to non-nullable columns.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- S3 Verification -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-cloud me-2"></i> AWS S3 Live Connectivity Report (Last 50 Books)</h5>
            <form action="{{ route('admin.diagnostics.fix') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-warning btn-sm text-dark fw-bold">
                    <i class="fas fa-wrench me-1"></i> Fix Cover Permissions (Make Public)
                </button>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Book Title</th>
                            <th>Cover Status (S3)</th>
                            <th>PDF Status (S3)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($storageReport as $item)
                        <tr>
                            <td>{{ $item['id'] }}</td>
                            <td class="fw-bold">{{ $item['title'] }}</td>
                            <td>
                                @if($item['cover_exists'] === true)
                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Found on S3</span>
                                @elseif($item['cover_exists'] === false)
                                    <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> Missing</span>
                                @elseif($item['cover_exists'] === 'Error')
                                    <span class="badge bg-dark"><i class="fas fa-exclamation-circle me-1"></i> Connection Error</span>
                                @else
                                    <span class="badge bg-secondary">No Path Set</span>
                                @endif
                            </td>
                            <td>
                                @if($item['pdf_exists'] === true)
                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Found on S3</span>
                                @elseif($item['pdf_exists'] === false)
                                    <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> Missing</span>
                                @elseif($item['pdf_exists'] === 'Error')
                                    <span class="badge bg-dark"><i class="fas fa-exclamation-circle me-1"></i> Connection Error</span>
                                @else
                                    <span class="badge bg-secondary">No Path Set</span>
                                @endif
                            </td>
                            <td>
                                @if($item['cover_exists'] === true)
                                    <a href="{{ $item['cover_url'] }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-external-link-alt me-1"></i> View Cover
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
