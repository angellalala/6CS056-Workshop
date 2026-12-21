
@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<div class="max-w-3xl mx-auto">

    <h1 class="text-2xl font-bold mb-6">Student Details</h1>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 sm:p-8">

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <dt class="text-sm text-gray-500">Student ID</dt>
                <dd class="mt-1 font-medium">{{ $student->id }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Name</dt>
                <dd class="mt-1 font-medium">{{ $student->name }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Email</dt>
                <dd class="mt-1 font-medium break-words">{{ $student->email }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Phone</dt>
                <dd class="mt-1 font-medium">{{ $student->phone }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Date of Birth</dt>
                <dd class="mt-1 font-medium">
                    {{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}
                </dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Age</dt>
                <dd class="mt-1 font-medium">
                    {{ $student->age ?? 'Not available' }}
                </dd>
            </div>

            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Address</dt>
                <dd class="mt-1 break-words">
                    {{ $student->address ?? 'Not available' }}
                </dd>
            </div>

        </dl>

        <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-200">

            <a href="{{ route('students.edit', $student) }}" class="btn-primary">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}" class="btn-secondary">
                Back to Students
            </a>

        </div>

    </div>

</div>

@endsection
