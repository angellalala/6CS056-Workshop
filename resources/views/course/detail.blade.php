@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<h1>Course Details</h1>

<p><strong>ID:</strong> {{ $course->id }}</p>

<p><strong>Title:</strong> {{ $course->title }}</p>

<p><strong>Code:</strong> {{ $course->code }}</p>

<p><strong>Description:</strong> {{ $course->description }}</p>

<a href="{{ route('courses.edit', $course) }}">Edit Course</a>

<a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection
