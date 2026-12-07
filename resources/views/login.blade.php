
@extends('layouts.app')

@section('title', 'Login')

@section('content')

<h1>Log in</h1>

<form action="{{ route('login') }}" method="POST">
    @csrf

    <div>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        @error('email')
            <p style="color: red">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label>Password</label>
        <input type="password" name="password" required>

        @error('password')
            <p style="color: red">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label>
            <input type="checkbox" name="remember" value="1">
            Remember me
        </label>
    </div>

    <br>

    <button type="submit">Log in</button>

    <a href="{{ route('register') }}">Create an account</a>
</form>

@endsection
