@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h2><i class="bi bi-people-fill"></i> User Maintenance</h2>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <a href="{{ route('maintenance.users.create') }}" class="btn btn-primary mb-3">
        <i class="bi bi-person-plus-fill"></i> Add User
    </a>

    <table class="table table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Last</th>
                <th>First</th>
                <th>MI</th>
                <th>Prefix</th>
                <th>Address</th>
                <th>Sex</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->lastname }}</td>
                <td>{{ $user->firstname }}</td>
                <td>{{ $user->middle_initial }}</td>
                <td>{{ $user->prefix }}</td>
                <td>{{ $user->address }}</td>
                <td>{{ $user->sex }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <span class="badge bg-info">{{ ucfirst($user->role) }}</span>
                </td>
                <td>
                    <a href="{{ route('maintenance.users.edit', $user->id) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <form action="{{ route('maintenance.users.destroy', $user->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete user?')">
                            <i class="bi bi-trash-fill"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="10" class="text-center">No users found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $users->links() }}
</div>
@endsection