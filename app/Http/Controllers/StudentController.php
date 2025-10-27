<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Models\Section;
class StudentController extends Controller
{
        public function index()
        {
            $students = Student::with('section')->get(); // ✅ eager load section
            return view('students.index', compact('students'));
        }

        public function create()
        {
            $sections = Section::all();
            return view('students.create', compact('sections'));
        }

        public function store(Request $request)
        {
            $validated = $request->validate([
                'studentNumber' => 'required|unique:students,studentNumber',
                'lname'         => 'required|string|max:150',
                'fname'         => 'required|string|max:150',
                'mi'            => 'nullable|string|max:2',
                'email'         => 'nullable|email|max:150',
                'contactNumber' => 'nullable|string|max:20',
                'section_id'    => 'required|exists:sections,id',
            ]);

            Student::create($validated);

            return redirect()->route('students.index')->with('success', 'Student added successfully!');
        }

        public function edit(Student $student)
        {
            $sections = Section::all();
            return view('students.edit', compact('student', 'sections'));
        }

        public function update(Request $request, Student $student)
        {
            $validated = $request->validate([
                'studentNumber' => 'required|unique:students,studentNumber,' . $student->id,
                'lname'         => 'required|string|max:150',
                'fname'         => 'required|string|max:150',
                'mi'            => 'nullable|string|max:2',
                'email'         => 'nullable|email|max:150|unique:students,email,' . $student->id,
                'contactNumber' => 'nullable|string|max:20',
                'section_id'    => 'required|exists:sections,id',
            ]);

            $student->update($validated);

            return redirect()->route('students.index')->with('success', 'Student updated successfully!');
        }



}