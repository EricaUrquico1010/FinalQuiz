<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentMngt;

class studentmngtController extends Controller
{
    public function index()
    {
        $students = StudentMngt::all();
        return view('student.index', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fname' => 'required|string',
            'lname' => 'required|string',
            'mname' => 'required|string',
            'add' => 'required|string',
            'dob' => 'required|date',
        ]);

        StudentMngt::create($request->all());

        return redirect()->route('student.index')->with('status', 'Student added successfully!');
    }

    public function edit(StudentMngt $student){
    return view('studentEdit.Index', compact('student'));
}

public function update(Request $request, StudentMngt $student){
    $request->validate([
            'fname' => 'required|string',
            'lname' => 'required|string',
            'mname' => 'required|string',
            'add' => 'required|string',
            'dob' => 'required|date',
        ]);

        $student->update($request->only(['fname','lname','mname','add','dob']));
        return redirect()->route('student.index')->with('status','student updated successfully!');
}
    public function destroy(StudentMngt $student){
        $student->delete();

        return redirect()->route('student.index')->with('status','student deleted successfully!');
    }

}
