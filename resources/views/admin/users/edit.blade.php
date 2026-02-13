@extends('layouts.app')
@section('content')
<h3>Edit Profile</h3>
<form method="POST" action="{{ route('users.update', $user->id) }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" value="{{ $user->name }}" class="form-control">
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="{{ $user->email }}" class="form-control">
    </div>
    <div class="mb-3">
        <label>Password (leave blank to keep old)</label>
        <input type="password" name="password" class="form-control">
    </div>
    <div class="mb-3">
        <label>Profile Image</label>
        <input type="file" name="image" class="form-control">
        @if($user->image)
            <img src="{{ asset('uploads/'.$user->image) }}" width="100" class="mt-2">
        @endif
    </div>
    <button class="btn btn-success">Update</button>
</form>
@endsection
