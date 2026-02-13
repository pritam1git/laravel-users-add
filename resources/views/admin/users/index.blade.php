@extends('layouts.app')
@section('content')
<h3>Users List</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Image</th>
            @if(Auth::user()->is_admin)
            <th>Actions</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                @if($user->image)
                    <img src="{{ asset('uploads/'.$user->image) }}" width="50">
                @endif
            </td>
            @if(Auth::user()->is_admin)
            <td>
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this user?')">Delete</button>
                </form>
            </td>
            @endif
        </tr>
        @endforeach
    </tbody>
</table>

@if(Auth::user()->is_admin)
    <a href="{{ route('users.create') }}" class="btn btn-primary">Add New User</a>
@endif

@endsection
