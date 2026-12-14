@extends('layouts.app')

@section('title', 'Students')

@section('content')

<h1>Students</h1>

<a href="{{ route('students.create') }}">Create Student</a>

<br><br>

<input
    type="search"
    id="student-search"
    placeholder="Search students..."
    autocomplete="off"
>

<br><br>

<table border="1" cellpadding="10">

    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody id="student-table-body">
        {{-- Students will be loaded using Fetch API --}}
    </tbody>

</table>

<br>

<div id="student-pagination">

    <button
        type="button"
        id="student-previous"
        disabled
    >
        Previous
    </button>

    <span id="student-page">Page 1</span>

    <button
        type="button"
        id="student-next"
        disabled
    >
        Next
    </button>

</div>

@endsection

@push('scripts')
    <script src="{{ asset('js/students.js') }}"></script>
@endpush