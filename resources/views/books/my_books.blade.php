@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h3 class="mb-0">{{ __('messages.my_books') ?? 'كتبي المرفوعة' }}</h3>
            <a href="{{ route('books.upload') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle me-2"></i> {{ __('messages.upload_new_book') ?? 'رفع كتاب جديد' }}
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            @if(session('success'))
                <div class="alert alert-success m-3">
                    {{ session('success') }}
                </div>
            @endif
             @if(session('error'))
                <div class="alert alert-danger m-3">
                    {{ session('error') }}
                </div>
            @endif

            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">{{ __('messages.book_title') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.upload_date') }}</th>
                        <th class="text-end pe-4">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                    <tr>
                        <td class="ps-4 align-middle">
                            <div class="fw-bold">{{ $book->title }}</div>
                            <small class="text-muted">{{ $book->author }}</small>
                        </td>
                        <td class="align-middle">
                            @if($book->publish_status == 'DRAFT')
                                <span class="badge bg-secondary">{{ __('messages.status_draft') }}</span>
                            @elseif($book->publish_status == 'IN_REVIEW')
                                <span class="badge bg-warning text-dark">{{ __('messages.status_in_review') }}</span>
                            @elseif($book->publish_status == 'PUBLISHED')
                                <span class="badge bg-success">{{ __('messages.status_published') }}</span>
                            @elseif($book->publish_status == 'REJECTED')
                                <span class="badge bg-danger">{{ __('messages.status_rejected') }}</span>
                            @endif
                        </td>
                        <td class="align-middle">{{ $book->created_at->format('Y-m-d') }}</td>
                        <td class="text-end pe-4 align-middle">
                            @if($book->publish_status !== 'PUBLISHED')
                                <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="fas fa-edit"></i> {{ __('messages.edit') }}
                                </a>
                                <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i> {{ __('messages.delete') }}
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('book.show', $book->hash_id ?? $book->id) }}" class="btn btn-sm btn-info text-white">
                                    <i class="fas fa-eye"></i> {{ __('messages.view') ?? 'عرض' }}
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="fas fa-book-open fa-3x mb-3 d-block"></i>
                            {{ __('messages.no_books_uploaded') ?? 'لم تقم برفع أي كتب بعد.' }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $books->links() }}
        </div>
    </div>
</div>
@endsection
