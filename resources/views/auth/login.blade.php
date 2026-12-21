
@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="w-full max-w-md mx-auto bg-white rounded-xl border border-gray-200 shadow-sm p-6 sm:p-8">

    <h1 class="text-2xl font-bold mb-2">Log in</h1>

    <p class="text-sm text-gray-500 mb-6">
        Sign in to your Training Institute account.
    </p>

    <form action="{{ route('login') }}" method="POST" class="space-y-5">
        @csrf

        <x-form-input name="email"
                      label="Email"
                      type="email"
                      required />

        <x-form-input name="password"
                      label="Password"
                      type="password"
                      required />

        <label class="flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox"
                   name="remember"
                   value="1"
                   class="size-4 accent-blue-600">
            Remember me
        </label>

        <button type="submit" class="btn-primary w-full">
            Log in
        </button>

        <p class="text-center text-sm text-gray-600">
            Don't have an account?

            <a href="{{ route('register') }}"
               class="font-medium text-blue-600 hover:underline">
                Create an account
            </a>
        </p>

    </form>

</div>

@endsection
