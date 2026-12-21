
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<div class="max-w-2xl mx-auto bg-white rounded-xl border border-gray-200 shadow-sm p-5 sm:p-8">

    <h1 class="text-2xl font-bold mb-6">Edit Course</h1>

    <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <x-form-input name="title" label="Title"
                      :value="$course->title" />

        <x-form-input name="code" label="Code"
                      :value="$course->code" />

        <x-form-textarea name="description" label="Description"
                         :value="$course->description" />

        <div class="flex flex-col sm:flex-row gap-3 pt-4">
            <button type="submit" class="btn-primary">
                Update Course
            </button>

            <a href="{{ route('courses.index') }}" class="btn-secondary">
                Cancel
            </a>
        </div>

    </form>
</div>

@endsection
