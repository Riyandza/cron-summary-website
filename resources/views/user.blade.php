@extends('cronsummarylayouts.app')

@section('title', 'User Management')

@section('content')
<head>
    <link rel="stylesheet" href="{{ asset('css/user-styles.css') }}">
</head>

    <h1>Manage Users</h1>
    <p>Here you can view and manage users.</p>
    <a href="{{ route('users.create') }}" class="btn btn-create-user">Create User</a>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Created At</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $user->FullName }}</td>
                    <td>{{ $user->Email }}</td>
                    <td>{{ $user->created_at->format('Y-m-d') }}</td>
                    <td>{{ $user->role }}</td>
                    <td>
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-update">Update</a>
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
