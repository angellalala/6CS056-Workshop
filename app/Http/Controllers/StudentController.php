<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;

class StudentController extends Controller
{
    // 1. Display all students
    public function index()
    {
        return view('student.list');
    }

    public function data(Request $request)
    {
        $search = $request->input('search', '');

        $page = max(1, (int) $request->input('page', 1));

        $perPage = 10;

        $query = Student::query();

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $total = $query->count();

        $lastPage = max(1, (int) ceil($total / $perPage));

        $students = $query
            ->latest()
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    // 2. Display the create form
    public function create()
    {
        return view('student.create');
    }

    // 3. Save a new student
    public function store(StoreStudentRequest $request)
    {
        $student = Student::create($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', 'Student created successfully!');
    }

    // 4. Display one student
    public function show(Student $student)
    {
        return view('student.detail', [
            'student' => $student
        ]);
    }

    // 5. Display the edit form
    public function edit(Student $student)
    {
        return view('student.edit', [
            'student' => $student
        ]);
    }

    // 6. Update an existing student
    public function update(
        UpdateStudentRequest $request,
        Student $student
    ) {
        $student->update($request->validated());

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    // 7. Delete a student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}

