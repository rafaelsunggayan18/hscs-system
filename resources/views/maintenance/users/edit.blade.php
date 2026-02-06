@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h2><i class="bi bi-pencil-square"></i> Edit User</h2>

    @if ($errors->any())
        <div class="alert alert-danger mt-2">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('maintenance.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Name Row -->
        <div class="row mb-3">
            <div class="col-md-3">
                <label>Last Name</label>
                <input type="text" name="lastname" class="form-control" value="{{ old('lastname', $user->lastname) }}" required>
            </div>
            <div class="col-md-3">
                <label>First Name</label>
                <input type="text" name="firstname" class="form-control" value="{{ old('firstname', $user->firstname) }}" required>
            </div>
            <div class="col-md-2">
                <label>MI</label>
                <input type="text" name="middle_initial" class="form-control" value="{{ old('middle_initial', $user->middle_initial) }}">
            </div>
            <div class="col-md-2">
                <label>Prefix</label>
                <input type="text" name="prefix" class="form-control" value="{{ old('prefix', $user->prefix) }}">
            </div>
        </div>

        <!-- Address -->
        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}" required>
        </div>

        <!-- Sex -->
        <div class="mb-3">
            <label>Sex</label><br>
            <div class="form-check form-check-inline">
                <input type="radio" name="sex" value="Male" class="form-check-input" {{ old('sex', $user->sex) == 'Male' ? 'checked' : '' }}>
                <label class="form-check-label">Male</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="radio" name="sex" value="Female" class="form-check-input" {{ old('sex', $user->sex) == 'Female' ? 'checked' : '' }}>
                <label class="form-check-label">Female</label>
            </div>
        </div>

        <!-- Role (Frozen) -->
        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control" disabled>
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="staff" {{ $user->role == 'staff' ? 'selected' : '' }}>Staff</option>
            </select>
            <!-- Hidden field to actually submit the role value -->
            <input type="hidden" name="role" value="{{ $user->role }}">
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-circle-fill"></i> Update User
        </button>
        <a href="{{ route('maintenance.users.index') }}" class="btn btn-secondary">
            <i class="bi bi-x-circle-fill"></i> Cancel
        </a>
    </form>
</div>
@endsection