@extends('layouts.app')

@section('content')
    <h1>User Profile</h1>

    @if($user)
        <div class="card">
            <p><strong>Full Name:</strong> {{ $user->full_name }}</p>
            <p><strong>Username:</strong> {{ $user->username }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
        </div>
    @else
        <p>No user found in the database.</p>
    @endif
@endsection
