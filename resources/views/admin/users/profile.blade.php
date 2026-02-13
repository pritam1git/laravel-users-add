@extends('layouts.app')
@section('content')
<h3>My Profile</h3>
<table class="table table-bordered">
    <tr><th>Name</th><td>{{ $user->name }}</td></tr>
    <tr><th>Email</th><td>{{ $user->email }}</td></tr>
    <tr><th>Image</th><td>
        @if($user->image)
            <img src="{{ asset('uploads/'.$user->image) }}" width="100">
        @endif
    </td></tr>
</table>
<a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">Edit</a>
@endsection
