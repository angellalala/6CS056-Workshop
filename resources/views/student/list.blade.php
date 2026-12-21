
@extends('layouts.app')

@section('title', 'Students')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center
                sm:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold">Students</h1>
            <p class="mt-1 text-sm text-gray-500">
                View and manage registered students.
            </p>
        </div>

        <a class="btn-primary" href="{{ route('students.create') }}">
            Create Student
        </a>

    </div>

    <x-searchbar id="student-search"
                 placeholder="Search students..." />

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">

        <div class="overflow-x-auto rounded-t-xl">

            <table class="data-table">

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

        </div>

        <div id="student-pagination"
             class="flex flex-wrap items-center justify-center
                    gap-3 border-t border-gray-200 p-4 text-sm">

            <button class="btn-secondary"
                    type="button"
                    id="student-previous"
                    disabled>
                Previous
            </button>

            <span id="student-page">Page 1</span>

            <button class="btn-secondary"
                    type="button"
                    id="student-next"
                    disabled>
                Next
            </button>

        </div>

    </div>

</div>

@endsection

@push('scripts')
    <script src="{{ asset('js/students.js') }}"></script>
@endpush
