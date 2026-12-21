
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center
                sm:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">
                View and manage training institute courses.
            </p>
        </div>

        <a class="btn-primary" href="{{ route('courses.create') }}">
            Add Course
        </a>

    </div>

    <x-searchbar id="search" placeholder="Search courses..." />

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">

        <div class="overflow-x-auto rounded-t-xl">

            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Code</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td>{{ $course->title }}</td>
                            <td>{{ $course->code }}</td>
                            <td>{{ $course->description }}</td>

                            <td>
                                <a class="btn-secondary"
                                   href="{{ route('courses.show', $course) }}">
                                    View
                                </a>

                                <a class="btn-secondary"
                                   href="{{ route('courses.edit', $course) }}">
                                    Edit
                                </a>

                                <button class="btn-danger"
                                        type="button"
                                        data-id="{{ $course->id }}"
                                        onclick="openDeleteModal(this)">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        <div id="pagination"
             class="flex flex-wrap items-center justify-center
                    gap-3 border-t border-gray-200 p-4 text-sm">

            @if ($courses->onFirstPage())
                <button class="btn-secondary" disabled>Previous</button>
            @else
                <button class="btn-secondary"
                        onclick="searchCourseRequest({{ $courses->currentPage() - 1 }})">
                    Previous
                </button>
            @endif

            <span>
                Page {{ $courses->currentPage() }}
                of {{ $courses->lastPage() }}
            </span>

            @if ($courses->hasMorePages())
                <button class="btn-secondary"
                        onclick="searchCourseRequest({{ $courses->currentPage() + 1 }})">
                    Next
                </button>
            @else
                <button class="btn-secondary" disabled>Next</button>
            @endif

        </div>

    </div>

</div>

<x-modal id="course-modal" />

@endsection

@push('scripts')
    <script src="{{ asset('js/courses.js') }}"></script>
@endpush
