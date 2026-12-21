
@extends('layouts.app')

@section('title', 'Create Student')

@section('content')

<div class="max-w-2xl mx-auto bg-white rounded-xl border border-gray-200 shadow-sm p-5 sm:p-8">

    <h1 class="text-2xl font-bold mb-6">Create Student</h1>

    <form action="{{ route('students.store') }}" method="POST" class="space-y-5">
        @csrf

        <x-form-input name="name" label="Name" />

        <x-form-input name="email" label="Email" type="email" />

        <x-form-input name="phone" label="Phone" />

        <x-form-textarea name="address" label="Address" />

        <x-form-input name="date_of_birth"
                      label="Date of Birth"
                      type="date" />

        <div class="flex flex-col sm:flex-row gap-3 pt-4">
            <button type="submit" class="btn-primary">
                Create Student
            </button>

            <a href="{{ route('students.index') }}" class="btn-secondary">
                Back to Students
            </a>
        </div>

    </form>
</div>

@endsection
