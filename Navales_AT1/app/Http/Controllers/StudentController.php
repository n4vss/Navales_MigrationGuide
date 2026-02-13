<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // READ: Fetch and display students
    public function index() {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // SHOW FORM: Display the create form
    public function create() {
        return view('students.create');
    }

    // CREATE: Store the new student
    public function store(Request $request) {
        // Validate input
        $request->validate([
            'name'       => 'required',
            'email'      => 'required|email',
            'course'     => 'required',
            'year_level' => 'required' 
        ]);

        // Create data
        Student::create($request->all());

        // Redirect back
        return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }
}