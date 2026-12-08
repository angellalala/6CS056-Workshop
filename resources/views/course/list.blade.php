
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<h1>Courses</h1>

<a href="{{ route('courses.create') }}">Add Course</a>

<br><br>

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

                    <form action="{{ route('courses.destroy', $course) }}"
                          method="POST"
                          style="display: inline;">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            onclick="return confirm('Delete this course?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No courses found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
