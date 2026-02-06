@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h2><i class="bi bi-plus-circle"></i> Add Category</h2>

    @if ($errors->any())
        <div class="alert alert-danger mt-2">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('maintenance.categories.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Category Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter category name" required>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-save-fill"></i> Save Category
        </button>
        <a href="{{ route('maintenance.categories.index') }}" class="btn btn-secondary">
            <i class="bi bi-x-circle-fill"></i> Cancel
        </a>
    </form>
</div>
@endsection