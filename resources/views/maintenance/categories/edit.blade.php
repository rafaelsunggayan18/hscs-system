@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h2><i class="bi bi-pencil-square"></i> Edit Category</h2>

    @if ($errors->any())
        <div class="alert alert-danger mt-2">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('maintenance.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Category Name</label>
            <input type="text" name="name" class="form-control" 
                   value="{{ old('name', $category->name) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-circle-fill"></i> Update Category
        </button>
        <a href="{{ route('maintenance.categories.index') }}" class="btn btn-secondary">
            <i class="bi bi-x-circle-fill"></i> Cancel
        </a>
    </form>
</div>
@endsection