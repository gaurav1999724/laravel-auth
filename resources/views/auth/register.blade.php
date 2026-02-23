@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="container" style="max-width: 400px; margin: 2rem auto;">
    <div class="card">
        <h1 style="margin: 0 0 1.5rem 0; font-size: 1.5rem;">Register</h1>
        <p style="color: #64748b; margin-bottom: 1.5rem;">Create a user account.</p>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
        </form>

        <p style="margin-top: 1rem; text-align: center;">
            Already have an account? <a href="{{ route('login') }}">Login</a>
        </p>
    </div>
</div>
@endsection
