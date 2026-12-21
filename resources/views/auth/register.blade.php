
@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="w-full max-w-md mx-auto bg-white rounded-xl border border-gray-200 shadow-sm p-6 sm:p-8">

    <h1 class="text-2xl font-bold mb-2">Create an account</h1>

    <p class="text-sm text-gray-500 mb-6">
        Register for the Training Institute Management System.
    </p>

    <form action="{{ route('register') }}" method="POST" class="space-y-5">
        @csrf

        <x-form-input name="name"
                      label="Name"
                      required />

        <x-form-input name="email"
                      label="Email"
                      type="email"
                      required />

        <x-form-input name="password"
                      label="Password"
                      type="password"
                      required />

        <x-form-input name="password_confirmation"
                      label="Confirm Password"
                      type="password"
                      required />

        <button type="submit" class="btn-primary w-full">
            Register
        </button>

        <p class="text-center text-sm text-gray-600">
            Already have an account?

            <a href="{{ route('login') }}"
               class="font-medium text-blue-600 hover:underline">
                Log in
            </a>
        </p>

    </form>

</div>

@endsection
