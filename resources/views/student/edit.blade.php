
@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

<div class="max-w-2xl mx-auto bg-white rounded-xl border border-gray-200 shadow-sm p-5 sm:p-8">

    <h1 class="text-2xl font-bold mb-6">Edit Student</h1>

    <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <x-form-input name="name" label="Name"
                      :value="$student->name" />

        <x-form-input name="email" label="Email"
                      type="email"
                      :value="$student->email" />

        <x-form-input name="phone" label="Phone"
                      :value="$student->phone" />

        <x-form-textarea name="address" label="Address"
                         :value="$student->address" />

        <x-form-input name="date_of_birth"
                      label="Date of Birth"
                      type="date"
                      :value="$student->date_of_birth?->format('Y-m-d')" />

        <div class="flex flex-col sm:flex-row gap-3 pt-4">
            <button type="submit" class="btn-primary">
                Update Student
            </button>

            <a href="{{ route('students.index') }}" class="btn-secondary">
                Back to Students
            </a>
        </div>

    </form>
</div>

@endsection
