
@extends('layouts.app')

@section('title', 'Create Course')

@section('content')

<div class="max-w-2xl mx-auto bg-white rounded-xl border border-gray-200 shadow-sm p-5 sm:p-8">

    <h1 class="text-2xl font-bold mb-6">Create Course</h1>

    <form action="{{ route('courses.store') }}" method="POST" class="space-y-5">
        @csrf

        <x-form-input name="title" label="Title" />

        <x-form-input name="code" label="Code" />

        <x-form-textarea name="description" label="Description" />

        <div class="flex flex-col sm:flex-row gap-3 pt-4">
            <button type="submit" class="btn-primary">
                Create Course
            </button>

            <a href="{{ route('courses.index') }}" class="btn-secondary">
                Cancel
            </a>
        </div>

    </form>
</div>

@endsection
