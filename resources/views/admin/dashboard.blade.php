@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container">
    <div class="card" style="max-width: 600px; margin-bottom: 1.5rem;">
        <h1 style="margin: 0 0 0.5rem 0; font-size: 1.5rem;">Admin Dashboard</h1>
        <p style="color: #64748b; margin: 0 0 1rem 0;">Welcome, {{ auth()->user()->name }}. You are logged in as an <strong>Admin</strong>.</p>
        <p><a href="{{ route('admin.users.index') }}" class="btn btn-primary">View Users</a></p>
    </div>
</div>
@endsection
