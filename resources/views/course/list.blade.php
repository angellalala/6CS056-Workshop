
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<h1>Courses</h1>

<a href="{{ route('courses.create') }}">Add Course</a>

<br><br>

<x-searchbar id="search" placeholder="Search courses..." />

<table border="1" cellpadding="10">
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
                    <a href="{{ route('courses.show', $course) }}">
                        View
                    </a>

                    <a href="{{ route('courses.edit', $course) }}">
                        Edit
                    </a>

                    <button type="button"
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

<br>

<div id="pagination">
    @if ($courses->onFirstPage())
        <button disabled>Previous</button>
    @else
        <button onclick="searchCourseRequest({{ $courses->currentPage() - 1 }})">
            Previous
        </button>
    @endif

    <span>
        Page {{ $courses->currentPage() }}
        of {{ $courses->lastPage() }}
    </span>

    @if ($courses->hasMorePages())
        <button onclick="searchCourseRequest({{ $courses->currentPage() + 1 }})">
            Next
        </button>
    @else
        <button disabled>Next</button>
    @endif
</div>

<x-modal id="course-modal" />

@endsection

@push('scripts')
    <script src="{{ asset('js/courses.js') }}"></script>
@endpush