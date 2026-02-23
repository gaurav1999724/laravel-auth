@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
<div class="container">
    <div class="card" style="max-width: 600px;">
        <h1 style="margin: 0 0 0.5rem 0; font-size: 1.5rem;">User Dashboard</h1>
        <p style="color: #64748b; margin: 0 0 1rem 0;">Welcome, {{ auth()->user()->name }}. You are logged in as a <strong>User</strong>.</p>
    </div>
</div>
@endsection
