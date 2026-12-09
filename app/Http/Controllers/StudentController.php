<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Display all students (shared between users)
    public function index()
    {
        return view('student.list');
    }

    // Display create form
    public function create()
    {
        return view('student.create');
    }

    // Store a new student
    public function store(Request $request)
    {
        $student = Student::create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    // Display a student
    public function show(Student $student)
    {
        return view('student.detail', [
            'student' => $student
        ]);
    }

    // Display edit form
    public function edit(Student $student)
    {
        return view('student.edit', [
            'student' => $student
        ]);
    }

    // Update student
    public function update(Request $request, Student $student)
    {
        $student->update(
            $request->validate($this->rules($student))
        );

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    // Delete student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    // Validation rules
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],

            'phone' => 'required|string|max:20',

            'address' => 'nullable|string|max:500',

            'date_of_birth' => 'nullable|date',
        ];
    }
    public function data(Request $request)
    {
        $search = $request->input('search');

        $page = $request->input('page', 1);

        $perPage = 10;

        $query = Student::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $total = $query->count();

        $students = $query
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        $lastPage = max(1, ceil($total / $perPage));

        return response()->json([
            'students' => $students,
            'current_page' => (int) $page,
            'last_page' => $lastPage,
        ]);
    }
}
