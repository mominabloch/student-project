<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * StudentController
 * 
 * Handles all HTTP requests for the Student Management System.
 * Implements standard CRUD operations (Create, Read, Update, Delete)
 * following the MVC (Model-View-Controller) architecture.
 */
class StudentController extends Controller
{
    /**
     * Display a listing of all students.
     * 
     * Features:
     * - Live search by Student Name, Email, Phone, Class, or ID
     * - Summary statistics (Total, Male, Female, Classes)
     * - Pagination for large datasets
     * 
     * Route: GET /students
     * View:  resources/views/students/index.blade.php
     */
    public function index(Request $request)
    {
        // Get the search query if provided by user
        $search = $request->input('search');

        // Query students using Eloquent ORM
        $query = Student::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'LIKE', "%{$search}%")
                  ->orWhere('father_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('class', 'LIKE', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }

        // Order newest students first and paginate (8 per page)
        $students = $query->orderBy('id', 'desc')->paginate(8)->withQueryString();

        // Calculate summary counters for the dashboard cards
        $totalStudents = Student::count();
        $maleStudents   = Student::where('gender', 'Male')->count();
        $femaleStudents = Student::where('gender', 'Female')->count();
        $otherStudents  = Student::where('gender', 'Other')->count();
        $totalClasses   = Student::distinct('class')->count('class');

        return view('students.index', compact(
            'students',
            'search',
            'totalStudents',
            'maleStudents',
            'femaleStudents',
            'otherStudents',
            'totalClasses'
        ));
    }

    /**
     * Show the form for creating a new student record.
     * 
     * Route: GET /students/create
     * View:  resources/views/students/add.blade.php
     */
    public function create()
    {
        return view('students.add');
    }

    /**
     * Store a newly created student in the MySQL database.
     * 
     * Validates input data, checks for unique email, and saves using Eloquent.
     * 
     * Route: POST /students
     */
    public function store(Request $request)
    {
        // 1. Validate incoming form inputs
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'min:2', 'max:100'],
            'father_name'  => ['required', 'string', 'min:2', 'max:100'],
            'email'        => ['required', 'email', 'max:100', 'unique:students,email'],
            'phone'        => ['required', 'string', 'min:7', 'max:20'],
            'gender'       => ['required', 'in:Male,Female,Other'],
            'dob'          => ['required', 'date', 'before:today'],
            'class'        => ['required', 'string', 'max:50'],
            'address'      => ['required', 'string', 'min:5', 'max:500'],
        ], [
            // Custom friendly validation messages for beginners
            'student_name.required' => 'Please provide the student’s full name.',
            'father_name.required'  => 'Please provide the father’s name.',
            'email.required'        => 'A valid email address is required.',
            'email.unique'          => 'This email is already registered to another student.',
            'phone.required'        => 'Please provide a contact phone number.',
            'gender.required'       => 'Please select a gender.',
            'dob.required'          => 'Please select the date of birth.',
            'dob.before'            => 'The date of birth must be a date before today.',
            'class.required'        => 'Please enter the student’s class/grade.',
            'address.required'      => 'Please enter the residential address.',
        ]);

        // 2. Insert into the database using Eloquent ORM
        $student = Student::create($validated);

        // 3. Redirect back to list with a success notification
        return redirect()->route('students.index')
            ->with('success', "Student '{$student->student_name}' (ID: #{$student->id}) was added successfully!");
    }

    /**
     * Display the specified student's complete profile details.
     * 
     * Route: GET /students/{id}
     * View:  resources/views/students/view.blade.php
     */
    public function show($id)
    {
        // Find the student or show 404 error if not found
        $student = Student::findOrFail($id);

        return view('students.view', compact('student'));
    }

    /**
     * Show the form for editing the specified student record.
     * 
     * Route: GET /students/{id}/edit
     * View:  resources/views/students/edit.blade.php
     */
    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified student record in the MySQL database.
     * 
     * Validates input while ignoring current student's email for unique check.
     * 
     * Route: PUT/PATCH /students/{id}
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        // Validate form inputs (ignore this student's email during uniqueness check)
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'min:2', 'max:100'],
            'father_name'  => ['required', 'string', 'min:2', 'max:100'],
            'email'        => ['required', 'email', 'max:100', Rule::unique('students', 'email')->ignore($student->id)],
            'phone'        => ['required', 'string', 'min:7', 'max:20'],
            'gender'       => ['required', 'in:Male,Female,Other'],
            'dob'          => ['required', 'date', 'before:today'],
            'class'        => ['required', 'string', 'max:50'],
            'address'      => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'student_name.required' => 'Please provide the student’s full name.',
            'father_name.required'  => 'Please provide the father’s name.',
            'email.required'        => 'A valid email address is required.',
            'email.unique'          => 'This email is already in use by another student.',
            'phone.required'        => 'Please provide a contact phone number.',
            'gender.required'       => 'Please select a gender.',
            'dob.required'          => 'Please select the date of birth.',
            'dob.before'            => 'The date of birth must be a date before today.',
            'class.required'        => 'Please enter the student’s class/grade.',
            'address.required'      => 'Please enter the residential address.',
        ]);

        // Update record using Eloquent ORM
        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', "Student '{$student->student_name}' (ID: #{$student->id}) was updated successfully!");
    }

    /**
     * Remove the specified student record from the database.
     * 
     * Route: DELETE /students/{id}
     */
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $studentName = $student->student_name;
        $studentId   = $student->id;

        // Delete record from database using Eloquent
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', "Student '{$studentName}' (ID: #{$studentId}) has been deleted successfully.");
    }
}
