
@extends('layouts.app')

@section('title', 'Register')

@section('content')

<h1>Create an account</h1>

<form action="{{ route('register') }}" method="POST">
    @csrf

    <div>
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        @error('name')
            <p style="color: red">{{ $message }}</p>
        @enderror
    </div>

    <br>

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
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" required>
    </div>

    <br>

    <button type="submit">Register</button>

    <a href="{{ route('login') }}">I already have an account</a>
</form>

@endsection
