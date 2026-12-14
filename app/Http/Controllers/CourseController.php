<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        if ($request->filled('search')) {
            $query->where(
                'title',
                'like',
                '%' . $request->search . '%'
            );
        }

        $courses = $query->latest()
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        if ($request->ajax()) {
            return response()->json($courses, 200);
        }

        return view('course.list', compact('courses'));
    }

    public function search(Request $request)
    {
        $search = $request->input('search', '');

        $user = $request->user();

        $query = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        $courses = $query
            ->where('title', 'like', '%' . $search . '%')
            ->latest()
            ->paginate(5);

        return response()->json($courses);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $request->user()->courses()->create(
            $request->validated()
        );

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validated());

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function delete(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view(
            'course.partials.delete-confirmation',
            compact('course')
        );
    }

    public function destroy(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        if ($request->ajax()) {
            return response()->noContent();
        }

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
