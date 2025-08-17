@extends('cronsummarylayouts.app')

@section('title', 'Create User')

@section('content')
<head>
    <link rel="stylesheet" href="{{ asset('css/user-styles.css') }}">
</head>
 
    <a href="{{ route('users.index') }}" class="btn btn-back">Kembali</a>
    <div class="shadowedwhite-card">
        <h1>Create User</h1>
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="FullName">Full Name</label>
                <input type="text" name="FullName" id="FullName" required>
            </div>
            <div class="form-group">
                <label for="Email">Email</label>
                <input type="email" name="Email" id="Email" required>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required>
            </div>
            <div class="role-formgroup">
                <label for="role">Role</label>
                <select name="role" id="role" required>
                    <option value="Admin">Admin</option>
                    <option value="Customer">Customer</option>
                </select>
            </div>
            <button type="submit" class="btn btn-submit">Create User</button>
        </form>
    </div>

@endsection

