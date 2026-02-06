@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h2><i class="bi bi-tags"></i> Category Maintenance</h2>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <a href="{{ route('maintenance.categories.create') }}" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Add Category
    </a>

    <table class="table table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th style="width: 80px;" class="text-center">ID</th>
                <th class="text-center">Name</th>
                <th style="width: 240px;">Actions</th> <!-- widened for full button text -->
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td class="text-center">{{ $category->id }}</td>
                <td class="text-center">
                    <span class="badge bg-info text-dark px-3 py-2">
                        {{ $category->name }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('maintenance.categories.edit', $category->id) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <form action="{{ route('maintenance.categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete category?')">
                            <i class="bi bi-trash-fill"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-center">No categories found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $categories->links() }}
</div>
@endsection