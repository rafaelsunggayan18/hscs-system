@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <h2><i class="bi bi-person-plus-fill"></i> Add New User</h2>

    @if ($errors->any())
        <div class="alert alert-danger mt-2">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('maintenance.users.store') }}" method="POST">
        @csrf

        <!-- Name Row -->
        <div class="row mb-3">
            <div class="col-md-3">
                <label>Last Name</label>
                <input type="text" name="lastname" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label>First Name</label>
                <input type="text" name="firstname" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label>MI</label>
                <input type="text" name="middle_initial" class="form-control" maxlength="1">
            </div>
            <div class="col-md-2">
                <label>Prefix</label>
                <input type="text" name="prefix" class="form-control" placeholder="Jr, Sr">
            </div>
        </div>

        <!-- Address -->
        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control" required>
        </div>

        <!-- Sex -->
        <div class="mb-3">
            <label>Sex</label><br>
            <div class="form-check form-check-inline">
                <input type="radio" name="sex" value="Male" class="form-check-input" required>
                <label class="form-check-label">Male</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="radio" name="sex" value="Female" class="form-check-input" required>
                <label class="form-check-label">Female</label>
            </div>
        </div>

        <!-- Role (Frozen to Staff) -->
        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control" readonly>
                <option value="staff" selected>Staff</option>
            </select>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" 
                pattern="^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$" 
                title="Password must be at least 8 characters, include uppercase, lowercase, number, and special character." 
                required>
            <small class="form-text text-muted">
                Must be at least 8 characters, include uppercase, lowercase, number, and special character.
            </small>
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-save-fill"></i> Save User
        </button>
        <a href="{{ route('maintenance.users.index') }}" class="btn btn-secondary">
            <i class="bi bi-x-circle-fill"></i> Cancel
        </a>
    </form>
</div>
@endsection