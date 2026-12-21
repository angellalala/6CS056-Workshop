
@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<div class="max-w-3xl mx-auto">

    <h1 class="text-2xl font-bold mb-6">Course Details</h1>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 sm:p-8">

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <dt class="text-sm text-gray-500">Course ID</dt>
                <dd class="mt-1 font-medium">{{ $course->id }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Title</dt>
                <dd class="mt-1 font-medium">{{ $course->title }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Code</dt>
                <dd class="mt-1 font-medium">{{ $course->code }}</dd>
            </div>

            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Description</dt>
                <dd class="mt-1 break-words">{{ $course->description }}</dd>
            </div>

        </dl>

        <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-200">

            <a href="{{ route('courses.edit', $course) }}" class="btn-primary">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}" class="btn-secondary">
                Back to Courses
            </a>

        </div>

    </div>

</div>

@endsection
