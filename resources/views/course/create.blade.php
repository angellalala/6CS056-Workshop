@extends('layouts.app')

@section('title', 'Create Course')

@section('content')

<h1>Create Course</h1>

<form action="{{ route('courses.store') }}" method="POST">
    @csrf

    <div>
        <label>Title</label>
        <input type="text" name="title" value="{{ old('title') }}">

        @error('title')
            <p style="color: red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label>Code</label>
        <input type="text" name="code" value="{{ old('code') }}">

        @error('code')
            <p style="color: red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label>Description</label>
        <textarea name="description">{{ old('description') }}</textarea>

        @error('description')
            <p style="color: red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <button type="submit">Create Course</button>

    <a href="{{ route('courses.index') }}">Cancel</a>
</form>

@endsection
