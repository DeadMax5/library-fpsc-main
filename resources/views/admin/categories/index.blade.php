@extends('layouts.app')

@section('content')
    <div class="container category-manager">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>{{ __('messages.categories_management') }}</h2>
            <a href="{{ route('admin.categories.create') }}"
                class="btn btn-primary">{{ __('messages.add_new_category') }}</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="alert alert-light border mb-3">
                    <i class="fas fa-arrows-alt me-2 text-primary"></i>
                    اسحب التصنيف لترتيبه أو ضعه داخل تصنيف رئيسي ليصبح تصنيفًا فرعيًا.
                </div>
                <div id="category-status" class="alert d-none" role="status"></div>
                <ul class="category-list" data-parent-id="">
                    @forelse($categories as $category)
                        @include('admin.categories._item', ['category' => $category, 'depth' => 0])
                    @empty
                        <li class="text-center text-muted py-4">لا توجد تصنيفات بعد.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .category-list { list-style: none; margin: 0; padding: 0; min-height: 0; }
        .category-list:empty { min-height: 2.75rem; }
        .category-list .category-list { margin: .45rem 1.5rem .45rem 0; padding: .3rem 1rem .3rem 0; border-right: 2px solid #dce4ec; }
        .category-list[data-parent-id=""] > .category-item + .category-item { margin-top: .8rem; }
        .category-list[data-parent-id]:not([data-parent-id=""]) > .category-item + .category-item { margin-top: .3rem; }
        .category-row { display: flex; align-items: center; gap: .75rem; padding: .7rem .85rem; margin: 0; background: #fff; border: 1px solid #e9ecef; border-radius: .35rem; }
        .category-row:hover { border-color: #86b7fe; }
        .category-handle { cursor: grab; color: #81909e; width: 1.25rem; text-align: center; transition: color .15s ease; }
        .category-row:hover .category-handle { color: #0d6efd; }
        .sortable-ghost .category-row { opacity: .45; background: #e7f1ff; }
        .main-category-row { background: #f8fbff; border-right: 4px solid #0d6efd; }
        .subcategory-row { background: linear-gradient(90deg, #fff 0%, #f7f9fb 100%); border: 1px solid #e1e7ed; border-right: 3px solid #8da0b2; border-radius: .25rem; padding-top: .5rem; padding-bottom: .5rem; box-shadow: inset 0 -1px 0 rgba(141, 160, 178, .12); }
        .subcategory-row .category-name { font-size: .92rem; font-weight: 500; color: #52606d; }
        .subcategory-icon { margin-left: .35rem; color: #6f8498; font-size: .72rem; transform: rotate(90deg); }
        .subcategory-badge { flex: 0 0 auto; padding: .16rem .5rem; border: 1px solid #c8d4df; border-radius: 999px; color: #607386; background: #eef3f7; font-size: .7rem; font-weight: 700; }
        .category-name { flex: 1; font-weight: 700; }
        .category-meta { color: #6c757d; font-size: .85rem; }
        .category-actions { display: flex; gap: .35rem; }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('vendor/sortablejs/Sortable.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const root = document.querySelector('.category-manager');
            const status = document.getElementById('category-status');
            if (!root || !window.Sortable) return;

            root.querySelectorAll('.category-list').forEach(function (list) {
                new Sortable(list, {
                    group: 'categories',
                    animation: 150,
                    handle: '.category-handle',
                    draggable: '.category-item',
                    fallbackOnBody: true,
                    onEnd: saveOrder
                });
            });

            function collectItems(list, parentId) {
                const items = [];
                Array.from(list.children).filter(function (item) {
                    return item.classList.contains('category-item');
                }).forEach(function (item, position) {
                    items.push({ id: Number(item.dataset.id), parent_id: parentId || null, position: position });
                    const children = Array.from(item.children).find(function (child) {
                        return child.classList && child.classList.contains('category-list');
                    });
                    if (children) items.push(...collectItems(children, Number(item.dataset.id)));
                });
                return items;
            }

            function saveOrder() {
                status.className = 'alert alert-info';
                status.textContent = 'جاري حفظ الترتيب...';
                fetch('{{ route('admin.categories.reorder') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ items: collectItems(root.querySelector('.category-list'), null) })
                }).then(function (response) {
                    if (!response.ok) throw new Error('save-failed');
                    return response.json();
                }).then(function (data) {
                    status.className = 'alert alert-success';
                    status.textContent = data.message;
                }).catch(function () {
                    status.className = 'alert alert-danger';
                    status.textContent = 'تعذر حفظ الترتيب، يرجى تحديث الصفحة والمحاولة مرة أخرى.';
                });
            }
        });
    </script>
@endpush