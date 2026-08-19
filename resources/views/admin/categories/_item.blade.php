<li class="category-item" data-id="{{ $category->id }}">
    <div class="category-row {{ $depth > 0 ? 'subcategory-row' : 'main-category-row' }}">
        <span class="category-handle" title="سحب لإعادة الترتيب"><i class="fas fa-grip-vertical"></i></span>
        <span class="category-name">
            @if($depth > 0)<i class="fas fa-level-down-alt subcategory-icon"></i>@endif
            {{ $category->name }}
        </span>
        @if($depth > 0)
            <span class="subcategory-badge">فرعي</span>
        @endif
        <span class="category-meta">{{ __('messages.books_count') }}: {{ $category->books_count }}</span>
        <div class="category-actions">
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-warning" title="{{ __('messages.edit') }}"><i class="fas fa-edit"></i></a>
            @if($category->books_count == 0)
                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="delete-form">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" title="{{ __('messages.delete') }}"><i class="fas fa-trash"></i></button>
                </form>
            @else
                <button class="btn btn-sm btn-secondary" disabled title="{{ __('messages.cannot_delete_category') }}"><i class="fas fa-trash"></i></button>
            @endif
        </div>
    </div>
    <ul class="category-list" data-parent-id="{{ $category->id }}">
        @foreach($category->children as $child)
                @include('admin.categories._item', ['category' => $child, 'depth' => $depth + 1])
        @endforeach
    </ul>
</li>