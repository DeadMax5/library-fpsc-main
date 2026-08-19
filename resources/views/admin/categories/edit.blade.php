@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Category</h2>
    <div class="card shadow-sm mt-3" style="max-width: 600px;">
        <div class="card-body">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label>اسم التصنيف</label>
                    <input type="text" name="name" class="form-control" value="{{ $category->name }}" required>
                </div>
                
                <button type="submit" class="btn btn-warning">تحديث</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">الغاء</a>
            </form>
        </div>
    </div>
</div>
@endsection
