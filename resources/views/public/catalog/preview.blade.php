@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar: Page List -->
        <div class="col-md-2 bg-light border-end vh-100 overflow-auto">
            <h5 class="pt-3">{{ __('messages.pages_count') }} ({{ count($signedUrls) }})</h5>
            <small class="text-muted">{{ __('messages.viewing_percentage', ['percent' => 5, 'total' => $book->total_pages]) }}</small>
            <hr>
            <ul class="nav flex-column">
                @foreach($signedUrls as $page => $url)
                    <li class="nav-item mb-2">
                        <a href="#page-{{ $page }}" class="nav-link btn btn-outline-secondary text-start">
                            {{ __('messages.page_label') }} {{ $page }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        
        <!-- Main Viewer AREA -->
        <div class="col-md-10 text-center bg-dark p-4 overflow-auto vh-100">
            @foreach($signedUrls as $page => $url)
                <div id="page-{{ $page }}" class="mb-5 position-relative d-inline-block" style="width: 100%; max-width: 900px;">
                    <!-- The page is loaded as a standalone PDF in an iframe -->
                    <div class="card shadow-lg">
                        <div class="card-header bg-secondary text-white d-flex justify-content-between">
                            <span>{{ __('messages.page_label') }} {{ $page }}</span>
                            <small>{{ __('messages.protected_content') }}</small>
                        </div>
                        <div class="card-body p-0">
                            <!-- Using object or iframe to render PDF stream -->
                            <iframe src="{{ $url }}#toolbar=0&navpanes=0&scrollbar=0" 
                                    width="100%" 
                                    height="1100px" 
                                    style="border: none;">
                            </iframe>
                        </div>
                    </div>
                </div>
                <hr class="border-secondary">
            @endforeach
        </div>
    </div>
</div>
@endsection
