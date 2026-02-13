@extends('layouts.app')
@section('content')
<h3>Dashboard</h3>
<a href="{{ route('users.index') }}" class="btn btn-primary mb-2">My Profile</a>
@endsection
