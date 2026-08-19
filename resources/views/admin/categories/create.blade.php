@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create New Category</h2>
    <div class="card shadow-sm mt-3" style="max-width: 600px;">
        <div class="card-body">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>التصنيف رئيسي</label>
                    <select name="parent_id" class="form-select">
                       
                        @foreach($parentCategories as $parent)
                            <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>تصنيف فرعي</label>
                    <input type="text" name="name" class="form-control" required autofocus>
                </div>
                <div class="form-check mb-3">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" checked>
                    <label class="form-check-label" for="is_active">نشط</label>
                </div>
                
                <button type="submit" class="btn btn-success">حفظ </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">الغاء</a>
            </form>
        </div>
    </div>
</div>
@endsection
