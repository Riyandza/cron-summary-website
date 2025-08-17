@extends('cronsummarylayouts.app')

@section('title', 'Edit User')

@section('content')
<head>
    <link rel="stylesheet" href="{{ asset('css/user-styles.css') }}">
</head>

    <a href="{{ route('users.index') }}" class="btn btn-back">Kembali</a>
    <div class="shadowedwhite-card">
        <h1>Edit User</h1>
        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="FullName">Full Name</label>
                <input type="text" name="FullName" id="FullName" value="{{ $user->FullName }}" required>
            </div>
            <div class="form-group">
                <label for="Email">Email</label>
                <input type="email" name="Email" id="Email" value="{{ $user->Email }}" required>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" value="{{ $user->username }}" required>
            </div>
            <div class="form-group">
                <label for="password">New Password (leave empty to keep current)</label>
                <input type="password" name="password" id="password">
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm New Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation">
            </div>
            <button type="submit" class="btn btn-submit">Update User</button>
        </form>
    </div>
@endsection

