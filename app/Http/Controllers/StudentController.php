<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    //

    public function create(){
        return view('students.create');
    }

 public function store(Request $request) {
        $validated = $request->validate([
            'name' => ['required', 'min:3'],
            'email' => ['required', 'email'],
            'course' => ['required']
        ]);

        // Simulate ID (e.g. timestamp or dummy)
        $id = time(); // or any dummy logic

        // Store data in session for demo purposes
        session()->put("student_$id", $validated);

        return redirect()->route('student.show', $id);
    }

    public function show($id) {
        $student = session("student_$id");

        if (!$student) {
            abort(404);
        }

        return view('students.show', compact('student'));
    }

}
