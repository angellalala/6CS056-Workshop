@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<h1>Edit Course</h1>

<form action="{{ route('courses.update', $course) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label>Title</label>
        <input type="text" name="title"
               value="{{ old('title', $course->title) }}">

        @error('title')
            <p style="color: red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label>Code</label>
        <input type="text" name="code"
               value="{{ old('code', $course->code) }}">

        @error('code')
            <p style="color: red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label>Description</label>
        <textarea name="description">{{ old('description', $course->description) }}</textarea>

        @error('description')
            <p style="color: red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <button type="submit">Update Course</button>

    <a href="{{ route('courses.index') }}">Cancel</a>
</form>

@endsection
